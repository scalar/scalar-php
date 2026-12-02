<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Implementation;

use Http\Discovery\Psr17FactoryDiscovery;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @internal
 *
 * Wraps a PSR-18 client and produces a response with a non-buffered body when
 * the underlying client requires an opt-in for streaming
 */
final class StreamingHttpClient implements ClientInterface
{
    /**
     * Symfony's PSR-18 client, named as a string so the SDK needs no Symfony package to load: it is
     * only ever compared against, or built when discovery already returned one.
     */
    private const SYMFONY_PSR18 = 'Symfony\Component\HttpClient\Psr18Client';

    /**
     * The Symfony clients the SDK found through discovery, rather than ones a caller built and passed:
     * only those carry no timeout of their own for the SDK's class default to override.
     *
     * @var \WeakMap<ClientInterface,true>|null
     */
    private static ?\WeakMap $discovered = null;

    public function __construct(
        public readonly ClientInterface $inner,
    ) {}

    /**
     * Sends the request with a streamed body, with whatever timeout the wrapped client was built with.
     */
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        return self::send($this->inner, request: $request, stream: true);
    }

    /**
     * Sends a request through any PSR-18 client, passing a per-request timeout where the client takes
     * one.
     *
     * PSR-18's `sendRequest` has no timeout parameter, so a timeout can only reach a client with an
     * API of its own for it. Guzzle is one; it gets the same options its `sendRequest` uses —
     * redirects and HTTP errors left to the caller — plus the timeout. A Symfony 6.2+ client is
     * another, given the timeout per request as a total deadline ({@see self::symfonyOptions()}). Any
     * other client sends through `sendRequest` and enforces whatever timeout it was configured with.
     *
     * The SDK follows redirects itself (`BaseClient::followRedirect`), dropping every credential when
     * a hop leaves the API's origin, so the client must hand back a 3xx rather than follow it: a
     * client following on its own strips `Authorization` at best and re-sends a header-placed key, the
     * caller's default headers and a 307/308 body to whatever host the API names. Guzzle is told so
     * per request, and so is Symfony's `Psr18Client` (6.2+, through `withOptions`), which discovery
     * prefers over Guzzle when both are installed and which follows redirects by default; an older
     * one is rebuilt without redirects when it is discovered ({@see self::withoutRedirects()}). Any
     * other PSR-18 client cannot be configured from here, so a caller passing one as `transporter`
     * must build it not to follow redirects. Most do not by default (`php-http/curl-client`, Buzz).
     *
     * A Guzzle client built with a `timeout` of its own keeps it unless `$explicit` says the SDK's
     * timeout was set by the caller, a client, or a method: the SDK's class default must not
     * shorten a deadline someone configured on the transport. A Symfony client cannot be asked what
     * it was configured with, so one the caller passed gets the SDK's timeout only when it is
     * explicit; the one discovery built has no configuration of its own and always gets it.
     *
     * A streamed request gets the same `timeout`. Guzzle's default stack sends it to its stream
     * handler, which ignores `connect_timeout` and applies `timeout` as the socket timeout: it bounds
     * the connection and each wait for the response headers. That timeout would also stay on the
     * open body, where it bounds each read, so a stream that goes quiet for longer fails with
     * "Unable to read from stream"; `read_timeout` puts the body back on PHP's
     * `default_socket_timeout`, which it waited on before. A stack that sends streams with curl
     * buffers the whole response before returning, so there `timeout` bounds the transfer, as it
     * does for any request.
     *
     * @internal
     */
    public static function send(
        ClientInterface $client,
        RequestInterface $request,
        ?float $timeout = null,
        bool $stream = false,
        bool $explicit = false,
    ): ResponseInterface {
        if (is_a($client, '\GuzzleHttp\ClientInterface')) {
            $options = [
                'allow_redirects' => false,
                'http_errors' => false,
                'stream' => $stream,
            ];
            if (
                null !== $timeout
                && ($explicit || null === self::ownTimeout($client))
            ) {
                $options['timeout'] = $timeout;
                // @phpstan-ignore-next-line method.notFound
                if (
                    $stream
                    && $timeout > 0
                    && null === $client->getConfig('read_timeout')
                ) {
                    $options['read_timeout'] = self::streamReadTimeout();
                }
            }

            // @phpstan-ignore-next-line method.notFound
            return $client->send($request, $options);
        }

        if (self::takesOptions($client)) {
            // A clone sharing the client's connections, so the caller's own client is left as it was.
            /** @var ClientInterface */
            // @phpstan-ignore-next-line method.notFound
            $client = $client->withOptions(self::symfonyOptions(
                self::symfonyTimeout(
                    $client,
                    timeout: $timeout,
                    explicit: $explicit,
                ),
                stream: $stream,
            ));
        }

        return $client->sendRequest($request);
    }

    /**
     * @internal
     *
     * The client discovery found, made not to follow redirects where only a rebuild can do it:
     * Symfony's `Psr18Client` before 6.2 has no `withOptions` for {@see self::send()} to set
     * `max_redirects` per request, so it is replaced by one built with `max_redirects` at 0, exactly
     * as discovery builds its own. Every other client is returned as it is.
     */
    public static function withoutRedirects(ClientInterface $client): ClientInterface
    {
        if (!is_a($client, self::SYMFONY_PSR18)) {
            return $client;
        }
        if (method_exists($client, 'withOptions')) {
            /** @var \WeakMap<ClientInterface,true> */
            $discovered = self::$discovered ?? new \WeakMap();
            self::$discovered = $discovered;
            self::$discovered[$client] = true;

            return $client;
        }

        $psr18 = self::SYMFONY_PSR18;
        /** @var callable(array<string,mixed>): object */
        $create = ['Symfony\Component\HttpClient\HttpClient', 'create'];
        /** @var ClientInterface */
        $rebuilt = new $psr18(
            $create(['max_redirects' => 0]),
            Psr17FactoryDiscovery::findResponseFactory(),
            Psr17FactoryDiscovery::findStreamFactory(),
        );

        return $rebuilt;
    }

    /**
     * Whether `$client` is a Symfony `Psr18Client` that takes per-request options (6.2+).
     */
    private static function takesOptions(ClientInterface $client): bool
    {
        return (
            is_a($client, self::SYMFONY_PSR18)
            && method_exists($client, 'withOptions')
        );
    }

    /**
     * The timeout a Symfony 6.2+ client is sent, or null to leave it on its own: the SDK's when the
     * caller, a client or a method chose it, or when discovery built the client and so configured none.
     */
    private static function symfonyTimeout(
        ClientInterface $client,
        ?float $timeout,
        bool $explicit,
    ): ?float {
        return $explicit
        || null !== self::$discovered && isset(self::$discovered[$client])
            ? $timeout
            : null;
    }

    /**
     * The per-request options a Symfony client is sent with: no redirects, and the SDK's timeout.
     *
     * Symfony's `timeout` is an idle timeout, reset by every byte, so a server sending one byte a
     * minute would hold a buffered request forever; `max_duration` bounds the whole transfer, body
     * included, which is the deadline the SDK's timeout means. A streamed request keeps Symfony's own
     * idle timeout and gets no `max_duration`, since a live stream may legitimately run for hours.
     * A zero or infinite timeout sets neither, as everywhere else in the runtime.
     *
     * @return array{max_redirects:int,timeout?:float,max_duration?:float}
     */
    private static function symfonyOptions(?float $timeout, bool $stream): array
    {
        $options = ['max_redirects' => 0];
        if (
            !$stream
            && null !== $timeout
            && $timeout > 0
            && is_finite($timeout)
        ) {
            $options['timeout'] = $timeout;
            $options['max_duration'] = $timeout;
        }

        return $options;
    }

    /**
     * The timeout, in seconds, the transport enforces for a request sent through {@see self::send()},
     * or null for none.
     *
     * The SDK's own timeout unless a Guzzle client kept its configured one, so that a failure at the
     * client's shorter deadline is still recognized as a timeout. For a Symfony 6.2+ client, the one
     * {@see self::symfonyOptions()} sends it, which a streamed request and a caller's client left on
     * its own configuration are not. Null for any other client: the SDK cannot pass it a timeout nor
     * read the one it enforces, so it cannot tell a timeout from a slow connection failure.
     *
     * @internal
     */
    public static function appliedTimeout(
        ClientInterface $client,
        ?float $timeout,
        bool $explicit = false,
        bool $stream = false,
    ): ?float {
        $sdk = null !== $timeout && $timeout > 0 ? $timeout : null;
        if (self::takesOptions($client)) {
            $sent = self::symfonyOptions(
                self::symfonyTimeout(
                    $client,
                    timeout: $sdk,
                    explicit: $explicit,
                ),
                stream: $stream,
            );

            return $sent['max_duration'] ?? null;
        }
        if (!is_a($client, '\GuzzleHttp\ClientInterface')) {
            return null;
        }

        if ($explicit) {
            return $sdk;
        }

        return self::ownTimeout($client) ?? $sdk;
    }

    /**
     * The `timeout` a Guzzle client was configured with, or null when it has none.
     */
    private static function ownTimeout(ClientInterface $client): ?float
    {
        // @phpstan-ignore-next-line method.notFound
        $own = $client->getConfig('timeout');

        return is_numeric($own) && $own > 0 ? (float) $own : null;
    }

    /**
     * Seconds each read of a streamed body may wait: PHP's `default_socket_timeout`, or, when that is
     * zero or negative (no timeout), the largest a socket timeout takes.
     */
    private static function streamReadTimeout(): int
    {
        $seconds = (int) ini_get('default_socket_timeout');

        return $seconds > 0 ? $seconds : 2_147_483_647;
    }
}
