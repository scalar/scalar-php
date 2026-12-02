<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\LoginPortals\LoginPortal;
use ScalarSdk\LoginPortals\LoginPortalCreateParams;
use ScalarSdk\LoginPortals\LoginPortalGetResponse;
use ScalarSdk\LoginPortals\LoginPortalUpdateParams;
use ScalarSdk\RequestOptions;
use ScalarSdk\UID;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface LoginPortalsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|LoginPortalCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function create(
        array|LoginPortalCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|LoginPortalUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<LoginPortal>>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;
}
