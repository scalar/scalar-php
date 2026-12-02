<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\AccessGroups\AccessGroupCreateParams;
use ScalarSdk\AccessGroups\AccessGroupGetResponse;
use ScalarSdk\AccessGroups\AccessGroupNewResponse;
use ScalarSdk\AccessGroups\AccessGroupUpdateParams;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface AccessGroupsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|AccessGroupCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AccessGroupNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|AccessGroupCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|AccessGroupUpdateParams $params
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
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
