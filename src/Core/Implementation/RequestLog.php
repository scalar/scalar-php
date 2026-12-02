<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Implementation;

use Psr\Http\Message\MessageInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\UriInterface;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;

/**
 * @internal
 *
 * Writes the client's request log: one `info` line per HTTP attempt (method, URL, status or error,
 * duration, retry number and what happens next), plus `debug` lines with the redacted headers.
 *
 * Lines go to `RequestOptions::$logger`, any PSR-3 logger, at or above `RequestOptions::$logLevel`,
 * else the `SCALAR_LOG` environment variable, else `warn`. With no logger they go to PHP's
 * `error_log()` — stderr on the command line — so the environment variable alone turns logging on
 * without installing `psr/log`, and so does a logger that throws. The default level writes nothing,
 * since every line is `info` or `debug`.
 */
final class RequestLog
{
    /** Severity of each level, so `logLevel: info` writes `info` and everything above it. */
    private const LEVELS = [
        'off' => 0,
        'error' => 200,
        'warn' => 300,
        'info' => 400,
        'debug' => 500,
    ];

    /** Level used when neither the options nor the environment set one. */
    private const DEFAULT_LEVEL = 'warn';

    /** What a credential is replaced with before it reaches a log line. */
    private const REDACTED = '***';

    /**
     * Header names, lower-cased, whose value is replaced before it is logged: the conventional
     * credential headers, then the ones this SDK's own auth schemes send a credential in.
     *
     * @var list<string>
     */
    private const REDACTED_HEADERS = [
        'authorization',
        'proxy-authorization',
        'api-key',
        'x-api-key',
        'cookie',
        'set-cookie',
    ];

    /**
     * Query parameters this SDK's auth schemes send a credential in. The URL is logged at `info`, a
     * level below the headers, so a query credential would otherwise leak sooner than a header one.
     *
     * @var list<string>
     */
    private const REDACTED_QUERY = [];

    /**
     * The pattern `redact()` masks credential query values with, built once: `url()` and
     * `headers()` call `redact()` per query pair and per header, and the list never changes. Empty
     * when this SDK places no credential in the query.
     */
    private static ?string $queryPattern = null;

    /**
     * The level a request logs at: the options' own, else the environment's, else the default. An
     * unrecognized value is ignored, so a typo in the environment cannot switch logging off.
     */
    public static function level(RequestOptions $opts): string
    {
        foreach ([
            $opts->logLevel ?? null,
            Util::getenv('SCALAR_LOG'),
        ] as $candidate) {
            $level = is_string($candidate) ? strtolower(trim($candidate)) : '';
            // PSR-3's own spelling, which a caller wiring in a PSR-3 logger is likely to reach for.
            $level = 'warning' === $level ? 'warn' : $level;
            if (array_key_exists($level, self::LEVELS)) {
                return $level;
            }
        }

        return self::DEFAULT_LEVEL;
    }

    /** Whether a line at `$level` is written under these options. */
    public static function enabled(RequestOptions $opts, string $level): bool
    {
        // `off` ranks below every level a line is written at, so nothing passes it.
        return self::LEVELS[$level] <= self::LEVELS[self::level($opts)];
    }

    /**
     * Writes one line, if its level is enabled.
     *
     * @param array<string,mixed> $context
     */
    public static function write(
        RequestOptions $opts,
        string $level,
        string $message,
        array $context = [],
    ): void {
        if (!self::enabled($opts, $level)) {
            return;
        }

        $logger = $opts->logger ?? null;
        // PSR-3 names the level `warning`; `warn` is the spelling the option and the environment
        // variable share with the other SDK targets.
        $method = 'warn' === $level ? 'warning' : $level;
        if (null !== $logger) {
            try {
                $logger->{$method}($message, $context);

                return;
            } catch (\Throwable $e) {
                // Logging must never change a request's outcome: a logger that throws after a 2xx
                // would surface a sent request as failed (and a retrying caller would send it again),
                // and one that throws on a failed attempt would replace the real error and cut its
                // retries short. Its failure and the line it dropped go to `error_log()` instead.
                self::errorLog(
                    'warning',
                    'logger failed: ' . self::redact($e->getMessage()),
                );
            }
        }

        self::errorLog($method, $message, $context);
    }

    /**
     * Writes one line to PHP's `error_log()`, its context JSON-encoded after the message.
     *
     * @param array<string,mixed> $context
     */
    private static function errorLog(
        string $method,
        string $message,
        array $context = [],
    ): void {
        $encoded = [] === $context
            ? ''
            : ' '
            . (
                json_encode(
                    $context,
                    flags: JSON_UNESCAPED_SLASHES
                    | JSON_INVALID_UTF8_SUBSTITUTE,
                ) ?: ''
            );
        error_log("[ScalarSdk] {$method}: {$message}{$encoded}");
    }

    /**
     * A request's URL with its userinfo and credential query parameters replaced.
     *
     * Userinfo goes whole, user and password both: a token is as often the user part as the
     * password.
     */
    public static function url(UriInterface $uri): string
    {
        if ('' !== $uri->getUserInfo()) {
            $uri = $uri->withUserInfo(self::REDACTED);
        }

        $query = $uri->getQuery();
        if ('' === $query || [] === self::REDACTED_QUERY) {
            return (string) $uri;
        }

        $pairs = array_map(
            static function (string $pair): string {
                [$name] = explode('=', $pair, 2);

                // Any other value still goes through `redact()`: it can nest a whole encoded URL that
                // carries a credential, as a redirect's `Location` echoing the request in `return_to` does.
                return in_array(urldecode($name), self::REDACTED_QUERY, true)
                    ? $name . '=' . self::REDACTED
                    : self::redact($pair);
            },
            explode('&', $query),
        );

        return (string) $uri->withQuery(implode('&', $pairs));
    }

