<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Authentication\AuthenticationExchangePersonalTokenParams;
use ScalarSdk\Authentication\AuthenticationExchangePersonalTokenResponse;
use ScalarSdk\Authentication\User;
use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\AuthenticationRawContract;

/**
 * Authentication.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class AuthenticationRawService implements AuthenticationRawContract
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
     * Exchange an API key for an access token.
     *
     * @param array{
     *   personalToken: string
     * }|AuthenticationExchangePersonalTokenParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AuthenticationExchangePersonalTokenResponse>
     *
     * @throws APIException
     */
    public function exchangePersonalToken(
        array|AuthenticationExchangePersonalTokenParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            AuthenticationExchangePersonalTokenParams::parseRequest(
                $params,
                $requestOptions,
            );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/auth/exchange',
            body: (object) $parsed,
            options: $options,
            convert: AuthenticationExchangePersonalTokenResponse::class,
        );
    }

    /**
     * @api
     *
     * Get the authenticated user, including their available teams and theme, and the team and role this token acts with.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<User>
     *
     * @throws APIException
     */
    public function listCurrentUser(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/auth/me',
            options: $requestOptions,
            convert: User::class,
        );
    }
}
