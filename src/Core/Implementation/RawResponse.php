<?php

namespace ScalarSdk\Core\Implementation;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use ScalarSdk\Core\BaseClient;
use ScalarSdk\Core\Concerns\ResponseProxy;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type NormalizedRequest from \ScalarSdk\Core\BaseClient
 *
 * @internal
 *
 * @template R
 *
 * @implements BaseResponse<R>
 */
class RawResponse implements BaseResponse
{
    use ResponseProxy;

    /**
     * Response headers {@see getRequestID()} reads, in the order it tries them: the one the SDK's
     * config names for the request id, if any, then the conventional spellings.
     *
     * @var list<string>
     */
    private const REQUEST_ID_HEADERS = [
        'x-request-id',
        'request-id',
        'x-correlation-id',
    ];

    private mixed $decodedBody;

    /** @var R */
    private mixed $coercedResponse;

    private bool $decoded = false;

    /**
     * Whether `toFile()` read a body that cannot be rewound, so nothing is left for `parse()`.
     */
    private bool $spent = false;

    /**
     * Whether the body was at its first byte when `parse()` decoded it, so the decoded string can be
     * the whole body rather than what a caller's own reads left of it.
     */
    private bool $decodedFromStart = false;

    /**
     * Whether `parse()` read from the body at all: `Util::decodeContent` returns `null` for a 204
     * without touching it, so `toFile()` can still write that body afterwards.
     */
    private bool $parseReadBody = false;
    private bool $coerced = false;

    /**
     * @param NormalizedRequest $requestInfo
     * @param list<string|int>|string|int|null $unwrap
     */
    public function __construct(
        private BaseClient $client,
        private RequestOptions $options,
        private RequestInterface $request,
        private ResponseInterface $response,
        private array $requestInfo,
        private array|string|int|null $unwrap,
        private Converter|ConverterSource|string $convert,
        private ?string $page,
        private ?string $stream,
    ) {}

    public function getRequest(): RequestInterface
    {
        return $this->request;
    }

    public function getRequestID(): ?string
    {
        return self::requestIdOf($this->response);
    }

    /**
     * @internal
     *
     * The server's identifier for the request a response answers, from the first of
     * {@see REQUEST_ID_HEADERS} it carries with a non-empty value, or null when it carries none.
     * Shared with `APIException`, so a failed request reads its id the same way.
     */
    public static function requestIdOf(ResponseInterface $response): ?string
    {
        foreach (self::REQUEST_ID_HEADERS as $name) {
            $value = trim($response->getHeaderLine($name));
            if ('' !== $value) {
                return $value;
            }
        }

        return null;
    }

    public function parse(): mixed
    {
        if (!$this->coerced) {
            if (!is_null($this->stream)) {
                // @phpstan-ignore-next-line assign.propertyType
                $this->coercedResponse = new $this->stream(
                    convert: $this->convert,
                    request: $this->request,
                    response: $this->response,
                    parsedBody: $this->getDecoded(),
                );
            } elseif (!is_null($this->page)) {
                // @phpstan-ignore-next-line assign.propertyType
                $this->coercedResponse = new $this->page(
                    convert: $this->convert,
                    client: $this->client,
                    requestInfo: $this->requestInfo,
                    options: $this->options,
                    response: $this->response,
                    parsedBody: $this->getDecoded(),
                );
            } else {
                // @phpstan-ignore-next-line assign.propertyType
                $this->coercedResponse = Conversion::coerce(
                    $this->convert,
                    value: $this->getDecoded(),
                );
            }

            $this->coerced = true;
        }

        return $this->coercedResponse;
    }

    public function toFile(string $path): int
    {
        // A body already read is spent unless its stream can be rewound. Guzzle's default one can, as
        // it spools the response to a temporary file, until `parse()` reads a non-JSON body, which
        // closes it. A body whose stream cannot rewind is written from the string `parse()` read it
        // into, but only where that string is the body byte for byte: read from its first byte, and
        // not a JSON, JSON Lines or event-stream body, which was decoded on the way. Any other spent
        // body is refused rather than written short.
        $body = $this->response->getBody();
        if ($body->isSeekable()) {
            $body->rewind();
        } elseif (
            $this->coerced
            && $this->decodedFromStart
            && is_string($this->coercedResponse)
            && $this->readVerbatim()
        ) {
            return self::write($path, chunks: [$this->coercedResponse]);
        } elseif (
            $this->decoded && $this->parseReadBody
            || $body->eof()
            || 0 !== $body->tell()
        ) {
            throw new \RuntimeException(
                'The response body was already read and cannot be rewound',
            );
        }

        $read = 0;
        try {
            return self::write(
                $path,
                chunks: (static function () use ($body, &$read) {
                    while (!$body->eof()) {
                        $chunk = $body->read(8192);
                        $read += strlen($chunk);

                        yield $chunk;
                    }
                })(),
            );
        } finally {
            // Left where `parse()` and the caller found it: at the start, for a stream that can return
            // there. `parse()` reads from the current position, so it would otherwise read nothing;
            // for one that cannot, `parse()` is told so rather than decoding an empty body. Only bytes
            // actually read spend it: a write that failed before reading (an unwritable path) or an
            // empty body (a 204) leaves `parse()` the same body it would have read anyway.
            if ($body->isSeekable()) {
                $body->rewind();
            } elseif ($read > 0) {
                $this->spent = true;
            }
        }
    }

