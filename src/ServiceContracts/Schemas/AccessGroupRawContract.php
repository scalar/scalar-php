<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Schemas;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\AccessGroup\AccessGroupCreateParams;
use ScalarSdk\Schemas\AccessGroup\AccessGroupDeleteParams;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface AccessGroupRawContract
{
    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|AccessGroupCreateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|AccessGroupDeleteParams $params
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
    ): BaseResponse;
}
