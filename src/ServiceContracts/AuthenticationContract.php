<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Authentication\AuthenticationExchangePersonalTokenResponse;
use ScalarSdk\Authentication\User;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface AuthenticationContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function exchangePersonalToken(
        string $personalToken,
        RequestOptions|array|null $requestOptions = null,
    ): AuthenticationExchangePersonalTokenResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listCurrentUser(RequestOptions|array|null $requestOptions = null): User;
}
