<?php

declare(strict_types=1);

namespace ScalarSdk\Core;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UriInterface;
use ScalarSdk\Core\Exceptions\ScalarSdkException;

/**
 * @phpstan-type SSEvent = array{
 *   event?: string|null, data?: string|null, id?: string|null, retry?: int|null
 * }
 */
final class Util
{
    public const BUF_SIZE = 8192;

    /**
     * The most bytes of a response the SDK holds in memory at once: a buffered JSON body, a body
     * returned as a string, or one pending line or event of a stream. A larger one fails with an SDK
     * exception rather than letting a server that never stops sending exhaust the process. A body the
     * caller reads as a stream, or writes to a file with `toFile()`, is not counted.
     */
    public const MAX_BODY_BYTES = 67_108_864;

    /** The most bytes of an error response read for its exception; the rest is left unread. */
    public const MAX_ERROR_BODY_BYTES = 65_536;

    public const JSON_ENCODE_FLAGS =
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;

    public const JSON_CONTENT_TYPE = '/^application\/(?:vnd(?:\.[^.+]+)*+\+)?json(?!l)/';

    public const JSONL_CONTENT_TYPE = '/^application\/(:?x-(?:n|l)djson)|(:?(?:x-)?jsonl)/';

    /**
     * The `Content-Type` a generated operation sends a form-encoded body under, which selects the
     * form encoder in {@see withSetBody()}. Matched in any casing, as media types are, so a caller's
     * own `Content-Type` header spelled `Application/X-WWW-Form-Urlencoded` still form-encodes.
     */
    public const FORM_CONTENT_TYPE = '/^application\/x-www-form-urlencoded/i';

    public const STREAMING_CONTENT_TYPE = [
        '/^text\/event-stream/',
        self::JSONL_CONTENT_TYPE,
    ];

    public static function getenv(string $key): ?string
    {
        if (array_key_exists($key, array: $_ENV)) {
            if (!is_string($value = $_ENV[$key])) {
                throw new \InvalidArgumentException();
            }

            return $value;
        }

        if (is_string($value = getenv($key))) {
            return $value;
        }

        return null;
    }

    /**
     * @return array<string,mixed>
     */
    public static function get_object_vars(object $object): array
    {
        return get_object_vars($object);
    }

    public static function machtype(): string
    {
        $arch = php_uname('m');

        return match (true) {
            str_contains($arch, 'aarch64'),
            str_contains($arch, 'arm64'),
                => 'arm64',
            str_contains($arch, 'x86_64'),
            str_contains($arch, 'amd64'),
                => 'x64',
            str_contains($arch, 'i386'), str_contains($arch, 'i686') => 'x32',
            str_contains($arch, 'arm') => 'arm',
            default => 'unknown',
        };
    }

    public static function ostype(): string
    {
        return match ($os = strtolower(PHP_OS_FAMILY)) {
            'linux' => 'Linux',
            'darwin' => 'MacOS',
            'windows' => 'Windows',
            'solaris' => 'Solaris',
            // @phpstan-ignore-next-line match.alwaysFalse
            'bsd', 'freebsd', 'openbsd' => 'BSD',
            default => "Other:{$os}",
        };
    }

    /**
     * @template T
     *
     * @param array<string,T> $array
     * @param array<string,string> $map
     *
     * @return array<string,T>
     */
    public static function array_transform_keys(array $array, array $map): array
    {
        $acc = [];
        foreach ($array as $key => $value) {
            $acc[$map[$key] ?? $key] = $value;
        }

        return $acc;
    }

    public static function strVal(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (
            is_object($value) && is_a($value, class: \DateTimeInterface::class)
        ) {
            return date_format($value, format: \DateTimeInterface::RFC3339);
        }

        // @phpstan-ignore-next-line argument.type
        return strval($value);
    }

    /**
     * @internal
     *
     * A cookie parameter's value, percent-encoded as JavaScript's `encodeURIComponent` does, so the
     * value a caller passes is one cookie's value however it is spelled. Left raw, a `;` would add a
     * cookie of the caller's choosing (`dark; session=…`), which the client's merge by name would then
     * let replace its own credential cookie; a `,`, a space, a quote, a backslash or a control
     * character is outside what RFC 6265 lets a cookie value hold.
     */
    public static function cookieValue(mixed $value): string
    {
        // `rawurlencode` follows RFC 3986, which also escapes the five marks `encodeURIComponent`
        // leaves alone; every one of them is a legal cookie octet, so they are put back.
        return strtr(rawurlencode(self::strVal($value)), [
            '%21' => '!',
            '%2A' => '*',
            '%27' => "'",
            '%28' => '(',
            '%29' => ')',
        ]);
    }

    /**
     * @param callable $callback
     */
    public static function mapRecursive(mixed $callback, mixed $value): mixed
    {
        $mapped = match (true) {
            is_array($value) => array_map(static fn($v) => self::mapRecursive(
                $callback,
                value: $v,
            ), $value),
            default => $value,
        };

        return $callback($mapped);
    }

