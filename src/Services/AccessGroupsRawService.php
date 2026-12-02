<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\AccessGroups\AccessGroupCreateParams;
use ScalarSdk\AccessGroups\AccessGroupGetResponse;
use ScalarSdk\AccessGroups\AccessGroupNewResponse;
use ScalarSdk\AccessGroups\AccessGroupUpdateParams;
use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\AccessGroupsRawContract;

/**
 * Access Groups.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class AccessGroupsRawService implements AccessGroupsRawContract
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
     * Create a group for the current team. Requires docs edit permission and the access groups billing feature. Domains are exact email domains, without wildcards or implicit subdomain matching.
     *
     * @param array{
     *   allowedDomains?: mixed, name?: string, slug?: string
     * }|AccessGroupCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AccessGroupNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|AccessGroupCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AccessGroupCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/access-groups',
            body: (object) $parsed,
            options: $options,
            convert: AccessGroupNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Get a group and its email and domain allowlists by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AccessGroupGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/access-groups/%1$s', $slug],
            options: $requestOptions,
            convert: AccessGroupGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Update group metadata. Requires docs edit permission. After changing the slug, use the new slug in subsequent requests.
     *
     * @param array{name?: string, slug?: string}|AccessGroupUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $slug_,
        array|AccessGroupUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = AccessGroupUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/access-groups/%1$s', $slug_],
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Delete a group and remove its project assignments. Requires docs edit permission.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/access-groups/%1$s', $slug],
            options: $requestOptions,
            convert: 'mixed',
        );
    }
}
