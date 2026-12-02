<?php

namespace ScalarSdk\Core\Exceptions;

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
}
