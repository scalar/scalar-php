<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Contracts;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @template R
 */
interface BaseResponse extends ResponseInterface
{
    public function getRequest(): RequestInterface;

    /**
     * The server's identifier for this request, read from its response headers, or null when the
     * response carries none. Quote it when reporting a problem with a request.
     */
    public function getRequestID(): ?string;

    /**
     * @return R
     */
    public function parse(): mixed;

    /**
     * Writes the response body to the file at `$path`, replacing it, and returns the number of
     * bytes written. The body is copied in chunks, so a large download is never held in memory
     * whole here, into a temporary file beside `$path` that replaces it only once complete, so a
     * failed copy leaves an existing file as it was. A body that can be rewound is left at its
     * start, so `parse()` still reads it; one that cannot is spent, and a later `parse()` throws
     * instead of decoding nothing.
     *
     * @throws \RuntimeException when the file cannot be opened or written, or the body was already
     *                           read from a stream that cannot be rewound
     */
    public function toFile(string $path): int;
}
