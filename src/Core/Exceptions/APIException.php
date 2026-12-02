<?php

namespace ScalarSdk\Core\Exceptions;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ScalarSdk\Core\Implementation\RawResponse;

class APIException extends ScalarSdkException
{
    public ?int $status = null;

    public mixed $body = null;

    public ?ResponseInterface $response = null;

    public function __construct(
        public RequestInterface $request,
        ?\Throwable $previous = null,
        string $message = '',
    ) {
        parent::__construct(message: $message, previous: $previous);
    }

    /**
     * The server's identifier for the failed request, read from the error response's headers, or
     * null when there was no response (a connection error or timeout) or it carried none.
     */
    public function getRequestID(): ?string
    {
        return null === $this->response
            ? null
            : RawResponse::requestIdOf($this->response);
    }
}
