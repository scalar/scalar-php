<?php

declare(strict_types=1);

namespace ScalarSdk\Core;

use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UriInterface;
use ScalarSdk\Core\Contracts\BasePage;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Contracts\BaseStream;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;
use ScalarSdk\Core\Exceptions\APIConnectionException;
use ScalarSdk\Core\Exceptions\APIStatusException;
use ScalarSdk\Core\Exceptions\APITimeoutException;
use ScalarSdk\Core\Exceptions\RetryableException;
use ScalarSdk\Core\Implementation\RawResponse;
use ScalarSdk\Core\Implementation\RequestLog;
use ScalarSdk\Core\Implementation\StreamingHttpClient;
use ScalarSdk\RequestOptions;

/**
 * In a `NormalizedRequest`, `path` is the operation's resolved path, before the base URL is joined
 * to it — or, on a page that followed a next-page link, that link's absolute URL, which the join
 * leaves as written — and `query` the parameters `Util::joinUri` encodes after that path's own query
 * string. `security` is the requirements the request's credentials were selected from (see
 * `request()`), kept so a later page is sent with the same ones.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 * @phpstan-import-type MiddlewareItem from \ScalarSdk\RequestOptions
 *
 * @phpstan-type NormalizedRequest = array{
 *   method: string,
 *   path: string,
 *   query: array<string,mixed>,
 *   headers: array<string,string|null|list<string>>,
 *   body: mixed,
 *   security?: list<list<string>>|null,
 * }
 */
abstract class BaseClient
{
    /**
     * Longest backoff, in seconds, whatever `maxRetryDelay` a caller set. A retry sleeps
     * synchronously, and `sleep` casts the seconds to `int`, which a delay past `PHP_INT_MAX`
     * would overflow; config-set delays are capped to the same hour when the SDK is generated.
     */
    private const MAX_RETRY_DELAY = 3600.0;

    protected UriInterface $baseUrl;

    /**
     * @internal
     *
     * @param array<string,string|int|list<string|int>|null> $headers
     */
    public function __construct(
        protected array $headers,
        // A base URL can carry `user:pass@` userinfo; the attribute keeps it out of a trace's arguments.
        #[\SensitiveParameter]
        string $baseUrl,
        protected ?string $idempotencyHeader = null,
        protected RequestOptions $options = new RequestOptions(),
    ) {
        assert(!is_null($this->options->uriFactory));
        $this->baseUrl = $this->options->uriFactory->createUri($baseUrl);
        // A key set on the client would go out on every call, and the server would answer each later
        // call with the first one's result.
        $this->options = $this->options->withoutIdempotencyKey();
    }

    /**
     * `$security` is the security requirements the operation accepts, by scheme: alternatives, each a
     * list of schemes whose credentials are sent together, an empty one marking authentication
     * optional. `null` is the client's default, for an operation that declares none of its own; `[]`
     * an operation that sends no credential. See `authorizeRequest()`.
     *
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,mixed> $headers
     * @param string|int|list<string|int>|null $unwrap
     * @param class-string<BasePage<mixed>>|null $page
     * @param class-string<BaseStream<mixed>>|null $stream
     * @param RequestOptions|array<string,mixed>|null $options
     * @param list<list<string>>|null $security
     *
     * @return BaseResponse<mixed>
     */
    public function request(
        string $method,
        string|array $path,
        array $query = [],
        array $headers = [],
        mixed $body = null,
        string|int|array|null $unwrap = null,
        string|Converter|ConverterSource|null $convert = null,
        ?string $page = null,
        ?string $stream = null,
        RequestOptions|array|null $options = [],
        ?array $security = null,
    ): BaseResponse {
        // Before `buildRequest`, so a `Client` subclass overriding it keeps its signature and receives
        // the request with its credentials already merged in. Credentials a subclass adds there, or a
        // middleware adds later, are not seen by `authorizeRequest()`; override that instead.
        [$query, $headers] = $this->authorizeRequest(
            $security,
            path: $path,
            query: $query,
            headers: $headers,
            opts: $options,
        );
        [$req, $opts] = $this->buildRequest(
            method: $method,
            // @phpstan-ignore argument.type
            path: $path,
            query: $query,
            // @phpstan-ignore argument.type
            headers: $headers,
            body: $body,
            // @phpstan-ignore argument.type
            opts: $options,
        );
        // A later page replays `$req` through this method, and must select its credentials from the same
        // requirements rather than the client's default, which may send what this operation never asked for.
        $req['security'] = $security;
        [
            'method' => $method,
            'path' => $path,
            'query' => $query,
            'headers' => $headers,
            'body' => $data,
        ] = $req;
        assert(!is_null($opts->requestFactory));

        // Joined here rather than stored joined: a page replays `$req` through this method, and
        // re-joining the unjoined path sends the base URL's and the path's own query strings exactly
        // once, as written, on every page — the joined URI would carry them into the replay's path.
        $uri = Util::joinUri(
            $this->baseUrl,
            path: $path,
            query: $query,
        )->__toString();

        $request = $opts->requestFactory->createRequest($method, uri: $uri);
        $request = Util::withSetHeaders($request, headers: $headers);
        $request = $this->transformRequest($request);

        // @phpstan-ignore-next-line argument.type
        $rsp = $this->sendRequest(
            $opts,
            req: $request,
            data: $data,
            redirectCount: 0,
            retryCount: 0,
        );

        // @phpstan-ignore-next-line argument.type
        return new RawResponse(
            client: $this,
            request: $request,
            response: $rsp,
            options: $opts,
            requestInfo: $req,
            unwrap: $unwrap,
            stream: $stream,
            page: $page,
            convert: $convert ?? 'null',
        );
    }

