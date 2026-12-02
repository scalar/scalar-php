<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\LoginPortals\LoginPortal;
use ScalarSdk\LoginPortals\LoginPortalCreateParams;
use ScalarSdk\LoginPortals\LoginPortalEmail;
use ScalarSdk\LoginPortals\LoginPortalGetResponse;
use ScalarSdk\LoginPortals\LoginPortalPage;
use ScalarSdk\LoginPortals\LoginPortalUpdateParams;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\LoginPortalsRawContract;
use ScalarSdk\UID;

/**
 * Login Portals.
 *
 * @phpstan-import-type LoginPortalEmailShape from \ScalarSdk\LoginPortals\LoginPortalEmail
 * @phpstan-import-type LoginPortalPageShape from \ScalarSdk\LoginPortals\LoginPortalPage
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class LoginPortalsRawService implements LoginPortalsRawContract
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
     * Create a login portal for the current team.
     *
     * @param array{
     *   email: LoginPortalEmail|LoginPortalEmailShape,
     *   page: LoginPortalPage|LoginPortalPageShape,
     *   slug: string,
     *   title: string,
     * }|LoginPortalCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function create(
        array|LoginPortalCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = LoginPortalCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/login-portals',
            body: (object) $parsed,
            options: $options,
            convert: UID::class,
        );
    }

    /**
     * @api
     *
     * Get a login portal by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<LoginPortalGetResponse>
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
            path: ['v1/login-portals/%1$s', $slug],
            options: $requestOptions,
            convert: LoginPortalGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Update metadata for a login portal.
     *
     * @param array{title?: string}|LoginPortalUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        array|LoginPortalUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = LoginPortalUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/login-portals/%1$s', $slug],
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * List all login portals for the current team.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<LoginPortal>>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/login-portals',
            options: $requestOptions,
            convert: new ListOf(LoginPortal::class),
        );
    }

    /**
     * @api
     *
     * Delete a login portal.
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
            path: ['v1/login-portals/%1$s', $slug],
            options: $requestOptions,
            convert: 'mixed',
        );
    }
}
