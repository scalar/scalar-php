# Scalar

This library provides convenient access to the Scalar REST API from PHP.

The full API of this library can be found in [api.md](./api.md).

<br />

## Contents

- [Installation](#installation)
- [Usage](#usage)
- [API Reference](./api.md)
- [Authentication](#authentication)
- [Errors](#errors)
- [Client Options](#client-options)
- [Request Options](#request-options)
- [Retries and Timeouts](#retries-and-timeouts)
- [Undocumented requests](#undocumented-requests)
- [Helpers](#helpers)
- [Logging](#logging)
- [Requirements](#requirements)

<br />

## Installation

```sh
composer require scalar/api-php
```

<br />

## Usage

```php
<?php

use ScalarSdk\Client;

$client = new Client(bearerAuth: getenv('BEARER_AUTH') ?: null);

$response = $client->registry->listAllAPIDocuments();

var_dump($response);
```

The examples in the following sections assume a `client` configured as shown above.

See the [API reference](./api.md) for every available operation.

<br />

## Authentication

Pass credentials to the generated client constructor. Environment variables are read automatically when supported by the target runtime.

| Option | Type | Default | Description |
| --- | --- | --- | --- |
| `bearerAuth` | `string\|null` | - | Credential sent with the requests whose operation's security accepts it. Defaults to BEARER_AUTH. |
| `oAuth2` | `string\|null` | - | Credential sent with the requests whose operation's security accepts it. Defaults to SCALAR_OAUTH_TOKEN. |

Declared schemes:

- `BearerAuth` bearer token
- `OAuth2` OAuth2/OpenID Connect

<br />

## Errors

Non-success responses throw generated API errors. Error objects expose status, headers, response body, and request metadata where the target runtime supports it.

Documented error statuses: `400`, `401`, `403`, `404`, `422`, `500`.

### Error details

A non-success response throws an `APIStatusException`, or the subclass for its status (`NotFoundException` for a 404, `RateLimitException` for a 429, `InternalServerException` for a 5xx). It carries the HTTP `status`, the decoded `body` (the raw text when the body is not JSON), and the error's `errorType` and `errorCode`, read from the body's `error` object when it has one, else from its top level, or null when the body has none. `getRequestID()` returns the server's request id from the response headers, which is worth quoting when you report a problem. A connection error or timeout has no response, so its `getRequestID()` is null. A successful call's raw twin returns a `BaseResponse` with the same `getRequestID()`:

```php
<?php

use ScalarSdk\Core\Exceptions\APIStatusException;

try {
    // ... call a method on $client
} catch (APIStatusException $e) {
    echo $e->status, PHP_EOL;
    echo $e->errorType ?? '(no type)', PHP_EOL;
    echo $e->getRequestID() ?? '(no request id)', PHP_EOL;
}
```

<br />

## Client Options

Configure the generated client by setting any of these options when you create it.

```php
<?php

use ScalarSdk\Client;

$client = new Client(requestOptions: ['timeout' => 30.0, 'maxRetries' => 2]);
```

| Option | Type | Default | Description |
| --- | --- | --- | --- |
| `bearerAuth` | `string\|null` | `getenv("BEARER_AUTH")` | Credential sent with the requests whose operation's security accepts it. |
| `oAuth2` | `string\|null` | `getenv("SCALAR_OAUTH_TOKEN")` | Credential sent with the requests whose operation's security accepts it. |
| `baseUrl` | `string\|null` | - | Override the default API base URL. |
| `requestOptions` | `RequestOptions\|array\|null` | - | Defaults merged into every request: timeout, retries, extra headers, and the transport. A call's own options override the client's one by one; its `extraHeaders` replace the client's rather than adding to them, while its `middleware` runs inside the client's rather than replacing it. |

### Middleware

Middleware runs around every HTTP attempt, retries and redirects included. Implement `Core\Middleware`, or pass a callable taking the same three arguments: the PSR-7 request, `$next`, and the attempt's `RequestOptions`. `$next($request)` sends the request through the rest of the chain and returns the response whatever its status. Set `middleware` on the client, on a call, or both; the client's run first, outermost. Throw `RetryableException` to retry the attempt under the normal retry rules: the usual backoff, within `maxRetries`, and only when the body can be sent again. The request already carries the client's credentials, so redact them before logging it.

```php
<?php

use Psr\Http\Message\RequestInterface;
use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\RetryableException;

$client = new Client(requestOptions: [
    'middleware' => [
        static function (RequestInterface $request, callable $next) {
            $response = $next($request->withHeader('X-Trace', 'abc'));
            // A success the API marks as not ready yet, which the SDK would not retry by itself.
            if ('pending' === $response->getHeaderLine('X-Job-State')) {
                throw new RetryableException('job still pending');
            }

            return $response;
        },
    ],
]);
```

<br />

## Request Options

| Option | Type | Default | Description |
| --- | --- | --- | --- |
| `timeout` | `float` | - | Seconds to wait for a response before timing out. |
| `maxRetries` | `int` | - | Maximum number of retries for temporary failures. |
| `extraHeaders` | `array` | - | Additional headers for one request. |
| `extraQueryParams` | `array` | - | Additional query parameters for one request. |
| `extraBodyParams` | `array` | - | Additional body fields for one request. |
| `middleware` | `list<Middleware\|callable>` | - | Middleware run around every attempt; a call's list runs inside the client's. |
| `logger` | `LoggerInterface` | - | PSR-3 logger the request log is written to. |
| `logLevel` | `string` | - | Least severe level logged: `off`, `error`, `warn` (or `warning`), `info` or `debug`. |

<br />

## Retries and Timeouts

Generated clients support request timeouts and retry temporary failures such as network errors, 408, 409, 429, and 5xx responses. Retry delays honor `Retry-After` headers when present. Tune the retry and timeout client options shown above, or override them per request.

### Default retries

A temporary failure is retried 2 times by default, waiting up to `initialRetryDelay` (0.5 seconds) before the first retry and doubling the wait up to `maxRetryDelay` (8 seconds). Set `maxRetries` on the client, or in a method call's `requestOptions`, to change it; `0` turns retries off.

<br />

## Undocumented requests

To call an endpoint this SDK has no method for, use `$client->request(...)`. It sends the request the way a generated method does: with the client's credentials and default headers, its retries, timeout and middleware, and the same exceptions on a failed request. `query` and `headers` are arrays, an array `body` is sent as JSON, and `options` takes the same request options a method call's `requestOptions` does. It returns a `BaseResponse`, a PSR-7 response; pass `convert: 'mixed'` for `parse()` to return the decoded body. To send a field a method does not declare, set `extraQueryParams`, `extraBodyParams` or `extraHeaders` in that call's `requestOptions`.

```php
$response = $client->request(
    method: 'POST',
    path: '/undocumented/endpoint',
    query: ['limit' => 10],
    headers: ['X-Custom-Header' => 'value'],
    body: ['name' => 'value'],
    convert: 'mixed',
);

var_dump($response->getStatusCode(), $response->parse());
```

<br />

## Helpers

- `$client->withOptions(requestOptions: [...], baseUrl: ...)` returns a copy of the client with those options merged over its own; the original is left unchanged.
- Every model implements `BaseModel`: pass a plain array or a model instance, and read decoded values back as typed properties.
- Every service exposes a `raw` twin returning the undecoded `BaseResponse`, for callers that need the status line or the headers.
- Paginated methods return a page you can `foreach` directly, or walk item by item with `pagingEachItem()`.

<br />

## Logging

- Every HTTP attempt that ends in a response (redirects included), a connection error, or a middleware's `RetryableException`, retries included, logs one `info` line with the method, the URL, the status or error, the duration, and whether it is retried. `debug` adds the request and response headers.
- Set the level with the `logLevel` request option (`off`, `error`, `warn` or `warning`, `info`, or `debug`), or with the `SCALAR_LOG` environment variable when the option is unset. The default, `warn`, writes nothing.
- Lines go to the PSR-3 logger passed as the `logger` request option (`composer require psr/log`, or any library implementing it), or to PHP's `error_log()` when none is given, so the environment variable alone is enough to see them. A logger that throws never fails the request: what it dropped goes to `error_log()` instead.
- Credential headers (`Authorization`, `Cookie`, API-key headers, and the ones this API's auth schemes use), credential query parameters, and URL userinfo are replaced with `***` before a line is written.

### Using a PSR-3 logger

Pass any PSR-3 logger, such as Monolog, on the client for every request, or in one call's `requestOptions`:

```php
<?php

use ScalarSdk\Client;

$client = new Client(requestOptions: [
    'logger' => $logger,
    'logLevel' => 'info',
]);
```

<br />

## Requirements

- PHP ^8.2

Powered by Scalar.
