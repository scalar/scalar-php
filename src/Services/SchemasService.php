<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\Schema;
use ScalarSdk\ServiceContracts\SchemasContract;
use ScalarSdk\Services\Schemas\AccessGroupService;
use ScalarSdk\Services\Schemas\VersionService;
use ScalarSdk\UID;

/**
 * Schemas.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class SchemasService implements SchemasContract
{
    /**
     * @api
     */
    public SchemasRawService $raw;

    /**
     * @api
     */
    public VersionService $version;

    /**
     * @api
     */
    public AccessGroupService $accessGroup;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new SchemasRawService($client);
        $this->version = new VersionService($client);
        $this->accessGroup = new AccessGroupService($client);
    }

    /**
     * @api
     *
     * Create a schema in a namespace.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        string $document,
        string $slug,
        string $title,
        string $version,
        ?string $description = null,
        ?bool $isPrivate = null,
        RequestOptions|array|null $requestOptions = null,
    ): UID {
        $params = Util::removeNulls([
            'document' => $document,
            'slug' => $slug,
            'title' => $title,
            'version' => $version,
            'description' => $description,
            'isPrivate' => $isPrivate,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(
            $namespace,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Update schema metadata.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $description Body param
     * @param bool $isPrivate Body param
     * @param string $title Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        string $namespace,
        ?string $description = null,
        ?bool $isPrivate = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'description' => $description,
            'isPrivate' => $isPrivate,
            'title' => $title,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List schemas in a namespace.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<Schema>
     *
     * @throws APIException
     */
    public function list(
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): array {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(
            $namespace,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a schema and all related versions.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['namespace' => $namespace]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
