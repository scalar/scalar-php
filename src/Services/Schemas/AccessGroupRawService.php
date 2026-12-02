<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Schemas;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\AccessGroup\AccessGroupCreateParams;
use ScalarSdk\Schemas\AccessGroup\AccessGroupDeleteParams;
use ScalarSdk\ServiceContracts\Schemas\AccessGroupRawContract;

/**
 * Schemas.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class AccessGroupRawService implements AccessGroupRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {}

    /**
     * @api
     *
     * Add an access group to a schema.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, accessGroupSlug: string
     * }|AccessGroupCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        array|AccessGroupCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AccessGroupCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/schemas/%1$s/%2$s/access-group', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Remove an access group from a schema.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, accessGroupSlug: string
     * }|AccessGroupDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        array|AccessGroupDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AccessGroupDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/schemas/%1$s/%2$s/access-group', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'mixed',
        );
    }
}