    /**
     * Swaps the body, forgetting what `parse()` decoded and what `toFile()` read from the old one: the
     * clone otherwise judges the new body by the old body's history, writing the old download from
     * the cached string or refusing a body nothing has read.
     */
    public function withBody(StreamInterface $body): static
    {
        $self = clone $this;
        $self->response = $this->response->withBody($body);
        $self->decoded = false;
        $self->coerced = false;
        $self->spent = false;
        $self->decodedFromStart = false;
        $self->parseReadBody = false;
        unset($self->decodedBody, $self->coercedResponse);

        return $self;
    }

    /**
     * Whether `Util::decodeContent` hands this response's body back unchanged rather than decoding it,
     * which it does for everything but JSON, JSON Lines and event streams.
     */
    private function readVerbatim(): bool
    {
        $contentType = $this->response->getHeaderLine('Content-Type');

        return (
            !preg_match(Util::JSON_CONTENT_TYPE, subject: $contentType)
            && !preg_match(Util::JSONL_CONTENT_TYPE, subject: $contentType)
            && !str_contains($contentType, needle: 'text/event-stream')
        );
    }

    /**
     * Writes `$chunks` to `$path` in order, replacing the file, and returns the bytes written.
     *
     * The bytes go to a temporary file beside `$path`, renamed over it only once every chunk is
     * written, so a copy that fails partway (a full disk, a body whose read throws) leaves whatever
     * file was at `$path` as it was, and the temporary file is removed. Beside it rather than in the
     * system temporary directory, so the rename stays on one filesystem and replaces in one step.
     *
     * @param iterable<string> $chunks
     */
    private static function write(string $path, iterable $chunks): int
    {
        $temp = $path . '.' . bin2hex(random_bytes(8)) . '.part';
        // `x` creates the file or fails, so the name can never land on a file someone else made.
        $handle = @fopen($temp, 'xb');
        if (false === $handle) {
            throw new \RuntimeException("Cannot open {$path} for writing");
        }

        $replaced = false;
        try {
            $written = 0;
            try {
                foreach ($chunks as $chunk) {
                    if ('' === $chunk) {
                        continue;
                    }
                    $count = fwrite($handle, $chunk);
                    if (false === $count || $count < strlen($chunk)) {
                        throw new \RuntimeException("Cannot write to {$path}");
                    }
                    $written += $count;
                }
            } finally {
                // Buffered bytes are flushed here, so a full disk can surface only now.
                $closed = fclose($handle);
            }
            if (!$closed || !@rename($temp, $path)) {
                throw new \RuntimeException("Cannot write to {$path}");
            }
            $replaced = true;

            return $written;
        } finally {
            if (!$replaced) {
                @unlink($temp);
            }
        }
    }

    private function getDecoded(): mixed
    {
        if (!$this->decoded) {
            if ($this->spent) {
                throw new \RuntimeException(
                    'The response body was already written to a file and cannot be rewound',
                );
            }
            // Decoding reads from wherever the body stands, so a caller's earlier `read()` leaves the
            // decoded string short; `toFile()` must then refuse it. A stream that cannot report its
            // position counts as read, so the refusal errs on the side of never writing a short file.
            try {
                $this->decodedFromStart = 0 === $this->response
                    ->getBody()
                    ->tell();
            } catch (\RuntimeException) {
                $this->decodedFromStart = false;
            }
            $this->parseReadBody = 204 !== $this->response->getStatusCode();
            $decoded = Util::decodeContent($this->response);
            if (!is_null($this->unwrap)) {
                $decoded = Util::dig($decoded, key: $this->unwrap);
            }
            $this->decodedBody = $decoded;
            $this->decoded = true;
        }

        return $this->decodedBody;
    }
}
