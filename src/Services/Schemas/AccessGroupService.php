<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Schemas;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\Schemas\AccessGroupContract;

/**
 * Schemas.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class AccessGroupService implements AccessGroupContract
{
    /**
     * @api
     */
    public AccessGroupRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new AccessGroupRawService($client);
    }

    /**
     * @api
     *
     * Add an access group to a schema.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'accessGroupSlug' => $accessGroupSlug,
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
     * Remove an access group from a schema.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'accessGroupSlug' => $accessGroupSlug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
