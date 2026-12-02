<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Teams;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Teams\Members\MemberListResponse;
use ScalarSdk\Teams\Members\MemberUpdateParams;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface MembersRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|MemberUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $uid,
        array|MemberUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<MemberListResponse>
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
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