    /**
     * Drops every null member of an object-shaped array, at any depth. A top-level member named in
     * `$keep` is kept as an explicit null instead, in its place: a required member whose only value
     * is null, which the body would be invalid without.
     *
     * @param list<string> $keep
     */
    public static function removeNulls(mixed $value, array $keep = []): mixed
    {
        $filter = static fn($vs) => is_array($vs) && !array_is_list($vs)
            ? array_filter($vs, callback: static fn($v) => !is_null($v))
            : $vs;
        if ([] === $keep || !is_array($value)) {
            return self::mapRecursive($filter, value: $value);
        }

        // Only the top level honours `$keep`: every nested value is filtered as usual below.
        $kept = [];
        foreach ($value as $key => $item) {
            if (is_null($item)) {
                if (in_array($key, haystack: $keep, strict: true)) {
                    $kept[$key] = null;
                }

                continue;
            }
            $kept[$key] = self::mapRecursive($filter, value: $item);
        }

        return $kept;
    }

    /**
     * @param string|int|list<string|int>|callable $key
     */
    public static function dig(
        mixed $array,
        string|int|array|callable $key,
    ): mixed {
        if (is_callable($key)) {
            return $key($array);
        }

        if (is_array($array)) {
            if (
                (is_string($key) || is_int($key))
                && array_key_exists($key, array: $array)
            ) {
                return $array[$key];
            }

            if (is_array($key) && !empty($key)) {
                if (array_key_exists($fst = $key[0], array: $array)) {
                    return self::dig($array[$fst], key: array_slice($key, 1));
                }
            }
        }

        return null;
    }

    /**
     * Merges a request's `extraBodyParams` into its body, an extra replacing a field of the same name.
     *
     * Generated services send a JSON, form or multipart body as a `stdClass`, which stays one so an
     * object whose keys happen to run `0`, `1`, … is still encoded as an object; a caller's own
     * map-shaped array body is merged as an array. A request without a body keeps none: every
     * request carries the JSON `Content-Type`, so extras set on the client would otherwise put a
     * body on each GET.
     * A list (an empty array included, which cannot be told from one), scalar, resource or stream
     * body has no fields to merge into and is sent as given, and so are extras that are not a map.
     */
    public static function mergeBody(mixed $body, mixed $extraBody): mixed
    {
        $extra = $extraBody instanceof \stdClass
            ? get_object_vars($extraBody)
            : $extraBody;
        if (!is_array($extra) || [] === $extra || array_is_list($extra)) {
            return $body;
        }

        // `array_replace`, not a spread or `array_merge`: those renumber integer keys, which PHP
        // makes of numeric-string ones (`"42"`).
        if ($body instanceof \stdClass) {
            return (object) array_replace(get_object_vars($body), $extra);
        }

        if (is_array($body) && !array_is_list($body)) {
            return array_replace($body, $extra);
        }

        return $body;
    }

    /**
     * @param string|list<string> $path
     */
    public static function parsePath(string|array $path): string
    {
        if (is_string($path)) {
            return $path;
        }

        if (empty($path)) {
            return '';
        }

        [$template] = $path;
        $mapped = array_map(
            static fn($s) => rawurlencode(self::strVal($s)),
            array: array_slice($path, 1),
        );
        $parsed = sprintf($template, ...$mapped);

        // Encoding leaves `.` and `..` as they are, and servers and proxies resolve them as "this" and
        // "the parent" segment: `files/{id}/content` with `..` reaches `content`. An empty value drops
        // its segment, so `files//content` can be read as `files/content`. Either reaches an endpoint
        // the caller never named, so it is refused before anything is sent. What is checked is each
        // segment a parameter is part of, as sent: `{name}.json` with `.` is `..json`, an ordinary
        // segment, while `{a}.{b}` with both empty is `.`. The query or fragment a template carries
        // (`files/%1$s?beta=true`) holds no segments. The runtime knows a parameter by its position in
        // the path template, not by name.
        foreach (explode('/', substr(
            $template,
            0,
            strcspn($template, '?#'),
        )) as $segmentTemplate) {
            // Read left to right, so `%%1$s` is a literal `%` before `1$s`, not a placeholder.
            preg_match_all(
                '/%(?:%|([1-9][0-9]*)\$s)/',
                $segmentTemplate,
                $matches,
            );
            $positions = array_values(array_filter(
                $matches[1],
                static fn(string $n) => '' !== $n,
            ));
            if ([] === $positions) {
                continue;
            }

            $segment = sprintf($segmentTemplate, ...$mapped);
            if ('' === $segment || '.' === $segment || '..' === $segment) {
                $value = '' === $segment ? 'empty' : "\"{$segment}\"";

                throw new \InvalidArgumentException(
                    "Path parameter {$positions[0]} of \"{$template}\" makes its path segment {$value}, which would send the request to a different URL; a path segment cannot be empty, \".\" or \"..\".",
                );
            }
        }

        return $parsed;
    }

    /**
     * @param array<string,mixed> $query
     */
    public static function joinUri(
        UriInterface $base,
        string $path,
        array $query = [],
    ): UriInterface {
        $parsed = parse_url($path);
        if ($scheme = $parsed['scheme'] ?? null) {
            $base = $base->withScheme($scheme);
        }
        if ($host = $parsed['host'] ?? null) {
            $base = $base->withHost($host);
        }
        if ($port = $parsed['port'] ?? null) {
            $base = $base->withPort($port);
        }
        // Both halves are read before either is tested: `$user || $pass` would skip reading the
        // password whenever a user is present, and a followed `https://user:pass@host/…` link would
        // lose its password.
        $user = $parsed['user'] ?? '';
        $pass = $parsed['pass'] ?? null;
        if ('' !== $user || null !== $pass) {
            $base = $base->withUserInfo($user, $pass);
        }
        if ($path = $parsed['path'] ?? null) {
            $base = str_starts_with($path, '/')
                ? $base->withPath($path)
                : $base->withPath($base->getPath() . '/' . $path);
        }

        $normalizedQuery = self::stringifyScalars($query);

        // The base URL's and the path's own query strings are kept as written rather than parsed and
        // re-encoded: only the SDK's own `$query` takes the configured list format, and a `repeat`
        // list re-read through `parse_str` would keep only its last element.
        $qs = implode('&', array_filter(
            [
                $base->getQuery(),
                $parsed['query'] ?? '',
                self::buildQuery($normalizedQuery),
            ],
            static fn(string $part) => '' !== $part,
        ));

        return $base->withQuery($qs);
    }