    /**
     * Free text with every URL's userinfo and every credential query parameter's value replaced,
     * wherever a URL appears in it. A transport's error message quotes the full request URL, so it
     * is passed through this before it reaches a log line.
     */
    public static function redact(string $text): string
    {
        // Userinfo goes whole, as in `url()`: Guzzle's "for <url>" suffix masks only a password and
        // keeps the user part, where a token often rides, and a `Location` header masks nothing.
        $text = (string) preg_replace(
            '~(//)[^/?#@\s]+@~',
            '${1}' . self::REDACTED . '@',
            $text,
        );

        $pattern = self::$queryPattern ??= self::queryPattern();

        return '' === $pattern
            ? $text
            : (string) preg_replace($pattern, '${1}' . self::REDACTED, $text);
    }

    /**
     * The pattern behind `redact()`'s query masking, or `''` when no credential name is placed in
     * the query.
     */
    private static function queryPattern(): string
    {
        // An empty name would build a pattern that masks every `?=`.
        $names = array_map(
            self::namePattern(...),
            array_filter(
                self::REDACTED_QUERY,
                static fn(string $name): bool => '' !== $name,
            ),
        );
        if ([] === $names) {
            return '';
        }

        // A name counts after a separator, `?`, `&` or `;`, either literal or percent-encoded any
        // number of times over (`%3F`, `%253F`), since a server can echo a whole URL encoded inside
        // another parameter's value, as a redirect's `return_to` does. `;` also counts because an
        // `html_errors` warning Guzzle's stream handler quotes escapes `&` to `&amp;`. The `=` after
        // it can be encoded the same way. The value then runs to the next literal `&`, `#` or
        // whitespace: an encoded `%26` may end a nested value, but stopping there would leak the
        // rest of a value a sloppy encoder left half-encoded, and masking too much is harmless.
        // `<`, `>` and `"` end it too, since no valid URL carries them unencoded, so a `Link`
        // header's `<url>` or a quoted URL keeps its closing delimiter. `'` does not: a query value
        // can hold it raw. `\u0026` is `&` as a JSON string escapes it, which Go's `encoding/json`
        // does by default, so a URL quoted in JSON text inside a header value or an error message
        // carries its separators that way.
        return (
            '/((?:[?&;]|\\\\u0026|%(?:25)*(?i:3f|26|3b))(?:'
            . implode('|', $names)
            . ')(?:=|%(?:25)*(?i:3d)))[^&#\s<>"]*/'
        );
    }

    /**
     * A pattern matching one credential query name in every spelling a URL can carry it in: each
     * byte as written or percent-encoded, at any depth and in either hex case (`k`, `%6B`, `%6b`,
     * `%256B`), and a space also as `+`. `url()` decodes the name before it compares, so this keeps
     * free text from missing a spelling `url()` catches. Only the hex ignores case, not the name.
     */
    private static function namePattern(string $name): string
    {
        $pattern = '';
        foreach (str_split($name) as $byte) {
            $pattern .=
                '(?:'
                . preg_quote($byte, '/')
                . '|%(?:25)*(?i:'
                . bin2hex($byte)
                . ')'
                . (' ' === $byte ? '|\+' : '')
                . ')';
        }

        return $pattern;
    }

    /**
     * A message's headers, one value string per name, with credential values replaced.
     *
     * A credential header's value goes whole. Every other value still passes through
     * {@see redact()}, since a `Location` or `Link` header can echo a URL that carries userinfo or
     * a credential query parameter.
     *
     * @return array<string,string>
     */
    public static function headers(MessageInterface $message): array
    {
        $headers = [];
        foreach ($message->getHeaders() as $name => $values) {
            $headers[$name] = in_array(
                strtolower($name),
                self::REDACTED_HEADERS,
                true,
            )
                ? self::REDACTED
                : self::redact(implode(', ', $values));
        }

        return $headers;
    }

    /**
     * Writes a `debug` line carrying a message's redacted headers, collecting them only when
     * `debug` is on, so the default level does not walk every header of every attempt.
     */
    public static function writeHeaders(
        RequestOptions $opts,
        string $message,
        MessageInterface $headers,
    ): void {
        if (self::enabled($opts, 'debug')) {
            self::write($opts, 'debug', $message, [
                'headers' => self::headers($headers),
            ]);
        }
    }

    /** The `[id, retry n]` prefix that ties every line of one call together. */
    public static function prefix(string $id, int $retryCount): string
    {
        return 0 === $retryCount ? "[{$id}]" : "[{$id}, retry {$retryCount}]";
    }

    /** A short random id for one call, shared by all of its attempts' lines. */
    public static function id(): string
    {
        return 'log_' . bin2hex(random_bytes(3));
    }

    /** `METHOD url`, the part of a line that names the request. */
    public static function describe(RequestInterface $req): string
    {
        return $req->getMethod() . ' ' . self::url($req->getUri());
    }
}
