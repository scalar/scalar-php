<?php

declare(strict_types=1);

namespace ScalarSdk;

use Http\Discovery\Exception\NotFoundException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use ScalarSdk\Core\BaseClient;
use ScalarSdk\Core\Implementation\RequestLog;
use ScalarSdk\Core\Implementation\StreamingHttpClient;
use ScalarSdk\Core\Util;
use ScalarSdk\Services\AccessGroupsService;
use ScalarSdk\Services\AuthenticationService;
use ScalarSdk\Services\LoginPortalsService;
use ScalarSdk\Services\McpService;
use ScalarSdk\Services\NamespacesService;
use ScalarSdk\Services\RegistryService;
use ScalarSdk\Services\RulesService;
use ScalarSdk\Services\ScalarDocsService;
use ScalarSdk\Services\SchemasService;
use ScalarSdk\Services\SdksService;
use ScalarSdk\Services\TeamsService;
use ScalarSdk\Services\ThemesService;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
class Client extends BaseClient
{
    public string $bearerAuth;

    public string $oAuth2;

    /**
     * @api
     */
    public RegistryService $registry;

    /**
     * @api
     */
    public SchemasService $schemas;

    /**
     * @api
     */
    public LoginPortalsService $loginPortals;

    /**
     * @api
     */
    public AccessGroupsService $accessGroups;

    /**
     * @api
     */
    public RulesService $rules;

    /**
     * @api
     */
    public ThemesService $themes;

    /**
     * @api
     */
    public TeamsService $teams;

    /**
     * @api
     */
    public ScalarDocsService $scalarDocs;

    /**
     * @api
     */
    public NamespacesService $namespaces;

    /**
     * @api
     */
    public AuthenticationService $authentication;

    /**
     * @api
     */
    public SdksService $sdks;

    /**
     * @api
     */
    public McpService $mcp;

    /**
     * @param RequestOpts|null $requestOptions
     */
    public function __construct(
        #[\SensitiveParameter]
        ?string $bearerAuth = null,
        #[\SensitiveParameter]
        ?string $oAuth2 = null,
        #[\SensitiveParameter]
        ?string $baseUrl = null,
        RequestOptions|array|null $requestOptions = null,
    ) {
        $this->bearerAuth = (string) (
            $bearerAuth ?? Util::getenv('BEARER_AUTH')
        );
        $this->oAuth2 = (string) (
            $oAuth2 ?? Util::getenv('SCALAR_OAUTH_TOKEN')
        );

        $baseUrl ??= Util::getenv('SCALAR_BASE_URL')
        ?: 'https://access.scalar.com';

        $options = RequestOptions::parse($requestOptions);

        try {
            $options->uriFactory ??= Psr17FactoryDiscovery::findUriFactory();
            $options->streamFactory ??=
                Psr17FactoryDiscovery::findStreamFactory();
            $options->requestFactory ??=
                Psr17FactoryDiscovery::findRequestFactory();
            $options->transporter ??= StreamingHttpClient::withoutRedirects(
                Psr18ClientDiscovery::find(),
            );
        } catch (NotFoundException $e) {
            throw new NotFoundException(
                'No PSR-18 HTTP client or PSR-17 factory found. Run `composer require guzzlehttp/guzzle` (or install any other PSR-18 client), or pass a client as the `transporter` request option and PSR-17 factories as `requestFactory`, `streamFactory` and `uriFactory`.',
                previous: $e,
            );
        }

        if (is_null($options->streamingTransporter)) {
            assert(!is_null($options->transporter));
            $options->streamingTransporter =
                new StreamingHttpClient($options->transporter);
        }

        /** @var array<string, string|null> $headers */
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => sprintf('Scalar/PHP %s', VERSION),
            'X-Scalar-Lang' => 'php',
            'X-Scalar-Package-Version' => VERSION,
            'X-Scalar-Arch' => Util::machtype(),
            'X-Scalar-OS' => Util::ostype(),
            'X-Scalar-Runtime' => php_sapi_name(),
            'X-Scalar-Runtime-Version' => phpversion(),
        ];

        $customHeadersEnv = Util::getenv('SCALAR_CUSTOM_HEADERS');
        if (null !== $customHeadersEnv) {
            foreach (explode("\n", $customHeadersEnv) as $line) {
                $colon = strpos($line, ':');
                if (false !== $colon) {
                    $headers[trim(substr($line, 0, $colon))] = trim(substr(
                        $line,
                        $colon + 1,
                    ));
                }
            }
        }