    /**
     * Resolves a URI reference — a redirect's `Location` — against the URI it was received for, as
     * RFC 3986 section 5.2.2 resolves one.
     *
     * Unlike {@see joinUri()}, nothing is merged: a reference with an authority takes its userinfo,
     * host, port, path and query from itself alone, and one with a path never keeps the base query.
     * Only a reference with neither a path nor a query (`#frag`, or empty) keeps the base's.
     *
     * @throws \InvalidArgumentException when the reference names a scheme without an authority
     *                                   (`http:x`, `mailto:a@b`), or has a malformed authority
     */
    public static function resolveUri(
        UriInterface $base,
        string $reference,
    ): UriInterface {
        // RFC 3986 appendix B: the regular expression that splits any URI reference into its parts.
        // Unmatched parts are null, which is what tells an absent query from an empty one (`x?`).
        preg_match(
            '~^(?:([^:/?#]+):)?(?://([^/?#]*))?([^?#]*)(?:\?([^#]*))?(?:#(.*))?$~s',
            $reference,
            $parts,
            PREG_UNMATCHED_AS_NULL,
        );
        $scheme = $parts[1] ?? '';
        $authority = $parts[2] ?? null;
        $path = $parts[3] ?? '';
        $query = $parts[4] ?? null;
        $fragment = $parts[5] ?? '';

        if ('' !== $scheme && null === $authority) {
            // Anything without one is no HTTP target, and `withHost('')` would let some PSR-7
            // implementations fill in `localhost`.
            throw new \InvalidArgumentException(
                'URI reference has a scheme without an authority',
            );
        }

        if (null !== $authority) {
            [$user, $pass, $host, $port] = self::splitAuthority($authority);
            $target = $base
                ->withScheme(
                    '' === $scheme ? $base->getScheme() : strtolower($scheme),
                )
                ->withUserInfo($user, $pass)
                ->withHost($host)
                ->withPort($port)
                ->withPath(self::removeDotSegments($path))
                ->withQuery($query ?? '');
        } elseif ('' === $path) {
            $target = $base->withQuery($query ?? $base->getQuery());
        } else {
            if (!str_starts_with($path, '/')) {
                // Merged with the base path up to its last `/`; an empty base path under an authority
                // is the root (section 5.2.3).
                $basePath = $base->getPath();
                $slash = strrpos($basePath, '/');
                $path =
                    '' === $basePath && '' !== $base->getAuthority()
                        ? "/{$path}"
                        : (
                            false === $slash
                                ? $path
                                : substr($basePath, 0, $slash + 1) . $path
                        );
            }
            $target = $base->withPath(self::removeDotSegments(
                $path,
            ))->withQuery($query ?? '');
        }

        return $target->withFragment($fragment);
    }

    /**
     * Splits an RFC 3986 authority into its user, password, host and port. An IPv6 host keeps its
     * brackets, which is how PSR-7 spells one.
     *
     * @return array{string, string|null, string, int|null}
     *
     * @throws \InvalidArgumentException when the host is empty or the port is not a number
     */
    private static function splitAuthority(string $authority): array
    {
        $user = '';
        $pass = null;
        if (false !== ($at = strrpos($authority, '@'))) {
            [$user, $pass] = explode(':', substr($authority, 0, $at), 2)
            + [1 => null];
            $authority = substr($authority, $at + 1);
        }

        $port = '';
        if (str_starts_with($authority, '[')) {
            $close = strpos($authority, ']');
            if (false === $close) {
                throw new \InvalidArgumentException(
                    'URI reference has an unterminated IPv6 host',
                );
            }
            $host = substr($authority, 0, $close + 1);
            $rest = substr($authority, $close + 1);
            if ('' !== $rest) {
                if (!str_starts_with($rest, ':')) {
                    throw new \InvalidArgumentException(
                        'URI reference has a malformed authority',
                    );
                }
                $port = substr($rest, 1);
            }
        } elseif (false !== ($colon = strrpos($authority, ':'))) {
            $host = substr($authority, 0, $colon);
            $port = substr($authority, $colon + 1);
        } else {
            $host = $authority;
        }

        if (
            '' === $host
            || '' !== $port && !ctype_digit($port)
            || '' !== $port && (int) $port > 65535
        ) {
            throw new \InvalidArgumentException(
                'URI reference has an empty host or an invalid port',
            );
        }

        return [
            $user,
            $pass,
            strtolower($host),
            '' === $port ? null : (int) $port,
        ];
    }

