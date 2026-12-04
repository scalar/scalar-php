<?php

namespace ScalarSdk\Core\Exceptions;

use ScalarSdk\Core\Implementation\RequestLog;

class ScalarSdkException extends \Exception
{
    /** @var string */
    protected const DESC = 'ScalarSdk Error';

    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($this::DESC . PHP_EOL . $message, $code, $previous);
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
     * Xdebug's `var_dump()` reads it too. Nothing else is covered: `getMessage()`, `__toString()` and
     * an uncaught exception's output still print the unredacted message and the `previous` chain;
     * `var_export()`, `serialize()` and `json_encode()` never read `__debugInfo()`; and Symfony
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
        $properties['message'] = RequestLog::redact($this->getMessage());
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

    /** An exception as its class and redacted message, the way the dump shows one it holds. */
    protected static function describe(\Throwable $e): string
    {
        return $e::class . ': ' . RequestLog::redact($e->getMessage());
    }
}
