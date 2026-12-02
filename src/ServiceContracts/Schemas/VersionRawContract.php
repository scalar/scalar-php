<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Schemas;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\Version\VersionCreateParams;
use ScalarSdk\Schemas\Version\VersionDeleteParams;
use ScalarSdk\Schemas\Version\VersionNewResponse;
use ScalarSdk\Schemas\Version\VersionRetrieveParams;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface VersionRawContract
{
    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|VersionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VersionNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        array|VersionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|VersionRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieve(
        string $semver,
        array|VersionRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|VersionDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $semver,
        array|VersionDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