    /**
     * Removes `.` and `..` segments from a path with the algorithm of RFC 3986 section 5.2.4, so a
     * `..` never climbs above the root and `a/b/..` keeps its trailing slash.
     */
    private static function removeDotSegments(string $path): string
    {
        $input = $path;
        $output = '';
        while ('' !== $input) {
            if (str_starts_with($input, '../')) {
                $input = substr($input, 3);
            } elseif (
                str_starts_with($input, './') || str_starts_with($input, '/./')
            ) {
                $input = substr($input, 2);
            } elseif ('/.' === $input) {
                $input = '/';
            } elseif (str_starts_with($input, '/../') || '/..' === $input) {
                $input = '/' . substr($input, 4);
                $slash = strrpos($output, '/');
                $output = false === $slash ? '' : substr($output, 0, $slash);
            } elseif ('.' === $input || '..' === $input) {
                $input = '';
            } else {
                // The first segment, with its leading `/` if it has one, moves to the output as is.
                $end = strpos($input, '/', 1);
                $segment = false === $end ? $input : substr($input, 0, $end);
                $output .= $segment;
                $input = substr($input, strlen($segment));
            }
        }

        return $output;
    }

    /**
     * Writes every boolean and number as the string a query string or form body carries it as, at any
     * depth: `true`/`false` rather than `http_build_query`'s `1`/`0`.
     *
     * @param array<array-key,mixed> $values
     *
     * @return array<string,mixed>
     */
    private static function stringifyScalars(array $values): array
    {
        /** @var array<string,mixed> */
        return self::mapRecursive(static fn($v) => is_bool($v) || is_numeric($v)
            ? self::strVal($v)
            : $v, value: $values);
    }

    /**
     * Encodes an `application/x-www-form-urlencoded` body exactly as {@see buildQuery()} encodes the
     * query string, so a list follows `querySettings.arrayFormat` and an object key
     * `querySettings.nestedFormat` in both places, and a scalar is written as it is in a query.
     *
     * Objects are read as arrays first, at any depth: a generated service passes the body as a
     * `stdClass`, and a field holding an empty object is one too. A list field the spec names `key[]`
     * keeps that name and the list format applies on top of it (`key[][]=…` under `brackets`,
     * `key[][0]=…` under `indices`), as it does for a query parameter.
     *
     * @param array<array-key,mixed>|object $body
     */
    public static function buildFormBody(
        array|object $body,
        string $arrayFormat = 'comma',
        string $nestedFormat = 'brackets',
    ): string {
        /** @var array<array-key,mixed> $fields */
        $fields = self::objectsToArrays($body);
        $fields = self::stringifyScalars($fields);

        return self::buildQuery(
            $fields,
            arrayFormat: $arrayFormat,
            nestedFormat: $nestedFormat,
        );
    }

    /**
     * Turns every object in a value into what {@see buildQuery()} can walk, recursing into arrays: a
     * date becomes its RFC 3339 string, as it would in a query, and a backed enum or a
     * `JsonSerializable` the value it is JSON-encoded as, so an `extraBodyParams` entry that skipped
     * the generated params' conversion still sends what a JSON body would. A `FileParam` becomes
     * its contents. Any other object is read as its fields.
     */
    private static function objectsToArrays(mixed $value): mixed
    {
        if ($value instanceof \DateTimeInterface) {
            return self::strVal($value);
        }

        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        // A form has no file parts, so a file field goes out as its contents, as a string field
        // would; read field by field, its filename and content type would be sent instead.
        if ($value instanceof FileParam) {
            return is_string($value->data)
                ? $value->data
                : (string) stream_get_contents($value->data);
        }

        if ($value instanceof \JsonSerializable) {
            return self::objectsToArrays($value->jsonSerialize());
        }

        if (is_object($value)) {
            $value = get_object_vars($value);
        }

        return (
            is_array($value)
                ? array_map(self::objectsToArrays(...), $value)
                : $value
        );
    }

    /**
     * Encodes a request's query parameters, writing every list in `$arrayFormat` and every object
     * key in `$nestedFormat`.
     *
     * The list format defaults to the SDK's `querySettings.arrayFormat`: `comma` (`k=a%2Cb`), `repeat`
     * (`k=a&k=b`), `brackets` (`k[]=a&k[]=b`) or `indices` (`k[0]=a&k[1]=b`). The object format
     * defaults to its `querySettings.nestedFormat`: `brackets` (`filter[kind]=…`) or `dots`
     * (`filter.kind=…`). A scalar leaf is encoded exactly as `http_build_query` encodes it, and
     * `indices` with bracketed objects is `http_build_query`'s own shape, so that pair delegates
     * outright.
     *
     * @param array<string,mixed> $query
     */
    public static function buildQuery(
        array $query,
        string $arrayFormat = 'comma',
        string $nestedFormat = 'brackets',
    ): string {
        if ('indices' === $arrayFormat && 'dots' !== $nestedFormat) {
            return http_build_query($query, encoding_type: PHP_QUERY_RFC3986);
        }

        $pairs = [];
        foreach ($query as $key => $value) {
            self::appendQueryPairs(
                $pairs,
                key: (string) $key,
                value: $value,
                arrayFormat: $arrayFormat,
                nestedFormat: $nestedFormat,
            );
        }

        return implode('&', $pairs);
    }