    /**
     * @internal
     *
     * The query and headers a request is sent with once the client's credentials for `$security` are
     * merged in, or a throw when the request cannot be sent without one it does not have; see
     * `request()` for `$security`. `$path` is read only for the query a followed next-page link
     * carries in itself. This client holds no credentials, so both come back unchanged; a generated
     * client with security schemes overrides it.
     *
     * @param list<list<string>>|null $security
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,mixed> $headers
     * @param RequestOptions|array<string,mixed>|null $opts
     *
     * @return array{array<string,mixed>, array<string,mixed>}
     */
    protected function authorizeRequest(
        ?array $security,
        string|array $path,
        array $query,
        array $headers,
        RequestOptions|array|null $opts,
    ): array {
        return [$query, $headers];
    }

    /**
     * @internal
     *
     * Whether the client's base URL names this machine (`localhost`, `127.0.0.1` or `::1`), which is
     * what lets a signed upload go to a plain `http:` URL on this machine: local development, where
     * the API and its upload host both run here.
     */
    public function hasLoopbackBaseUrl(): bool
    {
        return in_array(
            strtolower(trim($this->baseUrl->getHost(), '[]')),
            ['localhost', '127.0.0.1', '::1'],
            strict: true,
        );
    }

    /**
     * @internal
     *
     * The options a call is sent with — the client's, then the call's, then a method's configured
     * fallbacks — for a request the SDK sends without `request()`: a signed upload's send to its
     * pre-signed URL carries none of the client's credentials, headers or middleware, but keeps its
     * timeout and retry budget.
     *
     * @param RequestOpts|null $opts
     */
    public function resolveRequestOptions(RequestOptions|array|null $opts): RequestOptions
    {
        return RequestOptions::parse($this->options, $opts)->resolveFallbacks();
    }

    /**
     * @internal
     *
     * Applies this client's retry policy to an attempt sent without `request()` — a signed upload's
     * send to its pre-signed URL — so it is retried by exactly the rules the client's own requests
     * follow: `shouldRetry` decides, and `retryDelay` sets the wait, which this sleeps through.
     * Returns whether to send the attempt again; `$rsp` is null when no response arrived.
     */
    public function waitToRetry(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp,
    ): bool {
        if (!$this->shouldRetry($opts, retryCount: $retryCount, rsp: $rsp)) {
            return false;
        }

        $this->sleep($this->retryDelay(
            $opts,
            retryCount: $retryCount,
            rsp: $rsp,
        ));

        return true;
    }

    /**
     * @internal
     */
    protected function generateIdempotencyKey(): string
    {
        $hex = bin2hex(random_bytes(32));

        return "scalar-php-retry-{$hex}";
    }

    /**
     * @internal
     *
     * The absolute URL a page follows to fetch the next one, from the link its response carried.
     *
     * The link is resolved against the URL the page was requested from — the stored request's path
     * joined to the base URL exactly as `request()` joins it, which is the operation's own host when
     * it is served from one — so a relative (`items?page=2`) or query-only (`?page=2`) link lands on
     * the resource that returned it, and a path-absolute one stays on that host. The stored query is
     * left off: a link that names a query of its own replaces it. The follow-up request carries this
     * client's credentials, so a link to another scheme, host or port is refused rather than dialed: a
     * server must not be able to send the caller's key elsewhere by naming it as the next page. Ports
     * are compared as dialed, so `https://host:443` is `https://host`. A server never echoes the
     * base URL's userinfo in its links, so a link with none keeps the client's, and a link naming
     * different userinfo is refused. The message names neither URL, since either may carry a token.
     */
    public function nextPageUrl(
        string $reference,
        string $requestPath = '',
    ): string {
        assert(!is_null($this->options->uriFactory));
        $factory = $this->options->uriFactory;
        $base = Util::joinUri($this->baseUrl, path: $requestPath)->withQuery(
            '',
        );

        try {
            $link = $factory->createUri($reference);
        } catch (\InvalidArgumentException) {
            throw new \RuntimeException(
                'The next page URL could not be parsed',
            );
        }

        if ('' === $link->getScheme()) {
            $link = $this->resolveRelativeLink($base, link: $link);
        }

        // An absolute or network-path link is taken as written, so its path is normalized here as a
        // resolved one already was: a page compares the URL it is about to fetch with the one it was
        // fetched from, and `a/../b` must read the same as `b` there. An empty path below an authority
        // is `/` (RFC 3986 section 6.2.3); left empty, `Util::joinUri` would keep the base URL's path.
        $path = $link->getPath();
        $link = $link->withPath(
            '' === $path
                ? '/'
                : (
                    str_starts_with($path, '/')
                        ? self::removeDotSegments($path)
                        : $path
                ),
        );

        if ('' === $link->getUserInfo() && '' !== $base->getUserInfo()) {
            [$user, $password] = explode(':', $base->getUserInfo(), 2)
            + [1 => null];
            $link = $link->withUserInfo($user, $password);
        }

        if (
            self::origin($link) !== self::origin($base)
            || $link->getUserInfo() !== $base->getUserInfo()
        ) {
            throw new \RuntimeException(
                'Refusing to follow a next page URL that points away from this client\'s base URL',
            );
        }

        return $link->withFragment('')->__toString();
    }

