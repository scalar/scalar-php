<?php

declare(strict_types=1);

namespace ScalarSdk\Core;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ScalarSdk\RequestOptions;

/**
 * Wraps every HTTP attempt a request makes: the first one, each retry, and each redirect hop.
 *
 * `$next($request)` runs the rest of the chain — later middleware, then the HTTP client — and
 * returns the response whatever its status; a 4xx, a 5xx, or a 3xx that is not followed as a
 * redirect is turned into an exception only after the whole chain returns. A middleware may change
 * the request before passing it on (PSR-7 messages are immutable, so pass the new one), return a
 * response of its own without calling `$next`, or throw.
 *
 * Throwing {@see Exceptions\RetryableException} asks for the attempt to be retried under the
 * client's normal retry rules: the usual backoff, within `maxRetries`, and only when the body can
 * be sent again. A thrown `Psr\Http\Client\ClientExceptionInterface` is treated as a connection
 * error; any other exception reaches the caller unchanged.
 *
 * Client-level middleware runs outermost, then the request's own, each list in order. A callable
 * taking the same three arguments is accepted wherever a `Middleware` is.
 *
 * The request already carries the client's credentials, so redact them before logging it. A
 * middleware that reads a response body must rewind it, or return the response with a fresh body,
 * and should leave a streamed (`text/event-stream`) body unread.
 *
 * A redirect that leaves the API's origin arrives with its credentials already dropped, and carries
 * the {@see self::CROSS_ORIGIN_REDIRECT_HEADER} header from then on, for the rest of its redirect
 * chain. A middleware that adds a credential of its own (a refreshed token, a signature) must not add
 * it to such a request, or it hands the credential to the host the API redirected to. The SDK
 * removes the header itself before the request is sent.
 */
interface Middleware
{
    /**
     * Set to `1` on every hop of a redirect chain from the hop that left the API's origin on.
     */
    public const CROSS_ORIGIN_REDIRECT_HEADER = 'X-Scalar-Cross-Origin-Redirect';

    /**
     * @param callable(RequestInterface): ResponseInterface $next
     * @param RequestOptions $options the attempt's merged options; treat them as read-only
     */
    public function handle(
        RequestInterface $request,
        callable $next,
        RequestOptions $options,
    ): ResponseInterface;
}