    /**
     * Appends the encoded `key=value` pairs one query parameter contributes to `$pairs`.
     *
     * An object recurses so a list nested in it (`filter[kinds]`) follows the list format too.
     * Anything that is not a list of scalars or dates, and every list under `indices`, is indexed by
     * {@see appendIndexedPairs}, which keeps `http_build_query`'s encoding and its dropping of nulls,
     * empty arrays and empty objects. A map whose keys are exactly `0..n-1` is indistinguishable from
     * a list in PHP, so it takes the list format as well.
     *
     * @param list<string> $pairs
     */
    private static function appendQueryPairs(
        array &$pairs,
        string $key,
        mixed $value,
        string $arrayFormat,
        string $nestedFormat,
    ): void {
        if (is_array($value) && !array_is_list($value)) {
            foreach ($value as $k => $v) {
                $child = self::nestedQueryKey(
                    $key,
                    subkey: (string) $k,
                    nestedFormat: $nestedFormat,
                );
                self::appendQueryPairs(
                    $pairs,
                    key: $child,
                    value: $v,
                    arrayFormat: $arrayFormat,
                    nestedFormat: $nestedFormat,
                );
            }

            return;
        }

        $items = is_array($value)
            ? array_values(array_filter($value, static fn($v) => !is_null($v)))
            : null;
        $nonScalar = static fn($v) => (
            !is_scalar($v) && !$v instanceof \DateTimeInterface
        );
        if (
            'indices' === $arrayFormat
            || is_null($items)
            || [] === $items
            || !empty(array_filter($items, callback: $nonScalar))
        ) {
            self::appendIndexedPairs(
                $pairs,
                key: $key,
                value: $value,
                nestedFormat: $nestedFormat,
            );

            return;
        }

        $strings = array_map(self::strVal(...), $items);
        if ('comma' === $arrayFormat) {
            $pairs[] =
                rawurlencode($key) . '=' . rawurlencode(implode(',', $strings));

            return;
        }

        // The format applies on top of the spec's name, so a parameter the spec spells `key[]` goes out
        // as `key[][]=…` under `brackets`, as the multipart writer names its parts.
        $name = 'brackets' === $arrayFormat ? "{$key}[]" : $key;
        foreach ($strings as $item) {
            $pairs[] = rawurlencode($name) . '=' . rawurlencode($item);
        }
    }

    /**
     * Appends one value the way `http_build_query` writes it — lists as `k[0]`, `k[1]`, nulls and
     * empty containers dropped — except that an object's keys are joined in `$nestedFormat`, so a
     * list of objects goes out as `filters[0].field=…` under `dots`.
     *
     * Leaves still go through `http_build_query` itself, so a scalar's bytes match what it writes,
     * and under `brackets` a whole subtree's do too.
     *
     * @param list<string> $pairs
     */
    private static function appendIndexedPairs(
        array &$pairs,
        string $key,
        mixed $value,
        string $nestedFormat,
    ): void {
        if (is_array($value)) {
            $isList = array_is_list($value);
            foreach ($value as $k => $v) {
                $child = $isList
                    ? "{$key}[{$k}]"
                    : self::nestedQueryKey(
                        $key,
                        subkey: (string) $k,
                        nestedFormat: $nestedFormat,
                    );
                self::appendIndexedPairs(
                    $pairs,
                    key: $child,
                    value: $v,
                    nestedFormat: $nestedFormat,
                );
            }

            return;
        }

        $pair = http_build_query([
            $key => $value,
        ], encoding_type: PHP_QUERY_RFC3986);
        if ('' !== $pair) {
            $pairs[] = $pair;
        }
    }

    /** The key an object's `$subkey` is sent under: `key[subkey]`, or `key.subkey` under `dots`. */
    private static function nestedQueryKey(
        string $key,
        string $subkey,
        string $nestedFormat,
    ): string {
        return 'dots' === $nestedFormat
            ? "{$key}.{$subkey}"
            : "{$key}[{$subkey}]";
    }

    public static function isStreamingRequest(RequestInterface $request): bool
    {
        $accept = $request->getHeaderLine('Accept');

        return !empty(array_filter(
            self::STREAMING_CONTENT_TYPE,
            static fn(string $pattern) => (bool) preg_match(
                $pattern,
                subject: $accept,
            ),
        ));
    }

    /**
     * Sets each header on the request, removing those whose value is `null`.
     *
     * A list goes out as one comma-joined header (`X-Tags: a,b`), the `simple` style OpenAPI gives
     * header parameters whatever their `explode`. Passed to PSR-7 as a list, it would become one
     * header line per element, which a server reading the header once sees as only its first value.
     * An empty list sends nothing.
     *
     * @param array<string,string|int|list<string|int>|null> $headers
     */
    public static function withSetHeaders(
        RequestInterface $req,
        array $headers,
    ): RequestInterface {
        foreach ($headers as $name => $value) {
            if (is_null($value)) {
                /** @var RequestInterface */
                $req = $req->withoutHeader($name);
            } elseif ([] !== $value) {
                $value = is_array($value)
                    ? implode(',', array_map(static fn($v) => self::strVal(
                        $v,
                    ), array: $value))
                    : self::strVal($value);

                /** @var RequestInterface */
                $req = $req->withHeader($name, $value);
            }
        }

        return $req;
    }

    /**
     * @return \Iterator<string>
     */
    public static function streamIterator(StreamInterface $stream): \Iterator
    {
        if (!$stream->isReadable()) {
            return;
        }

        // PHP's HTTP wrapper (`http://`, `https://`), which Guzzle streams through, holds a read of N
        // bytes from a chunked response until all N have arrived, so an event smaller than the buffer
        // waited for the ones after it. One byte is read, then only what is already buffered.
        $http = 'http' === $stream->getMetadata('wrapper_type');

        // Closes the stream once this generator finishes or is destroyed. Not a `finally`: PHP 8.3.30+,
        // 8.4.17+ and 8.5.2+ can crash destroying a suspended generator that has one while an
        // exception is in flight, which is what closing a stream mid-iteration does.
        $closer = new class($stream) {
            public function __construct(
                private StreamInterface $stream,
            ) {}

            public function __destruct()
            {
                // No longer readable: something else, such as `close()`, has closed it already.
                if ($this->stream->isReadable()) {
                    $this->stream->close();
                }
            }
        };

        while (!$stream->eof()) {
            $chunk = $stream->read($http ? 1 : self::BUF_SIZE);
            $buffered = $http ? $stream->getMetadata('unread_bytes') : 0;
            if (is_int($buffered) && $buffered > 0) {
                $chunk .= $stream->read($buffered);
            }

            yield $chunk;
        }
    }

