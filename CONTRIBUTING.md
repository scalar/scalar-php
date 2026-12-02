# Contributing

## Setting up the environment

This package needs PHP >=8.1 and [Composer](https://getcomposer.org/). A plain
`composer install` resolves, since `php-http/discovery` provides the virtual PSR implementation
packages `composer.json` requires, but it installs no HTTP client: `composer.json` turns off
discovery's Composer plugin, and constructing `Client` throws when discovery finds no PSR-18 client
or PSR-17 factory at runtime. Install the dependencies together with a concrete client and
factories, such as Guzzle:

```bash
$ composer require --dev guzzlehttp/guzzle
```

`composer.json` is generated too, so run that again after the SDK is regenerated.

## Modifying the code

Most of this SDK is generated. Edits to generated files are overwritten the next time the SDK is
regenerated, so changes belong either in the OpenAPI document and SDK config the generator reads, or
in hand-written files the generator does not emit — regeneration only rewrites the files it emits,
and never deletes the rest.

## Adding and running examples

The generator writes `examples/usage.php` and leaves every other file under `examples/` alone, so
add examples of your own beside it:

```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use ScalarSdk\Client;

$client = new Client();

// ...
```

```bash
$ php ./examples/<your-example>.php
```

## Running the smoke tests

`tests/Services/` holds generated PHPUnit smoke tests, one class per service, each calling one SDK
method against the server named by `TEST_API_BASE_URL`, such as a mock server built from the OpenAPI
document. Without that variable every test skips, so the suite never calls the real API by accident:

```bash
$ TEST_API_BASE_URL=http://localhost:4010 vendor/bin/phpunit
```

Set `SCALAR_SMOKE_FILTER` to a comma-separated list to run only the cases whose operation name or
path contains one of its entries. The tests are generated, so add hand-written ones outside
`tests/Services/`. `phpunit.xml.dist` runs only the generated suite, so run yours by path
(`vendor/bin/phpunit tests/Unit`) or from a `phpunit.xml` of your own, which PHPUnit reads in
place of `phpunit.xml.dist`.

## Using the repository from source

To install from git, add the repository to your project's `composer.json` and require the package:

```json
{
  "repositories": [{ "type": "vcs", "url": "<repository url>" }],
  "require": { "scalar/api-php": "dev-main" }
}
```

Or reference a local checkout:

```json
{
  "repositories": [{ "type": "path", "url": "/path/to/scalar/api-php" }],
  "require": { "scalar/api-php": "*" }
}
```

## Formatting

The sources are formatted with [mago](https://mago.carthage.software/), configured by the
`mago.toml` beside this file. With mago installed (see its site for the installers):

```bash
$ mago format
```