        parent::__construct(
            headers: $headers,
            baseUrl: $baseUrl,
            options: $options,
        );

        $this->registry = new RegistryService($this);
        $this->schemas = new SchemasService($this);
        $this->loginPortals = new LoginPortalsService($this);
        $this->accessGroups = new AccessGroupsService($this);
        $this->rules = new RulesService($this);
        $this->themes = new ThemesService($this);
        $this->teams = new TeamsService($this);
        $this->scalarDocs = new ScalarDocsService($this);
        $this->namespaces = new NamespacesService($this);
        $this->authentication = new AuthenticationService($this);
        $this->sdks = new SdksService($this);
        $this->mcp = new McpService($this);
    }

    /**
     * @api
     *
     * A copy of this client with `$requestOptions` merged over its own, sent to `$baseUrl` when
     * one is given. This client is left unchanged.
     *
     * @param RequestOpts|null $requestOptions
     */
    public function withOptions(
        RequestOptions|array|null $requestOptions = null,
        #[\SensitiveParameter]
        ?string $baseUrl = null,
    ): static {
        $client = clone $this;
        $client->options = RequestOptions::parse(
            $this->options,
            $requestOptions,
        )->withoutIdempotencyKey();

        $streaming = $this->options->streamingTransporter;
        $transporter = $client->options->transporter;
        if (
            null !== $transporter
            && $transporter !== $this->options->transporter
            && $streaming instanceof StreamingHttpClient
            && $streaming->inner === $this->options->transporter
            && $client->options->streamingTransporter === $streaming
        ) {
            $client->options->streamingTransporter = new StreamingHttpClient(
                $transporter,
            );
        }

        if (null !== $baseUrl) {
            assert(!is_null($client->options->uriFactory));
            $client->baseUrl = $client
                ->options
                ->uriFactory
                ->createUri($baseUrl);
        }

        $client->registry = new RegistryService($client);
        $client->schemas = new SchemasService($client);
        $client->loginPortals = new LoginPortalsService($client);
        $client->accessGroups = new AccessGroupsService($client);
        $client->rules = new RulesService($client);
        $client->themes = new ThemesService($client);
        $client->teams = new TeamsService($client);
        $client->scalarDocs = new ScalarDocsService($client);
        $client->namespaces = new NamespacesService($client);
        $client->authentication = new AuthenticationService($client);
        $client->sdks = new SdksService($client);
        $client->mcp = new McpService($client);

        return $client;
    }

    /**
     * @return array<string,mixed>
     */
    public function __debugInfo(): array
    {
        $properties = get_object_vars($this);
        foreach (['bearerAuth', 'oAuth2'] as $name) {
            if (isset($properties[$name]) && '' !== $properties[$name]) {
                $properties[$name] = '***';
            }
        }
        if (isset($properties['headers']) && is_array($properties['headers'])) {
            $properties['headers'] = self::maskedValues($properties['headers']);
        }
        $options = $properties['options'] ?? null;
        if (is_object($options)) {
            $options = clone $options;
            if (
                isset($options->extraHeaders)
                && is_array($options->extraHeaders)
            ) {
                $options->extraHeaders = self::maskedValues($options->extraHeaders);
            }
            if (
                isset($options->extraQueryParams)
                && is_array($options->extraQueryParams)
            ) {
                $options->extraQueryParams = self::maskedValues($options->extraQueryParams);
            }
            $properties['options'] = $options;
        }
        if (isset($properties['baseUrl'])) {
            $properties['baseUrl'] = RequestLog::url($properties['baseUrl']);
        }

        return $properties;
    }

    /**
     * Header or query values replaced with `***`, a `null` (which removes a header) kept as it is.
     *
     * @param array<string,mixed> $values
     *
     * @return array<string,mixed>
     */
    private static function maskedValues(array $values): array
    {
        return array_map(static fn(mixed $value): mixed => null === $value
            ? null
            : '***', $values);
    }

    /**
     * @internal
     *
     * The security schemes a request sends credentials for: those of the first requirement in
     * `$security` (see `BaseClient::request()`) whose credentials are all set, or of one whose
     * credential the request already carries in `$headers`, `$query` or the client's own headers. A
     * request none satisfies goes without credentials when authentication is optional for it, and is
     * refused otherwise.
     *
     * @param list<list<string>>|null $security
     * @param array<string,mixed> $headers
     * @param array<string,mixed> $query
     *
     * @return list<string>
     *
     * @throws \InvalidArgumentException when the request requires a credential the client lacks
     */
    protected function authSchemesFor(
        ?array $security,
        array $headers,
        array $query,
    ): array {
        $credentials = [
            'BearerAuth' => $this->bearerAuthScheme(),
            'OAuth2' => $this->oAuth2Scheme(),
        ];
        $requirements = $security ?? [['BearerAuth'], ['OAuth2'], []];

        $configured = array_keys(array_filter($credentials));
        foreach ($requirements as $requirement) {
            if (
                [] !== $requirement
                && [] === array_diff($requirement, $configured)
            ) {
                return $requirement;
            }
        }

        $credentialLocations = [
            'BearerAuth' => 'header:authorization',
            'OAuth2' => 'header:authorization',
        ];
        $carried = [
            ...array_map(
                static fn(int|string $name): string => 'header:'
                . strtolower((string) $name),
                array_keys([...$this->headers, ...$headers]),
            ),
        ];
        foreach ($requirements as $requirement) {
            $uncarried = array_filter(
                array_diff($requirement, $configured),
                static fn(string $scheme): bool => !in_array(
                    $credentialLocations[$scheme] ?? null,
                    $carried,
                    true,
                ),
            );
            if ([] !== $requirement && [] === $uncarried) {
                return $requirement;
            }
        }

        if ([] === $requirements || in_array([], $requirements, true)) {
            return [];
        }

        throw new \InvalidArgumentException(self::missingAuthMessage(
            $requirements,
        ));
    }

    /**
     * @param list<list<string>> $requirements
     */
    protected static function missingAuthMessage(array $requirements): string
    {
        $options = [
            'BearerAuth' => '`bearerAuth` (or the BEARER_AUTH environment variable)',
            'OAuth2' => '`oAuth2` (or the SCALAR_OAUTH_TOKEN environment variable)',
        ];
        $alternatives = [];
        foreach ($requirements as $requirement) {
            foreach ($requirements as $other) {
                if (
                    count($other) < count($requirement)
                    && [] === array_diff($other, $requirement)
                ) {
                    continue 2;
                }
            }
            $alternatives[] = implode(' and ', array_map(
                static fn(string $scheme): string => (
                    $options[$scheme] ?? $scheme
                ),
                $requirement,
            ));
        }

        $opening = 'Could not resolve authentication method for this request.';

        return 1 === count($alternatives)
            ? "{$opening} Expected {$alternatives[0]} to be set."
            : "{$opening} Expected one of these to be set: "
            . implode('; ', $alternatives)
            . '.';
    }

    /**
     * @param list<string> $schemes
     *
     * @return array<string,string>
     */
    protected function authHeaders(array $schemes): array
    {
        $credentials = [
            'BearerAuth' => $this->bearerAuthScheme(),
            'OAuth2' => $this->oAuth2Scheme(),
        ];

        return array_merge(...array_values(array_intersect_key(
            $credentials,
            array_flip($schemes),
        )));
    }

    /** @return array<string,string> */
    protected function bearerAuthScheme(): array
    {
        return (
            $this->bearerAuth
                ? ['Authorization' => "Bearer {$this->bearerAuth}"]
                : []
        );
    }

    /** @return array<string,string> */
    protected function oAuth2Scheme(): array
    {
        return (
            $this->oAuth2 ? ['Authorization' => "Bearer {$this->oAuth2}"] : []
        );
    }

    /**
     * @internal
     *
     * @return list<string>
     */
    protected function credentialHeaders(): array
    {
        return ['Authorization'];
    }

    /**
     * @internal
     *
     * @param list<list<string>>|null $security
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,mixed> $headers
     * @param RequestOptions|array<string,mixed>|null $opts
     *
     * @return array{array<string,mixed>, array<string,mixed>}
     */
    protected function authorizeRequest(
        ?array $security,
        string|array $path,
        array $query,
        array $headers,
        RequestOptions|array|null $opts,
    ): array {
        $options = RequestOptions::parse($this->options, $opts);
        $schemes = $this->authSchemesFor(
            $security,
            headers: [...$headers, ...($options->extraHeaders ?? [])],
            query: [...$query, ...($options->extraQueryParams ?? [])],
        );

        return [
            $query,
            [...$this->authHeaders($schemes), ...$headers],
        ];
    }
}