    /**
     * @param bool|int|float|string|resource|StreamInterface|\Traversable<mixed,>|array<string,mixed>|null $body
     */
    public static function withSetBody(
        StreamFactoryInterface $factory,
        RequestInterface $req,
        mixed $body,
    ): RequestInterface {
        if ($body instanceof StreamInterface) {
            /** @var RequestInterface */
            return $req->withBody($body);
        }

        $contentType = $req->getHeaderLine('Content-Type');
        // A raw upload's `FileParam` is the body itself: its bytes go out as they are, streamed from
        // its resource rather than read into memory first. A multipart body encodes it as a part
        // below, and a JSON body never holds one whole.
        if (
            $body instanceof FileParam
            && !preg_match(self::JSON_CONTENT_TYPE, $contentType)
            && !preg_match('/^multipart\/form-data/', $contentType)
        ) {
            return self::withFileBody(
                $factory,
                req: $req,
                file: $body,
                contentType: $contentType,
            );
        }

        if (preg_match(self::JSON_CONTENT_TYPE, $contentType)) {
            if (is_array($body) || is_object($body)) {
                $encoded = json_encode($body, flags: self::JSON_ENCODE_FLAGS);
                $stream = $factory->createStream($encoded);

                /** @var RequestInterface */
                return $req->withBody($stream);
            }
        }

        // Only a structured body is form-encoded: a string is a form the caller (or a spec that types
        // the body as a string) already encoded, and goes out verbatim below.
        if (
            preg_match(self::FORM_CONTENT_TYPE, $contentType)
            && (is_array($body) || is_object($body))
        ) {
            $stream = $factory->createStream(self::buildFormBody($body));

            /** @var RequestInterface */
            return $req->withBody($stream);
        }

        if (preg_match('/^multipart\/form-data/', $contentType)) {
            [$boundary, $gen] = self::encodeMultipartStreaming($body);
            $encoded = implode('', iterator_to_array(
                $gen,
                preserve_keys: false,
            ));
            $stream = $factory->createStream($encoded);

            /** @var RequestInterface */
            return $req->withHeader(
                'Content-Type',
                "{$contentType}; boundary={$boundary}",
            )->withBody($stream);
        }

        if (is_resource($body)) {
            $stream = $factory->createStreamFromResource($body);

            /** @var RequestInterface */
            return $req->withBody($stream);
        }

        if (is_string($body)) {
            $stream = $factory->createStream($body);

            // @var RequestInterface
            return $req->withBody($stream);
        }

        return $req;
    }

    /**
     * @internal
     *
     * A guard that detaches `$stream` once the guard is released, so the resource it wraps outlives
     * it: a PSR-7 stream closes its resource on destruction, which for a caller's own handle (a
     * `FileParam` read as a raw body) would close a file the caller still holds. Holding the guard
     * in a local ties the detach to leaving that scope, by a return or a throw alike.
     */
    public static function detachOnRelease(StreamInterface $stream): object
    {
        return new class($stream) {
            public function __construct(
                private StreamInterface $stream,
            ) {}

            public function __destruct()
            {
                $this->stream->detach();
            }
        };
    }

    /**
     * @internal
     *
     * Sends a `FileParam` as the whole request body: its resource wrapped as the request's stream, so
     * a large file is read by the transport as it sends, or its string as is.
     *
     * The operation's declared `Content-Type` wins. Only where it accepts any type (none, the full
     * wildcard, or a range such as `image/*` the file's own type falls in) is the file's own type sent
     * instead, since a media range is no type a server can decode by and the file says what it holds.
     *
     * @throws \InvalidArgumentException when the file's own content type, sent as the header, holds a control character
     */
    private static function withFileBody(
        StreamFactoryInterface $factory,
        RequestInterface $req,
        FileParam $file,
        string $contentType,
    ): RequestInterface {
        $declared = strtolower(trim(explode(';', $contentType, 2)[0]));
        $own = strtolower(trim(explode(';', $file->contentType, 2)[0]));
        $inRange =
            str_ends_with($declared, '/*')
            && str_starts_with($own, substr($declared, 0, -1));
        if ('' === $declared || '*/*' === $declared || $inRange) {
            // Checked before the resource is wrapped: a stream dropped by this throw would close the
            // caller's handle on its way out.
            /** @var RequestInterface */
            $req = $req->withHeader(
                'Content-Type',
                self::partContentType($file->contentType),
            );
        }

        $data = $file->data;
        $stream = is_resource($data)
            ? $factory->createStreamFromResource($data)
            : $factory->createStream($data);

        /** @var RequestInterface */
        return $req->withBody($stream);
    }

