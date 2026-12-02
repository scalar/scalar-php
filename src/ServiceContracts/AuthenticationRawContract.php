<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Authentication\AuthenticationExchangePersonalTokenParams;
use ScalarSdk\Authentication\AuthenticationExchangePersonalTokenResponse;
use ScalarSdk\Authentication\User;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface AuthenticationRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|AuthenticationExchangePersonalTokenParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AuthenticationExchangePersonalTokenResponse>
     *
     * @throws APIException
     */
    public function exchangePersonalToken(
        array|AuthenticationExchangePersonalTokenParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<User>
     *
     * @throws APIException
     */
    public function listCurrentUser(RequestOptions|array|null $requestOptions = null): BaseResponse;
}
