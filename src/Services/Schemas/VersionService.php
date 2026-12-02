<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Schemas;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\Version\VersionNewResponse;
use ScalarSdk\ServiceContracts\Schemas\VersionContract;

/**
 * Schemas.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class VersionService implements VersionContract
{
    /**
     * @api
     */
    public VersionRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new VersionRawService($client);
    }

    /**
     * @api
     *
     * Create a schema version.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $document Body param
     * @param string $version Body param
     * @param bool $force Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        string $namespace,
        string $document,
        string $version,
        ?bool $force = null,
        RequestOptions|array|null $requestOptions = null,
    ): VersionNewResponse {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'document' => $document,
            'version' => $version,
            'force' => $force,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a specific schema version document.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $semver,
        string $namespace,
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): string {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve(
            $semver,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a schema version.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $semver,
        string $namespace,
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete(
            $semver,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