    /**
     * Splits a stream into lines.
     *
     * Only the bytes a chunk added are searched for the next newline, and the consumed lines are cut
     * off once per chunk, so a long line arriving in many chunks, or many lines in one, costs linear
     * time rather than rescanning and recopying the buffer for each. A pending line past
     * {@see self::MAX_BODY_BYTES} fails the stream: without a newline a server could otherwise make
     * the client buffer without end.
     *
     * @param \Iterator<string> $stream
     *
     * @return \Iterator<string>
     *
     * @throws ScalarSdkException when one line is larger than the SDK accepts
     */
    public static function decodeLines(\Iterator $stream): \Iterator
    {
        $buf = '';
        foreach ($stream as $chunk) {
            $start = 0;
            $scan = strlen($buf);
            $buf .= $chunk;
            while (($pos = strpos($buf, "\n", $scan)) !== false) {
                yield substr($buf, $start, $pos - $start);
                $start = $scan = $pos + 1;
            }
            if ($start > 0) {
                $buf = substr($buf, $start);
            }
            if (strlen($buf) > self::MAX_BODY_BYTES) {
                throw new ScalarSdkException(
                    'A streamed line is larger than the SDK accepts (64 MiB).',
                );
            }
        }
        if ('' !== $buf) {
            yield $buf;
        }
    }

    /**
     * @param \Iterator<string> $lines
     *
     * @return \Generator<SSEvent>
     */
    public static function decodeSSE(\Iterator $lines): \Generator
    {
        $blank = [
            'event' => null,
            'data' => null,
            'id' => null,
            'retry' => null,
        ];
        $acc = [];

        foreach ($lines as $line) {
            $line = rtrim($line);
            if ('' === $line) {
                if (empty($acc)) {
                    continue;
                }

                yield [...$blank, ...$acc];
                $acc = [];
            }

            if (str_starts_with($line, ':')) {
                continue;
            }

            $matches = [];
            if (preg_match('/^([^:]+):\s?(.*)$/', $line, $matches)) {
                [, $field, $value] = $matches;

                switch ($field) {
                    case 'event':
                        $acc['event'] = $value;

                        break;

                    case 'data':
                        if (isset($acc['data'])) {
                            $acc['data'] .= "\n" . $value;
                        } else {
                            $acc['data'] = $value;
                        }
                        // Each line is capped already, but an event can join any number of them.
                        if (strlen($acc['data']) > self::MAX_BODY_BYTES) {
                            throw new ScalarSdkException(
                                'A streamed event is larger than the SDK accepts (64 MiB).',
                            );
                        }

                        break;

                    case 'id':
                        $acc['id'] = $value;

                        break;

                    case 'retry':
                        $acc['retry'] = (int) $value;

                        break;
                }
            }
        }

        if (!empty($acc)) {
            yield [...$blank, ...$acc];
        }
    }

    public static function decodeJson(string $json): mixed
    {
        return json_decode(
            $json,
            associative: true,
            flags: JSON_THROW_ON_ERROR,
        );
    }

    public static function decodeContent(ResponseInterface $rsp): mixed
    {
        if (204 == $rsp->getStatusCode()) {
            return null;
        }

        $content_type = $rsp->getHeaderLine('Content-Type');
        $body = $rsp->getBody();

        if (preg_match(self::JSON_CONTENT_TYPE, subject: $content_type)) {
            // One byte past the cap is read, so a body exactly at it still decodes.
            $json = self::readAtMost($body, self::MAX_BODY_BYTES + 1);
            if (strlen($json) > self::MAX_BODY_BYTES) {
                $body->close();

                throw new ScalarSdkException(
                    'The response body is larger than the SDK accepts (64 MiB).',
                );
            }

            return self::decodeJson($json);
        }

        if (preg_match(self::JSONL_CONTENT_TYPE, subject: $content_type)) {
            $it = self::streamIterator($body);
            $lines = self::decodeLines($it);

            return self::decodeJsonLines($lines);
        }

        if (str_contains($content_type, needle: 'text/event-stream')) {
            $it = self::streamIterator($body);
            $lines = self::decodeLines($it);

            return self::decodeSSE($lines);
        }

        return self::streamIterator($body);
    }

    /**
     * @internal
     *
     * Reads `$stream` from where it is to its end, or until `$limit` bytes have been read, whichever
     * comes first, leaving the rest unread.
     */
    public static function readAtMost(
        StreamInterface $stream,
        int $limit,
    ): string {
        $read = '';
        while (!$stream->eof() && strlen($read) < $limit) {
            $chunk = $stream->read(min(1_048_576, $limit - strlen($read)));
            // A stream that hands back nothing before its end is drained, as PSR-7 helpers treat it.
            if ('' === $chunk) {
                break;
            }
            $read .= $chunk;
        }

        return $read;
    }

    /**
     * @internal
     *
     * The chunks of a body iterator joined into one string, refusing a body over `$limit` bytes with
     * the same SDK exception a JSON body over the cap gets. A caller that wants a larger body whole
     * streams it to a file instead (`toFile()`), which holds no more than a chunk at a time.
     *
     * @param iterable<string> $chunks
     */
    public static function joinAtMost(iterable $chunks, int $limit): string
    {
        $joined = '';
        foreach ($chunks as $chunk) {
            $joined .= $chunk;
            if (strlen($joined) > $limit) {
                throw new ScalarSdkException(
                    'The response body is larger than the SDK accepts (64 MiB).',
                );
            }
        }

        return $joined;
    }

    /**
     * @internal
     *
     * A multipart field name or file name escaped the way HTML5 form encoding writes one: `"` as
     * `%22`, a backslash doubled, and every C0 control but ESC as `%XX`. A field name can come from a
     * caller's `extraBodyParams` and a file name always comes from the caller, and left raw a `"`
     * would end the quoted value early and a CR or LF would start a part header of its own.
     */
    public static function formParam(string $name): string
    {
        return (string) preg_replace_callback(
            '/["\\\\\x00-\x1A\x1C-\x1F]/',
            static fn(array $match): string => '\\' === $match[0]
                ? '\\\\'
                : sprintf('%%%02X', ord($match[0])),
            $name,
        );
    }

