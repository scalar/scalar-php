<?php

namespace ScalarSdk\Core\Exceptions;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ScalarSdk\Core\Implementation\RawResponse;
use ScalarSdk\Core\Implementation\RequestLog;

class APIException extends ScalarSdkException
{
    public ?int $status = null;

    public mixed $body = null;

    public ?ResponseInterface $response = null;

    /**
     * Whether the message quotes {@see $body}, and so whether {@see __debugInfo()} shows it, or
     * anything read from it: off for an error from a host other than the API's, whose body can echo
     * what it was sent.
     */
    protected bool $bodyInMessage = true;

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

    /**
     * What `var_dump()` and `print_r()` show for a caught error: the root exception's dump (message
     * redacted, no trace, `previous` as its class and redacted message), and on top of it the request
     * and response the way the request log prints them (`RequestLog`). The request keeps the URL and
     * headers it was sent with, a base URL's `user:pass@` userinfo, a credential query value, the
     * `Authorization` header; here they are masked, the response's headers the same way, and every
     * string in the body is redacted as the dump's message is. `$request`, `$response`, `$body` and
     * the other properties themselves are unchanged, and the message `getMessage()` returns still
     * quotes the body as it was received.
     *
     * @return array<string,mixed>
     */
    public function __debugInfo(): array
    {
        $properties = parent::__debugInfo();
        unset($properties['bodyInMessage']);
        $properties['request'] = [
            'method' => $this->request->getMethod(),
            'url' => RequestLog::url($this->request->getUri()),
            'headers' => RequestLog::headers($this->request),
        ];
        if (null !== $this->response) {
            $properties['response'] = [
                'statusCode' => $this->response->getStatusCode(),
                'headers' => RequestLog::headers($this->response),
            ];
        }
        if ($this->bodyInMessage) {
            // The dump's message is `redact()`ed, so the body it quotes gets the same pass: an error
            // page can echo the request line, query credential and all.
            $properties['body'] = self::redactedBody($this->body);
            // `errorType` and `errorCode` are read from that body, so they get the same pass.
            foreach (['errorType', 'errorCode'] as $field) {
                if (
                    isset($properties[$field]) && is_string($properties[$field])
                ) {
                    $properties[$field] = RequestLog::redact(
                        $properties[$field],
                    );
                }
            }
        } else {
            // `errorType` and `errorCode` are read from the same body, so they go with it.
            unset(
                $properties['body'],
                $properties['errorType'],
                $properties['errorCode'],
            );
        }

        return $properties;
    }

    /**
     * A decoded error body with every string in it, keys included, passed through
     * {@see RequestLog::redact()}; any other value is kept as it is.
     */
    private static function redactedBody(mixed $body): mixed
    {
        if (is_string($body)) {
            return RequestLog::redact($body);
        }
        if (!is_array($body)) {
            return $body;
        }

        $redacted = [];
        foreach ($body as $key => $item) {
            $redacted[is_string($key) ? RequestLog::redact($key) : $key] =
                self::redactedBody($item);
        }

        return $redacted;
    }
}