    /**
     * @internal
     *
     * The caller's extra query parameters a followed next-page link does not already name.
     *
     * A link carries its own query, which `Util::joinUri` sends ahead of the request's parameters, so
     * an extra the link also names would go out twice; the link's value wins and the extra is left
     * off. A key counts as named when the link spells it bare or as the head of a bracketed or dotted
     * key (`filter[kind]`, `filter.kind`), the two ways a nested extra is encoded.
     *
     * @param array<string,mixed> $params
     *
     * @return array<string,mixed>
     */
    public static function queryParamsBesideLink(
        string $url,
        array $params,
    ): array {
        $named = [];
        foreach (explode(
            '&',
            (string) parse_url($url, PHP_URL_QUERY),
        ) as $pair) {
            if ('' !== $pair) {
                $named[] = urldecode(explode('=', $pair, 2)[0]);
            }
        }

        return array_filter(
            $params,
            static function (int|string $key) use ($named): bool {
                foreach ($named as $name) {
                    if (
                        $name === (string) $key
                        || str_starts_with($name, $key . '[')
                        || str_starts_with($name, $key . '.')
                    ) {
                        return false;
                    }
                }

                return true;
            },
            ARRAY_FILTER_USE_KEY,
        );
    }

    /**
     * The scheme, host and dialed port of a URL: its port, or the scheme's default when it names
     * none. A PSR-7 URI drops a default port it was given, so comparing raw ports would hold
     * `https://host:443` and `https://host` apart only on implementations that keep it.
     *
     * @return array{string, string, ?int}
     */
    private static function origin(UriInterface $uri): array
    {
        $scheme = strtolower($uri->getScheme());

        return [
            $scheme,
            strtolower($uri->getHost()),
            $uri->getPort() ?? ['http' => 80, 'https' => 443][$scheme] ?? null,
        ];
    }

    /**
     * @internal
     *
     * The target of the first link in a `Link` header (RFC 8288) whose relation list includes `$rel`,
     * or null when none does.
     *
     * Every header line is read, and each line may hold several comma-separated links. Relations are
     * compared case-insensitively, as the RFC registers them, and a `rel` may list several
     * space-separated types (`rel="next last"`).
     *
     * @param list<string> $values
     */
    public static function linkHeaderTarget(array $values, string $rel): ?string
    {
        foreach ($values as $value) {
            // A link's parameters run to the next comma outside a quoted string, so a quoted
            // `title="a, b"` does not cut its `rel` off. A quoted string may escape a quote (`\"`),
            // which does not end it (RFC 7230 section 3.2.6).
            preg_match_all(
                '/<([^>]*)>((?:[^,<"]|"(?:[^"\\\\]|\\\\.)*")*)/',
                $value,
                $links,
                PREG_SET_ORDER,
            );
            foreach ($links as [, $target, $params]) {
                // Parameters are read one by one with every quoted value consumed whole, so a
                // `;rel=` inside an earlier quoted value is never taken for the link's own `rel`.
                preg_match_all(
                    '/;\s*([^;=\s]+)\s*(?:=\s*(?:"((?:[^"\\\\]|\\\\.)*)"|([^;\s]*)))?/',
                    $params,
                    $pairs,
                    PREG_SET_ORDER,
                );
                foreach ($pairs as $pair) {
                    if ('rel' !== strtolower($pair[1])) {
                        continue;
                    }
                    $quoted =
                        preg_replace('/\\\\(.)/', '$1', $pair[2] ?? '') ?? '';
                    $relations = preg_split(
                        '/\s+/',
                        strtolower(trim($quoted ?: $pair[3] ?? '')),
                    );
                    if (in_array(strtolower($rel), $relations ?: [], true)) {
                        return $target;
                    }

                    // Only the first `rel` of a link counts, as RFC 8288 section 3.3 says.
                    break;
                }
            }
        }

        return null;
    }

    /**
     * Resolves a link with no scheme against the URL the page was requested from (`$base`).
     *
     * A network-path link (`//host/path`) takes the base's scheme; a path-absolute one keeps the base's
     * origin; a query-only one keeps the base's path; and any other path is resolved against the
     * base path's directory, as RFC 3986 section 5.2 merges them, with its `.` and `..` segments
     * removed so a server that does not normalize paths still finds the page.
     */
    private function resolveRelativeLink(
        UriInterface $base,
        UriInterface $link,
    ): UriInterface {
        if ('' !== $link->getAuthority()) {
            return $link->withScheme($base->getScheme());
        }

        $path = $link->getPath();
        if ('' === $path) {
            return $base->withQuery(
                '' !== $link->getQuery()
                    ? $link->getQuery()
                    : $base->getQuery(),
            );
        }
        if (!str_starts_with($path, '/')) {
            $directory = $base->getPath();
            $slash = strrpos($directory, '/');
            $path =
                (false === $slash ? '/' : substr($directory, 0, $slash + 1))
                . $path;
        }

        return $base->withPath(self::removeDotSegments($path))->withQuery(
            $link->getQuery(),
        );
    }

