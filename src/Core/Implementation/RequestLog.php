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

    /** What a credential is replaced with before it reaches a log line: the printed-URL mask. */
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
     * Query parameter names that carry a credential in any API (`access_token`, `api_key`, the S3 and
     * GCS signing fields), masked beside this SDK's own: a server can echo a URL another service signed.
     *
     * @var list<string>
     */
    private const COMMON_QUERY = [
        'access_token',
        'api-key',
        'api_key',
        'apikey',
        'auth',
        'auth_token',
        'client_assertion',
        'client_secret',
        'id_token',
        'key',
        'password',
        'private_token',
        'refresh_token',
        'secret',
        'sig',
        'signature',
        'token',
        'x-amz-credential',
        'x-amz-security-token',
        'x-amz-signature',
        'x-api-key',
        'x-goog-credential',
        'x-goog-signature',
    ];

    /**
     * What ends a userinfo run: ASCII whitespace, `"`, `<`, `>`, a backtick, `?` and `#`. `/`, `:`,
     * `,`, `'`, `;`, `)` and `@` do not, since a password can hold any of them.
     */
    private const RUN_END = " \t\n\r\f\v\"<>`?#";

    /**
     * The pattern `redact()` masks credential query values with, built once: `headers()` calls
     * `redact()` per header, and the lists never change.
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
     * A request's URL as it is printed: its text with userinfo and credential query values masked by
     * {@see redact()}, the same rule as any other printed text. The URI itself is left as it is.
     */
    public static function url(UriInterface $uri): string
    {
        return self::redact((string) $uri);
    }

    /**
     * Free text with every URL's userinfo and every credential query parameter's value replaced,
     * wherever a URL appears in it: the printed-URL rule in the generator's security guide. A
     * transport's error message quotes the full request URL, a `Location` or `Link` header echoes
     * one, and an error body can carry any number, so each is passed through this before it is
     * printed. Userinfo goes first, then the query values, over its result.
     */
    public static function redact(string $text): string
    {
        $text = self::redactUserinfo($text);
        $pattern = self::$queryPattern ??= self::queryPattern();
        $masked = preg_replace($pattern, '${1}' . self::REDACTED, $text);

        // `preg_replace` returns null when PCRE gives up (a resource limit); the text is then printed as
        // the mask alone, failing closed rather than unmasked or empty.
        return $masked ?? self::REDACTED;
    }

    /**
     * {@see redact()} for text cut short, such as an error body read only to its size limit.
     *
     * A cut between a URL's `//` and its `@` leaves a userinfo run with no `@`, which `redact()` cannot
     * tell from an ordinary URL ending the text and so prints as it is: half a password. A cut inside a
     * password that holds `@` would print its tail after that `@`. Here a run that reaches the end of
     * the text is masked whole, whatever it holds. Only for cut text, since on whole text that
     * would mask the host of every URL a message ends with.
     */
    public static function redactCut(string $text): string
    {
        return self::redact(self::redactUserinfo($text, cut: true));
    }

    /**
     * Masks the userinfo of every URL in `$text`.
     *
     * A run starts at each `//` or `\/\/` (the JSON escape of `//`) and continues to a {@see RUN_END}
     * byte or the end; everything between the slashes and the run's last `@` becomes `***`, user name
     * and password together, an empty one too. The last `@`, not the first, because a password can
     * hold `@`, `/` or `://`; an `@` in a path masks the host with it, which over-masks rather than
     * leaking. `file:` followed by a third slash has an empty authority, so its `//` starts no run and
     * a stack frame keeps its path; the scan resumes at that third slash. Written as a scan, each
     * run's `@` searched for within the run only and each spelling's next start remembered until the
     * scan passes it, so it stays linear on a long text with no `@`. With `$cut`, a final run that
     * reaches the end of the text is masked whole, `@` or not (see {@see redactCut()}).
     */
    private static function redactUserinfo(
        string $text,
        bool $cut = false,
    ): string {
        $out = '';
        $index = 0;
        $length = strlen($text);
        $nextPlain = -1;
        $nextEscaped = -1;
        while (true) {
            if (false !== $nextPlain && $nextPlain < $index) {
                $nextPlain = strpos($text, '//', $index);
            }
            if (false !== $nextEscaped && $nextEscaped < $index) {
                $nextEscaped = strpos($text, '\\/\\/', $index);
            }
            if (false === $nextPlain && false === $nextEscaped) {
                return $out . substr($text, $index);
            }
            // Whichever spelling starts first; they cannot start at the same byte.
            [$at, $slashes] =
                false === $nextEscaped
                || false !== $nextPlain && $nextPlain < $nextEscaped
                    ? [$nextPlain, 2]
                    : [$nextEscaped, 4];
            $start = $at + $slashes;
            if (
                $at >= 5
                && 'file:' === strtolower(substr($text, $at - 5, 5))
                && (
                    '/' === substr($text, $start, 1)
                    || '\\/' === substr($text, $start, 2)
                )
            ) {
                $out .= substr($text, $index, $start - $index);
                $index = $start;

                continue;
            }
            $end = $start + strcspn($text, self::RUN_END, $start);
            $run = substr($text, $start, $end - $start);
            $last = strrpos($run, '@');
            if ($cut && $end >= $length) {
                return (
                    $out
                    . substr($text, $index, $start - $index)
                    . self::REDACTED
                );
            }
            $out .= false === $last
                ? substr($text, $index, $end - $index)
                : substr($text, $index, $start - $index)
                . self::REDACTED
                . substr($run, $last);
            $index = $end;
            if ($index >= $length) {
                return $out;
            }
        }
    }

    /**
     * The pattern behind `redact()`'s query masking, over this SDK's own credential names and the
     * common ones.
     */
    private static function queryPattern(): string
    {
        // An empty name would build a pattern that masks every `?=`.
        $names = array_map(
            self::namePattern(...),
            array_filter(
                [...self::REDACTED_QUERY, ...self::COMMON_QUERY],
                static fn(string $name): bool => '' !== $name,
            ),
        );

        // A name counts after a separator: `?`, `&`, `#` (a token in a fragment, `#access_token=…`) or
        // `\u0026`, `&` as a JSON string escapes it (Go's `encoding/json` does by default), the `\u`
        // as written and its hex digits in either case. This SDK also counts `;`, since an
        // `html_errors` warning Guzzle's stream handler quotes escapes `&` to `&amp;`, and every
        // separator percent-encoded any number of times over (`%3F`, `%253F`), since a server can echo
        // a whole URL encoded inside another parameter's value, as a redirect's `return_to` does. The
        // `=` after the name can be encoded the same way. The value runs to the next `&`, `#`, ASCII
        // whitespace, `"`, `<`, `>`, backtick, or the JSON escape of `&`, `<` or `>` (`\u0026`,
        // `\u003c`, `\u003e`, the `\u` as written): an encoded `%26` may end a nested value, but
        // stopping there would leak the rest of a value a sloppy encoder left half-encoded, and
        // masking too much is harmless. `'` and `)` do not end it: a query value can hold them raw. No
        // quantifier nests in another and the lookahead has a fixed length, so matching stays linear.
        // The value is written unrolled and possessive, a run of ordinary bytes and then each backslash
        // that starts no `\u0026`, `\u003c` or `\u003e` with the run after it, so PCRE keeps no
        // backtracking frame per byte: a lookahead inside a repeated group would, and a long credential
        // value would then hit the JIT stack or backtrack limit. The `(?:25)*+` run of each encoded
        // separator and name byte is possessive for the same reason, since what follows it is a fixed
        // two-character code other than `25` (a `%` name byte is the exception, see namePattern()). A
        // build without JIT can still hit `pcre.backtrack_limit` on a very long run, and `redact()` then
        // fails closed. Whitespace is spelled out as ASCII, since `\s` follows a single-byte locale's tables.
        $ordinary = '[^&#\t\n\x0B\f\r <>"`\\\\]';

        return (
            '/((?:[?&;#]|\\\\u(?i:0026)|%(?:25)*+(?i:3f|26|3b))(?:'
            . implode('|', $names)
            . ')(?:=|%(?:25)*+(?i:3d)))'
            . $ordinary
            . '*+(?:\\\\(?!u(?i:0026|003c|003e))'
            . $ordinary
            . '*+)*+/'
        );
    }

    /**
     * A pattern matching one credential query name in every spelling a URL can carry it in: each
     * byte as written or percent-encoded, at any depth and in either hex case (`k`, `%6B`, `%6b`,
     * `%256B`), an ASCII letter in either case (keys match ignoring ASCII case only, so no Unicode
     * folding makes an unrelated name a credential), and a space also as `+`.
     */
    private static function namePattern(string $name): string
    {
        $pattern = '';
        foreach (str_split($name) as $byte) {
            $spellings = [$byte];
            if (ctype_alpha($byte)) {
                $spellings[] = ctype_lower($byte)
                    ? strtoupper($byte)
                    : strtolower($byte);
            }
            $alternatives = [];
            foreach ($spellings as $spelling) {
                $alternatives[] = preg_quote($spelling, '/');
                // Possessive like the separators: a backtracking `(?:25)*` keeps a PCRE frame per `25`,
                // so a long encoding run would hit the stack limit. A `%` byte is the exception: it
                // encodes as `25` itself, and the name bytes after it may spell `25` too, so a possessive
                // run could swallow what they need. Only a name holding `%` gets that backtracking form,
                // and a hostile run against it then fails closed to the mask.
                $hex = bin2hex($spelling);
                $alternatives[] = '25' === $hex
                    ? '%(?:25)*25'
                    : '%(?:25)*+(?i:' . $hex . ')';
            }
            if (' ' === $byte) {
                $alternatives[] = '\\+';
            }
            $pattern .= '(?:' . implode('|', $alternatives) . ')';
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
