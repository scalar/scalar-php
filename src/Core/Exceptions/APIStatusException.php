<?php

namespace ScalarSdk\Core\Exceptions;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ScalarSdk\Core\Util;

class APIStatusException extends APIException
{
    /** @var string */
    protected const DESC = 'ScalarSdk API Status Error';

    public ?int $status;

    /**
     * The error's `type` from the decoded body, or null when it has none: a body that is not a
     * JSON object, or one without a string `type`. When the body nests an `error` object, only that
     * object is read, which is where an envelope like
     * `{"type": "failure", "error": {"type": "widget_missing"}}` puts the specific one. For an SSE
     * `error` event raised mid-stream, the body read is the event's payload.
     */
    public ?string $errorType = null;

    /**
     * The error's `code` from the decoded body, string or integer as the API sent it, or null when
     * it has none. Looked up the same way as {@see $errorType}.
     *
     * Not `$code`: `\Exception` already declares an untyped `$code`, the integer `getCode()`
     * returns, and a subclass may not redeclare it with a type.
     */
    public string|int|null $errorCode = null;

    /**
     * @param mixed $body          the decoded error payload when it is not the response's own body — an SSE
     *                             `error` event raised mid-stream, whose response is the 200 stream — or null
     *                             to decode the response body
     * @param bool  $bodyInMessage whether the message quotes the body; off for a host other than the API's,
     *                             whose error body can echo what it was sent (a signed upload's
     *                             string-to-sign, and with it the signature). The body stays on `$body`.
     */
    public function __construct(
        public RequestInterface $request,
        ResponseInterface $response,
        ?\Throwable $previous = null,
        string $message = '',
        mixed $body = null,
        bool $bodyInMessage = true,
    ) {
        $this->response = $response;
        $this->bodyInMessage = $bodyInMessage;
        $this->status = $response->getStatusCode();
        // A payload handed in is the error itself. Decoding the response instead would read the
        // rest of a stream's event text, which holds no `type` or `code` of its own.
        [$this->body, $this->bodyCut] = null === $body
            ? self::decodeBody($response)
            : [$body, false];
        $type = self::errorField($this->body, 'type');
        $this->errorType = is_string($type) ? $type : null;
        $this->errorCode = self::errorField($this->body, 'code');

        // Substituting invalid UTF-8 so a body in another encoding — a proxy's Latin-1 error page —
        // still leaves the status in the message instead of failing the whole encode.
        // The body is masked before it is encoded, every string and key: encoding doubles the backslashes
        // of a URL already JSON-escaped in it, past what the constructor's own pass can see, and a body
        // cut at its size limit is masked as cut text, since the cut can split a URL before its `@`.
        // `$body` itself keeps the value as it was read.
        $printed = self::redactedBody($this->body, cut: $this->bodyCut);
        $summary = json_encode(
            $bodyInMessage
                ? ['status' => $this->status, 'body' => $printed]
                : ['status' => $this->status],
            flags: JSON_UNESCAPED_SLASHES
            | JSON_UNESCAPED_UNICODE
            | JSON_PRETTY_PRINT
            | JSON_INVALID_UTF8_SUBSTITUTE,
        ) ?: '';

        // A caller's message leads, and the status and body summary follows it once.
        if ('' != $message) {
            $summary = $message . PHP_EOL . $summary;
        }

        parent::__construct(
            request: $request,
            message: $summary,
            previous: $previous,
        );
    }

    /**
     * The error body, decoded from JSON when it is JSON and kept as the raw text otherwise.
     *
     * An error response is not always JSON — a proxy's HTML 502 page, an empty 429 — and decoding it
     * strictly would throw from inside the exception being built, hiding the status that failed.
     *
     * At most {@see Util::MAX_ERROR_BODY_BYTES} are read: an error body only explains the failure, and
     * a server sending an endless one would otherwise hold the client until memory ran out. A body cut
     * short is no longer valid JSON, so it is kept as the text that was read, and reported as cut.
     *
     * @return array{mixed, bool} the body, and whether it was cut at the limit
     */
    private static function decodeBody(ResponseInterface $response): array
    {
        $stream = $response->getBody();
        // From the start, as a string cast would: a middleware that logged the body by reading it
        // leaves a seekable stream at its end, and the error would otherwise carry no body at all.
        if ($stream->isSeekable()) {
            $stream->rewind();
        }
        $text = Util::readAtMost($stream, Util::MAX_ERROR_BODY_BYTES);
        if ('' === $text) {
            return [null, false];
        }
        // A body that filled the limit may have more behind it; counting it as cut only masks more.
        $cut = strlen($text) >= Util::MAX_ERROR_BODY_BYTES;

        try {
            return [Util::decodeJson($text), false];
        } catch (\JsonException) {
            return [$text, $cut];
        }
    }

    /**
     * A string or integer field of an error body: from its nested `error` object when it has one,
     * else from the body itself; null for a body that is not an object or lacks the field.
     *
     * The nested object is the only source when present, never topped up from the body: an
     * envelope's own `type` is a generic one, so falling back to it field by field would report
     * `errorType: 'failure'` for `{"type": "failure", "error": {"message": "…"}}`, and could pair
     * a type from one object with a code from the other. A `true` or a nested object under the key
     * is not an error code, so anything other than a string or an integer is ignored rather than
     * coerced.
     */
    private static function errorField(
        mixed $body,
        string $key,
    ): string|int|null {
        if (!is_array($body)) {
            return null;
        }

        $nested = $body['error'] ?? null;
        // A JSON object decodes to a non-list array; a list or an empty `{}` is not an error object.
        $source = is_array($nested) && [] !== $nested && !array_is_list($nested)
            ? $nested
            : $body;
        $value = $source[$key] ?? null;

        return is_string($value) || is_int($value) ? $value : null;
    }

    public static function from(
        RequestInterface $request,
        ResponseInterface $response,
        string $message = '',
        mixed $body = null,
        bool $bodyInMessage = true,
    ): self {
        $status = $response->getStatusCode();

        $cls = match (true) {
            400 === $status => BadRequestException::class,
            401 === $status => AuthenticationException::class,
            403 === $status => PermissionDeniedException::class,
            404 === $status => NotFoundException::class,
            409 === $status => ConflictException::class,
            422 === $status => UnprocessableEntityException::class,
            429 === $status => RateLimitException::class,
            $status >= 500 => InternalServerException::class,
            default => APIStatusException::class,
        };

        return new $cls(
            request: $request,
            response: $response,
            message: $message,
            body: $body,
            bodyInMessage: $bodyInMessage,
        );
    }
}