    /**
     * Removes the `.` and `..` segments from an absolute path, as RFC 3986 section 5.2.4 does; a `..`
     * past the root stays at the root.
     */
    private static function removeDotSegments(string $path): string
    {
        $segments = [];
        foreach (explode('/', $path) as $segment) {
            if ('..' === $segment) {
                if (count($segments) > 1) {
                    array_pop($segments);
                }
            } elseif ('.' !== $segment) {
                $segments[] = $segment;
            }
        }
        // A path ending in a dot segment names a directory, so it keeps its trailing slash.
        $last = substr($path, (int) strrpos($path, '/') + 1);

        return (
            implode('/', $segments)
            . ('.' === $last || '..' === $last ? '/' : '')
        );
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        $options = RequestOptions::parse(
            $this->options,
            $opts,
        )->resolveFallbacks();
        $options->middleware = self::composeMiddleware(
            $this->options->middleware ?? [],
            $options->middleware ?? [],
        );

        $body = Util::mergeBody(
            $body,
            extraBody: $options->extraBodyParams ?? null,
        );

        $parsedPath = Util::parsePath($path);

        // An extra query parameter replaces a declared one of the same name rather than joining it:
        // merging recursively turned `k=a` plus an extra `k=b` into the list `k[0]=a&k[1]=b`.
        // `array_replace` rather than `array_merge`, which renumbers integer-like keys.
        /** @var array<string,mixed> $mergedQuery */
        $mergedQuery = array_replace($query, $options->extraQueryParams ?? []);
        // A key the caller chose for this call wins: `idempotencyKey`, then the header itself sent
        // through the method's headers or the call's `extraHeaders`, in any casing. It is sent on
        // any method, GET included. Only when neither is set is one generated, and never for a GET:
        // a read changes nothing a replay could repeat, so it carries no automatic key. The key is
        // fixed here, once per call, so every retry and redirect of the call resends the same one.
        // A later page is a call of its own: `nextPageRequest` strips the page before's key, so it
        // gets a fresh one here, or none for a GET page. The client's own options never set it:
        // they hold no `idempotencyKey` (see the constructor), and a header in their `extraHeaders`
        // is replaced like before, or left off on a GET, since one key on every call would have the
        // server answer each later call with the first one's result.
        $idempotencyKey = $options->idempotencyKey ?? null;
        $callHeaders = [
            ...$headers,
            ...(RequestOptions::parse($opts)->extraHeaders ?? []),
        ];
        $idempotencyHeaders = match (true) {
            !$this->idempotencyHeader => [],
            null !== $idempotencyKey => [
                $this->idempotencyHeader => $idempotencyKey,
            ],
            self::hasHeader($this->idempotencyHeader, headers: $callHeaders)
                => [],
            // `null` rather than nothing, so a value set on the client is left off too rather than sent
            // as one fixed key on every GET (`Util::withSetHeaders` removes a header set to `null`).
            'GET' === strtoupper($method) => [$this->idempotencyHeader => null],
            default => [
                $this->idempotencyHeader => $this->generateIdempotencyKey(),
            ],
        };

        /** @var array<string,string|list<string>|null> $mergedHeaders */
        $mergedHeaders = [
            ...$this->headers,
            ...$headers,
            ...($options->extraHeaders ?? []),
            ...$idempotencyHeaders,
        ];

        $req = [
            'method' => strtoupper($method),
            'path' => $parsedPath,
            'query' => $mergedQuery,
            'headers' => $mergedHeaders,
            'body' => $body,
        ];

        return [$req, $options];
    }

    /**
     * @internal
     *
     * The request and options a later page of a paginated call is sent with: the previous page's
     * request with its idempotency key removed — the configured header's value from its headers and
     * its `extraHeaders`, in any casing, and any `idempotencyKey` — so `buildRequest` gives the
     * page a key of its own, or none for a GET, which gets no generated key. A `null` entry for the
     * header, the caller opting the call out of a key, is kept, so no page sends one. A key belongs
     * to the one request it was sent with: resending page one's would have a server that honours it
     * answer every later page with page one's response, and a cursor that never advances. Retries
     * of one page still share its key, since `sendRequest` resends the request `buildRequest`
     * built.
     *
     * @param NormalizedRequest $req
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    public function nextPageRequest(array $req, RequestOptions $opts): array
    {
        $opts = $opts->withoutIdempotencyKey();
        $header = $this->idempotencyHeader;
        if (!$header) {
            return [$req, $opts];
        }

        $req['headers'] = self::withoutHeaderValue(
            $header,
            headers: $req['headers'],
        );
        if (null !== ($opts->extraHeaders ?? null)) {
            $opts = $opts->withExtraHeaders(self::withoutHeaderValue(
                $header,
                headers: $opts->extraHeaders,
            ));
        }

        return [$req, $opts];
    }

    /**
     * `$headers` without a value for `$name`, compared case-insensitively as HTTP header names are.
     *
     * A `null` entry is kept: it is the caller asking for the header to be left off (`Util::withSetHeaders`
     * removes it, and `buildRequest` generates no key beside it), and that opt-out holds for every page
     * of the call, not only the first.
     *
     * @template T
     *
     * @param array<string,T> $headers
     *
     * @return array<string,T>
     */
    private static function withoutHeaderValue(
        string $name,
        array $headers,
    ): array {
        return array_filter(
            $headers,
            static fn($value, $key): bool => (
                null === $value
                || 0 !== strcasecmp((string) $key, $name)
            ),
            ARRAY_FILTER_USE_BOTH,
        );
    }

