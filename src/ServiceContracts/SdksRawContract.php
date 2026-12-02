<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Sdk;
use ScalarSdk\Sdks\SdkBuildParams;
use ScalarSdk\Sdks\SdkBuildResponse;
use ScalarSdk\Sdks\SdkCreateParams;
use ScalarSdk\Sdks\SdkListParams;
use ScalarSdk\Sdks\SdkListResponse;
use ScalarSdk\Sdks\SdkUpdateParams;
use ScalarSdk\UID;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface SdksRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|SdkCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function create(
        array|SdkCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Sdk>
     *
     * @throws APIException
     */
    public function retrieve(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|SdkUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $uid,
        array|SdkUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|SdkListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SdkListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|SdkListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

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
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|SdkBuildParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SdkBuildResponse>
     *
     * @throws APIException
     */
    public function build(
        string $uid,
        array|SdkBuildParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
