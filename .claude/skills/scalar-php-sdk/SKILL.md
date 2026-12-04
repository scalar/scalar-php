---
name: scalar-php-sdk
description: "PHP SDK for Scalar API. Use when writing PHP code that calls Scalar API with the scalar/api-php package: installing it, constructing and authenticating the client, and calling API operations."
---

# Scalar PHP SDK

Generated PHP client for Scalar API, published as `scalar/api-php`. Use the generated client instead of hand-writing HTTP requests.

## Install

```sh
composer require scalar/api-php
```

## Client setup and authentication

```php
<?php

use ScalarSdk\Client;

$client = new Client(bearerAuth: getenv('BEARER_AUTH') ?: null);
```

Provide credentials using the options below. Environment variables are read automatically when the target runtime supports them:

- `bearerAuth` (env: `BEARER_AUTH`) — Credential sent with the requests whose operation's security accepts it.
- `oAuth2` (env: `SCALAR_OAUTH_TOKEN`) — Credential sent with the requests whose operation's security accepts it.

## Calling operations

```php
<?php

use ScalarSdk\Client;

$client = new Client(bearerAuth: getenv('BEARER_AUTH') ?: null);

$response = $client->registry->listAllAPIDocuments();

var_dump($response);
```

Method names, parameter shapes, and response types are generated from the API description — do not guess them. Look up the exact call signature in [api.md](../../../api.md) before writing a call.

## Error handling

Non-success responses throw generated API errors. Error objects expose status, headers, response body, and request metadata where the target runtime supports it.

## Requirements

- PHP ^8.2

## Reference files

- [README.md](../../../README.md) — full feature tour: client options, request options, retries and timeouts, undocumented requests, logging.
- [api.md](../../../api.md) — complete catalogue of every operation with request and response types.