    /**
     * Whether `$headers` sets `$name`, compared case-insensitively as HTTP header names are.
     *
     * Private so the name stays free for `Client`: a client-level operation or a consumer's subclass
     * declaring its own `hasHeader()` would otherwise fail to load against this static one.
     *
     * @param array<array-key,mixed> $headers
     */
    private static function hasHeader(string $name, array $headers): bool
    {
        foreach (array_keys($headers) as $key) {
            if (0 === strcasecmp((string) $key, $name)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @internal
     *
     * The middleware a request runs: the client's, outermost, then the call's own.
     *
     * Merging options replaces a list rather than joining it, so the merged `$call` holds either the
     * call's list or, when the call set none, the client's again. A page replays its merged options
     * as the next request's, which already start with the client's list. Entries the client list
     * already holds are dropped from `$call`, compared by identity, so neither case runs a client
     * middleware twice; the same instance given at both levels therefore runs once, outermost.
     *
     * @param list<MiddlewareItem> $client
     * @param list<MiddlewareItem> $call
     *
     * @return list<MiddlewareItem>
     */
    protected static function composeMiddleware(
        array $client,
        array $call,
    ): array {
        $own = array_filter(
            $call,
            static fn($middleware) => !in_array($middleware, $client, true),
        );

        return [...$client, ...array_values($own)];
    }

    /**
     * @internal
     *
     * Wraps `$send` in the request's middleware, the first entry outermost, so each one's `$next`
     * runs the entries after it and then the transport.
     *
     * @param \Closure(RequestInterface): ResponseInterface $send
     *
     * @return \Closure(RequestInterface): ResponseInterface
     */
    protected function applyMiddleware(
        \Closure $send,
        RequestOptions $opts,
    ): \Closure {
        foreach (array_reverse($opts->middleware ?? []) as $middleware) {
            $next = $send;
            $send = $middleware instanceof Middleware
                ? static fn(RequestInterface $req): ResponseInterface => $middleware->handle(
                    $req,
                    $next,
                    $opts,
                )
                : static fn(RequestInterface $req): ResponseInterface => $middleware(
                    $req,
                    $next,
                    $opts,
                );
        }

        return $send;
    }

    protected function transformRequest(RequestInterface $request): RequestInterface
    {
        return $request;
    }

    /**
     * @internal
     *
     * The request a followed redirect (see {@see isFollowedRedirect()}) sends next, and the body that
     * request carries.
     *
     * `Location` is resolved against the URI that was redirected (RFC 3986 section 5.2), so an
     * absolute target inherits none of its port, userinfo or query. Only http and https are followed,
     * and never from https down to http, which would send the request and its credentials in clear.
     *
     * A 303 answering anything but HEAD, and a 301 or 302 answering a POST, is fetched again as a
     * bodiless GET, as the fetch spec does. Every other redirect keeps its method and resends its body:
     * a PUT, PATCH or DELETE answered with a 301 (a trailing-slash canonicalisation, say) must not turn
     * into a GET that succeeds without doing what was asked. It can only resend a body it can rewind:
     * a consumed stream would arrive empty, and the server would act on it.
     *
     * Leaving the origin (scheme, host and port, default ports normalized) drops every credential
     * header the request carried, so a redirect cannot hand them to another host: `Authorization`,
     * `Cookie`, `Proxy-Authorization`, and each header the SDK's auth schemes place, whether the client
     * or a per-call `extraHeaders` set it. The drop follows the request, so a chain that comes back to
     * the first origin arrives without them. A query-placed key cannot leave at all: no query is
     * merged into a target with an authority of its own. The hop is marked with
     * {@see Middleware::CROSS_ORIGIN_REDIRECT_HEADER} so the caller's middleware, which still runs on
     * it, can tell not to add a credential back.
     *
     * @param bool|int|float|string|resource|StreamInterface|\Traversable<mixed,>|array<string,mixed>|null $data
     *
     * @return array{RequestInterface, mixed}
     */
    protected function followRedirect(
        ResponseInterface $rsp,
        RequestInterface $req,
        mixed $data = null,
    ): array {
        $location = trim($rsp->getHeaderLine('Location'));
        // `sendRequest` only calls this for a response `isFollowedRedirect` accepted, which has a
        // `Location`; the check stays for a subclass or direct call handing it any 3xx.
        if ('' === $location) {
            throw new APIConnectionException(
                $req,
                message: 'Redirection without Location header',
            );
        }

        $from = $req->getUri();

        try {
            $to = Util::resolveUri($from, reference: $location);
        } catch (\InvalidArgumentException $e) {
            throw new APIConnectionException(
                $req,
                previous: $e,
                message: 'Redirection with unusable Location header',
            );
        }

        $scheme = strtolower($to->getScheme());
        if ('http' !== $scheme && 'https' !== $scheme) {
            throw new APIConnectionException(
                $req,
                message: 'Redirection to unsupported scheme',
            );
        }
        if ('https' === strtolower($from->getScheme()) && 'http' === $scheme) {
            throw new APIConnectionException(
                $req,
                message: 'Redirection from https to insecure http',
            );
        }

        $code = $rsp->getStatusCode();
        $method = strtoupper($req->getMethod());
        $next = $req->withUri($to);
        if (
            303 === $code && 'HEAD' !== $method
            || (301 === $code || 302 === $code) && 'POST' === $method
        ) {
            // The headers that described the dropped body would describe nothing (the fetch spec's list).
            foreach ([
                'Content-Type',
                'Content-Length',
                'Content-Encoding',
                'Content-Language',
                'Content-Location',
            ] as $name) {
                $next = $next->withoutHeader($name);
            }
            $next = $next->withMethod('GET');
            $data = null;
        } elseif (!self::isReplayable($data)) {
            throw new APIConnectionException(
                $req,
                message: 'Redirection would resend a request body that cannot be rewound',
            );
        }

        if (self::origin($from) === self::origin($to)) {
            // A query-placed key was sent to this origin already, and a relative `Location` (`/v2/x`)
            // cannot carry it, so it rides along exactly as a header credential does.
            return [
                $next->withUri(self::withQueryKeys(
                    $to,
                    from: $from,
                    keys: $this->credentialQueryKeys(),
                )),
                $data,
            ];
        }

        foreach ([
            'Authorization',
            'Cookie',
            'Proxy-Authorization',
            ...$this->credentialHeaders(),
        ] as $name) {
            $next = $next->withoutHeader($name);
        }
        // The hop still runs through the caller's middleware, which cannot otherwise tell it left the
        // origin and could add a token right back; the header says so, and `sendRequest` removes it
        // before the transport sees the request. It rides `$next` from here on, so it is as sticky as
        // the drop itself.
        $next = $next->withHeader(
            Middleware::CROSS_ORIGIN_REDIRECT_HEADER,
            '1',
        );

        // The target's query is the `Location`'s own, never merged from `$from`, so no query-placed key
        // of ours can reach the other origin, and a key the server wrote there (a signed download
        // link's `token=`) is its own and stays.
        return [$next, $data];
    }

    /**
     * Whether a response is a redirect the client follows: a 301, 302, 303, 307 or 308 that names a
     * `Location`, the statuses the fetch spec follows. A 300 only offers choices, a 304 tells a
     * conditional request its copy is current, and a redirect with no `Location` names no target, so
     * none of them is a hop.
     */
    private static function isFollowedRedirect(ResponseInterface $rsp): bool
    {
        return (
            in_array($rsp->getStatusCode(), [301, 302, 303, 307, 308], true)
            && '' !== trim($rsp->getHeaderLine('Location'))
        );
    }

    /**
     * @internal
     *
     * Every header the SDK's auth schemes place a credential in, beyond `Authorization`. A redirect
     * that leaves the origin drops them; see {@see followRedirect()}. The generated client lists its
     * own, read from the document's security schemes.
     *
     * @return list<string>
     */
    protected function credentialHeaders(): array
    {
        return [];
    }

    /**
     * @internal
     *
     * Every query key the SDK's auth schemes place a credential in. A redirect that stays on the
     * origin carries them over to a target that does not set them; see {@see followRedirect()}.
     *
     * @return list<string>
     */
    protected function credentialQueryKeys(): array
    {
        return [];
    }

    /**
     * The query key of one `key=value` pair, decoded, so `api%5Fkey=` is recognized as `api_key`.
     */
    private static function queryPairKey(string $pair): string
    {
        return urldecode(explode('=', $pair, 2)[0]);
    }

    /**
     * `$uri` with each query pair of `$from` named by `$keys` appended, unless `$uri` already has that
     * key — the redirect's own value wins.
     *
     * @param list<string> $keys
     */
    private static function withQueryKeys(
        UriInterface $uri,
        UriInterface $from,
        array $keys,
    ): UriInterface {
        if ([] === $keys || '' === $from->getQuery()) {
            return $uri;
        }

        $pairs = '' === $uri->getQuery() ? [] : explode('&', $uri->getQuery());
        $present = array_map(self::queryPairKey(...), $pairs);
        foreach (explode('&', $from->getQuery()) as $pair) {
            $key = self::queryPairKey($pair);
            if (
                in_array($key, $keys, strict: true)
                && !in_array($key, $present, strict: true)
            ) {
                $pairs[] = $pair;
            }
        }

        return $uri->withQuery(implode('&', $pairs));
    }

    /**
     * @internal
     */
    protected function shouldRetry(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp,
    ): bool {
        if ($retryCount >= $opts->maxRetries) {
            return false;
        }

        // No response: the request failed or timed out before one arrived, which is as temporary as
        // a 5xx.
        if (null === $rsp) {
            return true;
        }

        // A server that says whether to retry is taken at its word, ahead of the status code.
        $shouldRetry = strtolower(trim($rsp->getHeaderLine('x-should-retry')));
        if ('true' === $shouldRetry) {
            return true;
        }
        if ('false' === $shouldRetry) {
            return false;
        }

        $code = $rsp->getStatusCode();

        return 408 == $code || 409 == $code || 429 == $code || $code >= 500;
    }

    /**
     * @internal
     */
    protected function retryDelay(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp,
    ): float {
        if (null !== ($requested = $this->requestedRetryDelay($rsp))) {
            return $requested;
        }

        // Exponential: the first retry waits `initialRetryDelay`, each later one twice the last. The
        // jitter is taken off after the cap, so clients that all reached it still spread out.
        $backoff = min(
            $opts->initialRetryDelay * (2 ** $retryCount),
            $opts->maxRetryDelay,
            self::MAX_RETRY_DELAY,
        );
        $jitter = 1 - ((0.25 * mt_rand()) / mt_getrandmax());

        return max(0.0, $backoff * $jitter);
    }

    /**
     * @internal
     *
     * The wait a response asks for, in seconds, or null to fall back to backoff.
     *
     * `retry-after-ms` (non-standard, but more precise) wins over `Retry-After`, which is seconds or
     * an HTTP date. A request is synchronous, so a wait longer than a minute is not honoured: an
     * unbounded header would park the caller — a web worker, say — for as long as a server asked.
     * Nor is one of zero or less, or a date already past, which would retry with no pause at all.
     */
    protected function requestedRetryDelay(?ResponseInterface $rsp): ?float
    {
        $seconds = null;
        $millis = trim($rsp?->getHeaderLine('retry-after-ms') ?? '');
        $header = trim($rsp?->getHeaderLine('retry-after') ?? '');

        if (is_numeric($millis)) {
            $seconds = floatval($millis) / 1000;
        } elseif (is_numeric($header)) {
            $seconds = floatval($header);
        } elseif ('' !== $header) {
            // An HTTP date: wait until then. One already past (clock skew, a stale proxy) asks for
            // nothing usable, so it falls back to backoff like a zero or negative number does.
            try {
                $date = new \DateTimeImmutable($header);
                $seconds = $date->getTimestamp() - microtime(true);
            } catch (\Exception) {
                // `DateMalformedStringException` only exists from PHP 8.3; earlier versions throw a
                // plain `Exception`, which it extends. An unparseable header falls back to backoff.
            }
        }

        // Only a wait above zero and at most a minute is honoured; zero would retry with no pause at
        // all, `maxRetries` times in a row.
        return null !== $seconds
        && is_finite($seconds)
        && $seconds > 0
        && $seconds <= 60
            ? $seconds
            : null;
    }

    /**
     * @internal
     *
     * @param bool|int|float|string|resource|StreamInterface|\Traversable<mixed,>|array<string,mixed>|null $data
     */
    protected function sendRequest(
        RequestOptions $opts,
        RequestInterface $req,
        mixed $data,
        int $retryCount,
        int $redirectCount,
        ?string $logId = null,
    ): ResponseInterface {
        assert(null !== $opts->streamFactory && null !== $opts->transporter);
        // One id per call, carried through its retries and redirects so their log lines group.
        $logId ??= RequestLog::id();

        // `$req` stays bodiless: a retry or redirect recurses with it, so every attempt encodes its
        // body afresh. Encoding onto an already-sent request would append a second multipart
        // `boundary=` to its Content-Type, and a server reads the first one, which no longer frames
        // the body.
        /** @var RequestInterface */
        $req = $req->withHeader('X-Scalar-Retry-Count', strval($retryCount));
        // A stream body was read by the attempt before, so a retry or redirect sends it again from
        // the start. A retry only gets here with a seekable one; see `isReplayable`.
        if (
            ($retryCount > 0 || $redirectCount > 0)
            && $data instanceof StreamInterface
            && $data->isSeekable()
        ) {
            $data->rewind();
        }
        $sent = Util::withSetBody($opts->streamFactory, req: $req, body: $data);
        // A `FileParam`'s resource is the caller's handle, which `withSetBody` wraps in a PSR-7 stream
        // that closes it once released. The guard detaches that stream when this attempt is left,
        // however it is left (a response, a redirect, or a throw from a middleware or a log sink), so
        // the handle stays open for the caller to read again or close, as the multipart and
        // signed-upload paths leave it.
        $borrowed = $data instanceof FileParam && is_resource($data->data)
            ? Util::detachOnRelease($sent->getBody())
            : null;

        // Whether the response streams is read from the request, not from the transporter's type: a
        // plain client set as `streamingTransporter` still streams, and the wrapper only unwraps.
        $stream = Util::isStreamingRequest($sent);
        $transporter = $stream
            ? $opts->streamingTransporter ?? $opts->transporter
            : $opts->transporter;
        $client = $transporter instanceof StreamingHttpClient
            ? $transporter->inner
            : $transporter;

        $rsp = null;
        $err = null;
        // Zero stands for "no SDK timeout": Guzzle reads a zero timeout the same way, which is what
        // lets an explicit zero lift a deadline the transport was built with. Its stream handler then
        // falls back to PHP's `default_socket_timeout`, so a streamed call still waits only that long.
        $timeout = max(0.0, $opts->timeout);

        $explicit = $opts->isExplicit('timeout');

        // Tells the server how long this client waits, in whole seconds: the deadline the transport
        // enforces, which a Guzzle client's own `timeout` can set instead of the SDK's. Left out when it
        // is unknown — a client the SDK gave no timeout keeps one it cannot read (see
        // `StreamingHttpClient::appliedTimeout`) — when there is none, when it is too large for an
        // `int` (`INF` included), and when the caller sent the header themselves. A sub-second
        // timeout reports 1, since `0` would read as no timeout at all.
        $applied = StreamingHttpClient::appliedTimeout(
            $client,
            timeout: $timeout,
            explicit: $explicit,
            stream: $stream,
        );
        if (
            null !== $applied
            && $applied < PHP_INT_MAX
            && !$sent->hasHeader('X-Scalar-Timeout')
        ) {
            /** @var RequestInterface */
            $sent = $sent->withHeader(
                'X-Scalar-Timeout',
                strval(max(1, (int) $applied)),
            );
        }

        // The transport is the innermost step, so every middleware sees each attempt, and what one
        // returns is judged below exactly like a response from the HTTP client. It times its own last
        // send: `isTimeout` compares that against the timeout, since time a middleware spends around
        // `$next` (a throttle, a token refresh) would read a quick refusal as a timeout.
        $transportSeconds = null;
        $send = $this->applyMiddleware(
            static function (RequestInterface $r) use (
                $client,
                $timeout,
                $stream,
                $explicit,
                &$transportSeconds,
            ): ResponseInterface {
                $sentAt = hrtime(true);

                try {
                    // The cross-origin marker is for middleware only; see `followRedirect`.
                    return StreamingHttpClient::send(
                        $client,
                        request: $r->withoutHeader(Middleware::CROSS_ORIGIN_REDIRECT_HEADER),
                        timeout: $timeout,
                        stream: $stream,
                        explicit: $explicit,
                    );
                } finally {
                    $transportSeconds = (hrtime(true) - $sentAt) / 1e9;
                }
            },
            $opts,
        );

        $prefix = RequestLog::prefix($logId, retryCount: $retryCount);
        if (RequestLog::enabled($opts, 'debug')) {
            RequestLog::writeHeaders(
                $opts,
                "{$prefix} sending " . RequestLog::describe($sent),
                $sent,
            );
        }

        // A middleware's `RetryableException` asks for a retry the way a dropped connection does:
        // no response, so `shouldRetry` reads it as a transport failure.
        $retryable = null;
        // Started after the debug line so a slow log sink does not count toward the logged duration.
        $started = hrtime(true);

        try {
            $rsp = $send($sent);
        } catch (RetryableException $e) {
            $retryable = $e;
        } catch (ClientExceptionInterface $e) {
            $err = $e;
        }

        $elapsed = (hrtime(true) - $started) / 1e9;
        $timedOut =
            null !== $err
            && $this->isTimeout(
                $err,
                // A client exception a middleware threw without sending has no transport time of its own.
                elapsed: $transportSeconds ?? $elapsed,
                timeout: $applied,
            );

        $code = $rsp?->getStatusCode();
        $outcome = match (true) {
            null !== $rsp => (string) $code,
            null !== $retryable => 'retry requested by middleware',
            $timedOut => 'timed out',
            default => 'connection error',
        };
        // Built only when `info` is on: the default level writes nothing, and every attempt would
        // otherwise re-encode its URL for a line that is thrown away.
        $line = RequestLog::enabled($opts, 'info')
            ? sprintf(
                '%s %s %s in %dms',
                $prefix,
                RequestLog::describe($sent),
                $outcome,
                (int) round($elapsed * 1000),
            )
            : '';

        if (null !== $rsp && self::isFollowedRedirect($rsp)) {
            // Logged before the hop is checked, so a redirect that cannot be followed — past the limit,
            // or to a refused target — still leaves its line, and `debug` shows the `Location` it gave.
            RequestLog::write($opts, 'info', "{$line} - redirect");
            RequestLog::writeHeaders($opts, "{$prefix} response headers", $rsp);

            if ($redirectCount >= 20) {
                throw new APIConnectionException(
                    $sent,
                    message: 'Maximum redirects exceeded',
                );
            }

            // The bodiless `$req`, not `$sent`, is redirected: the body is encoded again on the next hop.
            [$next, $data] = $this->followRedirect(
                $rsp,
                req: $req,
                data: $data,
            );

            return $this->sendRequest(
                $opts,
                req: $next,
                data: $data,
                retryCount: $retryCount,
                redirectCount: ++$redirectCount,
                logId: $logId,
            );
        }

        // Any other 3xx — a 304 answering a conditional request, a 300, a redirect status without a
        // `Location` — is the server's answer rather than a hop, so it fails as a status error, like a 4xx.
        if ($code >= 300 || is_null($rsp)) {
            $retry =
                $this->shouldRetry($opts, retryCount: $retryCount, rsp: $rsp)
                && self::isReplayable($data);
            $remaining = max(0, $opts->maxRetries - $retryCount);
            RequestLog::write(
                $opts,
                'info',
                $line
                . ' - '
                . (
                    $retry
                        ? "retrying, {$remaining} attempts remaining"
                        : 'not retried'
                ),
                null === ($err ?? $retryable)
                    ? []
                    : [
                        'error' => RequestLog::redact(
                            ($err ?? $retryable)->getMessage(),
                        ),
                    ],
            );
            if (null !== $rsp) {
                RequestLog::writeHeaders(
                    $opts,
                    "{$prefix} response headers",
                    $rsp,
                );
            }

            if (!$retry) {
                // Out of retries, a middleware's own exception reaches the caller as it threw it.
                if (null !== $retryable) {
                    throw $retryable;
                }

                $exn = match (true) {
                    !is_null($rsp) => APIStatusException::from(
                        request: $sent,
                        response: $rsp,
                    ),
                    $timedOut => new APITimeoutException($sent, previous: $err),
                    default => new APIConnectionException(
                        $sent,
                        previous: $err,
                    ),
                };

                throw $exn;
            }

            $delay = $this->retryDelay(
                $opts,
                retryCount: $retryCount,
                rsp: $rsp,
            );
            // Nothing reads a failed attempt's body, and a streamed one still holds its connection
            // open, which would otherwise stay held through the wait and the whole retry.
            $rsp?->getBody()->close();
            $this->sleep($delay);

            return $this->sendRequest(
                $opts,
                req: $req,
                data: $data,
                retryCount: ++$retryCount,
                redirectCount: $redirectCount,
                logId: $logId,
            );
        }

        RequestLog::write($opts, 'info', $line);
        RequestLog::writeHeaders($opts, "{$prefix} response headers", $rsp);

        return $rsp;
    }

    /**
     * @internal
     *
     * Whether a failed request is a timeout. PSR-18 reports one as a plain client exception, so a
     * failure that took at least the timeout the transport applied is read as one; curl's own timeout
     * code is checked as well. Both are only known for Guzzle.
     */
    protected function isTimeout(
        ClientExceptionInterface $err,
        float $elapsed,
        ?float $timeout,
    ): bool {
        if (null !== $timeout && $elapsed >= $timeout) {
            return true;
        }

        if (method_exists($err, 'getHandlerContext')) {
            $context = $err->getHandlerContext();

            // 28 is CURLE_OPERATION_TIMEDOUT.
            return is_array($context) && 28 === ($context['errno'] ?? null);
        }

        return false;
    }

    /**
     * @internal
     *
     * Whether a request body can be sent again. A resource or iterator — a raw upload, or a
     * `FileParam` reading from an open file — is consumed by the first attempt, so a retry would
     * send it empty and could succeed with the data lost. A PSR-7 stream is too, unless it can be
     * rewound to its start.
     */
    protected static function isReplayable(mixed $data): bool
    {
        if ($data instanceof StreamInterface) {
            return $data->isSeekable();
        }

        if (is_resource($data) || $data instanceof \Traversable) {
            return false;
        }

        if ($data instanceof FileParam) {
            return !is_resource($data->data);
        }

        // Generated services send a multipart body as an object, so its fields are walked too.
        if (is_array($data) || $data instanceof \stdClass) {
            foreach ((array) $data as $value) {
                if (!self::isReplayable($value)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * @internal
     *
     * Waits `$seconds` before a retry, fractions of a second included.
     */
    protected function sleep(float $seconds): void
    {
        if ($seconds <= 0) {
            return;
        }

        $whole = (int) floor($seconds);
        // Capped below one second: `time_nanosleep` rejects a nanosecond count that reaches it,
        // which rounding a fraction just under one up would produce.
        $nanoseconds = min(999_999_999, (int) round(($seconds - $whole) * 1e9));
        time_nanosleep($whole, $nanoseconds);
    }
}