    /**
     * @internal
     *
     * A `FileParam`'s `Content-Type`, refused when it carries a control character: the value is the
     * caller's and is written into a multipart part's headers, or the raw request's, as is, so a CR or
     * LF would end the header and start one of the caller's choosing.
     *
     * @throws \InvalidArgumentException
     */
    private static function partContentType(string $contentType): string
    {
        if (1 === preg_match('/[\x00-\x1F\x7F]/', $contentType)) {
            throw new \InvalidArgumentException(
                'A file content type must not contain control characters.',
            );
        }

        return $contentType;
    }

    public static function prettyEncodeJson(mixed $obj): string
    {
        return (
            json_encode(
                $obj,
                flags: JSON_UNESCAPED_SLASHES
                | JSON_UNESCAPED_UNICODE
                | JSON_PRETTY_PRINT,
            ) ?: ''
        );
    }

    /**
     * @param list<callable> $closing
     *
     * @return \Generator<string>
     */
    private static function writeMultipartContent(
        mixed $val,
        array &$closing,
        ?string $contentType = null,
    ): \Generator {
        $contentLine = "Content-Type: %s\r\n\r\n";

        if ($val instanceof FileParam) {
            $ct = $val->contentType ?? $contentType;

            yield sprintf($contentLine, self::partContentType((string) $ct));
            $data = $val->data;
            if (is_string($data)) {
                yield $data;
            } else { // resource
                while (!feof($data)) {
                    if ($read = fread($data, length: self::BUF_SIZE)) {
                        yield $read;
                    }
                }
            }
        } elseif (is_string($val) || is_numeric($val) || is_bool($val)) {
            yield sprintf($contentLine, $contentType ?? 'text/plain');

            yield self::strVal($val);
        } else {
            yield sprintf($contentLine, $contentType ?? 'application/json');

            yield json_encode($val, flags: self::JSON_ENCODE_FLAGS);
        }

        yield "\r\n";
    }

    /**
     * @param list<callable> $closing
     *
     * @return \Generator<string>
     */
    private static function writeMultipartChunk(
        string $boundary,
        ?string $key,
        mixed $val,
        array &$closing,
    ): \Generator {
        yield "--{$boundary}\r\n";

        yield 'Content-Disposition: form-data';

        if (!is_null($key)) {
            $name = self::formParam($key);

            yield "; name=\"{$name}\"";
        }

        // File uploads require a filename in the Content-Disposition header,
        // e.g. `Content-Disposition: form-data; name="file"; filename="data.csv"`
        // Without this, many servers will reject the upload with a 400.
        if ($val instanceof FileParam) {
            $filename = self::formParam($val->filename);

            yield "; filename=\"{$filename}\"";
        }

        yield "\r\n";
        foreach (self::writeMultipartContent(
            $val,
            closing: $closing,
        ) as $chunk) {
            yield $chunk;
        }
    }

    /**
     * Expands list arrays into separate multipart parts, applying the configured array key format.
     *
     * @param list<callable> $closing
     *
     * @return \Generator<string>
     */
    private static function writeMultipartField(
        string $boundary,
        ?string $key,
        mixed $val,
        array &$closing,
    ): \Generator {
        if (is_array($val) && array_is_list($val)) {
            foreach ($val as $item) {
                yield from self::writeMultipartField(
                    boundary: $boundary,
                    key: $key,
                    val: $item,
                    closing: $closing,
                );
            }
        } else {
            yield from self::writeMultipartChunk(
                boundary: $boundary,
                key: $key,
                val: $val,
                closing: $closing,
            );
        }
    }

    /**
     * @param bool|int|float|string|resource|\Traversable<mixed,>|array<string,mixed>|null $body
     *
     * @return array{string, \Generator<string>}
     */
    private static function encodeMultipartStreaming(mixed $body): array
    {
        $boundary = rtrim(
            strtr(base64_encode(random_bytes(60)), '+/', '-_'),
            '=',
        );
        $gen = (function () use ($boundary, $body) {
            $closing = [];

            try {
                if (is_array($body) || is_object($body)) {
                    foreach ((array) $body as $key => $val) {
                        yield from static::writeMultipartField(
                            boundary: $boundary,
                            key: $key,
                            val: $val,
                            closing: $closing,
                        );
                    }
                } else {
                    yield from static::writeMultipartField(
                        boundary: $boundary,
                        key: null,
                        val: $body,
                        closing: $closing,
                    );
                }

                yield "--{$boundary}--\r\n";
            } finally {
                foreach ($closing as $c) {
                    $c();
                }
            }
        })();

        return [$boundary, $gen];
    }

    /**
     * Decodes each line of a JSON Lines body.
     *
     * A method rather than a closure: PHP 8.4+ keeps what a closure `use`s alive until its generator
     * is freed, so closing the stream would leave the body open.
     *
     * @param \Iterator<string> $lines
     *
     * @return \Generator<mixed>
     */
    private static function decodeJsonLines(\Iterator $lines): \Generator
    {
        // Moved out of the parameter, so the trace of a decoding error does not keep the body open.
        $rows = $lines;
        unset($lines);

        foreach ($rows as $row) {
            yield self::decodeJson($row);
        }
    }
}
