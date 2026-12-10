<?php

namespace ScalarSdk\Core\Exceptions;

use ScalarSdk\Core\Implementation\RequestLog;

class ScalarSdkException extends \Exception
{
    /** @var string */
    protected const DESC = 'ScalarSdk Error';

    /** The display {@see withDisplayedUrl()} put in the message, or null when it holds none. */
    private ?string $displayedUrl = null;

    /** The message as the constructor masked it, still holding {@see DISPLAYED_URL}. */
    private string $slottedMessage = '';

    /**
     * The message is printed (`getMessage()`, `__toString()`, an uncaught exception's output, a log
     * line), and an API error's quotes the server's body, which can carry a URL with its userinfo or a
     * credential query value: both are masked here by the request log's rule (`RequestLog::redact()`).
     * The properties the caller reads (an API error's `$body`, `$request` and `$response`) keep their
     * real values.
     */
    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct(
            $this::DESC . PHP_EOL . RequestLog::redact($message),
            $code,
            $previous,
        );
    }

    /**
     * What `var_dump()` and `print_r()` show for every SDK exception. By default both print the
     * trace, and with `zend.exception_ignore_args` off (the CLI default without a php.ini) each frame
     * keeps its arguments: a request with its `user:pass@` URL and `Authorization` header, a client
     * holding its credentials. Here the trace is left out, the message is redacted as the request log
     * redacts a line (`RequestLog::redact()`), and a previous exception, or any other exception a
     * property holds that is not one of this SDK's, is shown as its class and redacted message, since a
     * transport's message quotes the full request URL. This SDK's own exceptions held there dump
     * through this method in turn. The properties themselves are unchanged.
     *
     * Xdebug's `var_dump()` reads it too. `var_export()`, `serialize()` and `json_encode()` never read
     * `__debugInfo()`; and Symfony
     * VarDumper (`dump()`, `dd()`) merges it over the object's raw properties, its exception caster
     * reading the trace itself, so it still shows the trace with its arguments and the raw request.
     *
     * @return array<string,mixed>
     */
    public function __debugInfo(): array
    {
        // From this scope `get_object_vars()` returns the `message`, `code`, `file` and `line`
        // `\Exception` declares protected and every public or protected property a subclass adds,
        // but never `\Exception`'s private `trace`, `previous` and `string`: that is what keeps the
        // trace out. `(array) $this` would return them, so this must stay `get_object_vars()`.
        $properties = get_object_vars($this);
        unset($properties['displayedUrl'], $properties['slottedMessage']);
        // A signed-URL display goes back in after the pass, as `getMessage()` shows it: redacting it
        // with the rest would mask the host of an object path holding `@`.
        $properties['message'] = null === $this->displayedUrl
            ? RequestLog::redact($this->getMessage())
            : str_replace(
                self::DISPLAYED_URL,
                $this->displayedUrl,
                RequestLog::redact($this->slottedMessage),
            );
        foreach ($properties as $name => $value) {
            if ($value instanceof \Throwable && !$value instanceof self) {
                $properties[$name] = self::describe($value);
            }
        }
        $previous = $this->getPrevious();
        if (null !== $previous) {
            $properties['previous'] = self::describe($previous);
        }

        return $properties;
    }

    /**
     * @internal
     *
     * Where a message holds a URL kept as built, which {@see withDisplayedUrl()} fills in once the
     * constructor has masked the rest. Its NUL bytes cannot occur in a URL or start a userinfo run.
     */
    public const DISPLAYED_URL = "\0url\0";

    /**
     * @internal
     *
     * Puts `$display` where the message holds {@see DISPLAYED_URL}, after the constructor masked the
     * rest. For a signed-URL fetch's error, whose display is the URL's origin and path only,
     * credential-free by construction, and the one printed URL the printed-URL rule leaves as it is:
     * masked with the rest, a signed object path holding `@` (`https://bucket.example.com/@scope/pkg.tgz`)
     * would lose its host. The dump's message keeps it too; an API error dump's `request.url` is the
     * request's URI, printed through `RequestLog::url()` like every other.
     *
     * @return $this
     */
    public function withDisplayedUrl(string $display): static
    {
        $this->slottedMessage = $this->message;
        $this->displayedUrl = $display;
        $this->message = str_replace(
            self::DISPLAYED_URL,
            $display,
            $this->message,
        );

        return $this;
    }

    /**
     * The exception as text: what `(string) $e`, `error_log($e)` and an uncaught exception's output
     * print. Laid out as PHP lays it out, every previous exception first and then `Next` this one, but
     * with no trace frame's arguments, as PHP prints them with `zend.exception_ignore_args` on: an
     * argument (a URL, a key) is printed cut and escaped in ways no pass can reliably mask. Each
     * message goes through the request log's rule (`RequestLog::redact()`), a previous exception's
     * included, since a transport's quotes the request URL, credential query value and all; this SDK's
     * signed-URL display keeps the form {@see withDisplayedUrl()} gave it, as the dump does. The frames,
     * file paths and function names, get the same pass. `getPrevious()`, `getTrace()` and every
     * property keep their values.
     *
     * Two paths stay outside it: `getTraceAsString()`, which PHP declares final, still prints the
     * arguments when `zend.exception_ignore_args` is off; and code that renders the chain itself, such
     * as Monolog's `LineFormatter` and `NormalizerFormatter` for a PSR-3 `['exception' => $e]` context
     * (each `getMessage()`, then `[previous exception]` for each cause), or another library's exception
     * wrapping one of this SDK's, prints the transport exception behind it as it was thrown.
     */
    public function __toString(): string
    {
        // Stopping at an exception already seen, as PHP's own rendering does: calling an exception's
        // constructor again can make its previous chain a cycle.
        $chain = [];
        for (
            $e = $this;
            null !== $e && !isset($chain[spl_object_id($e)]);
            $e = $e->getPrevious()
        ) {
            $chain[spl_object_id($e)] = $e;
        }
        $parts = [];
        foreach (array_reverse($chain) as $e) {
            // Private members of another instance of this class are readable here, so a previous SDK
            // exception keeps its own display too.
            $message =
                $e instanceof self && null !== $e->displayedUrl
                    ? str_replace(
                        self::DISPLAYED_URL,
                        $e->displayedUrl,
                        RequestLog::redact($e->slottedMessage),
                    )
                    : RequestLog::redact($e->getMessage());
            $parts[] =
                $e::class
                . ('' === $message ? '' : ': ' . $message)
                . ' in '
                . $e->getFile()
                . ':'
                . $e->getLine()
                . "\nStack trace:\n"
                . RequestLog::redact(self::traceWithoutArguments($e));
        }

        return implode("\n\nNext ", $parts);
    }

    /** An exception's trace as `getTraceAsString()` prints it, each frame's arguments left out. */
    private static function traceWithoutArguments(\Throwable $e): string
    {
        $lines = [];
        foreach ($e->getTrace() as $index => $frame) {
            $where = isset($frame['file'])
                ? $frame['file'] . '(' . ($frame['line'] ?? 0) . ')'
                : '[internal function]';
            $lines[] =
                "#{$index} {$where}: "
                . ($frame['class'] ?? '')
                . ($frame['type'] ?? '')
                . $frame['function']
                . '()';
        }
        $lines[] = '#' . count($lines) . ' {main}';

        return implode("\n", $lines);
    }

    /** An exception as its class and redacted message, the way the dump shows one it holds. */
    protected static function describe(\Throwable $e): string
    {
        return $e::class . ': ' . RequestLog::redact($e->getMessage());
    }
}
