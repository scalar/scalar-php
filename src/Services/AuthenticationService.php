<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Authentication\AuthenticationExchangePersonalTokenResponse;
use ScalarSdk\Authentication\User;
use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\AuthenticationContract;

/**
 * Authentication.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class AuthenticationService implements AuthenticationContract
{
    /**
     * @api
     */
    public AuthenticationRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new AuthenticationRawService($client);
    }

    /**
     * @api
     *
     * Exchange an API key for an access token.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function exchangePersonalToken(
        string $personalToken,
        RequestOptions|array|null $requestOptions = null,
    ): AuthenticationExchangePersonalTokenResponse {
        $params = Util::removeNulls(['personalToken' => $personalToken]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->exchangePersonalToken(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get the authenticated user, including their available teams and theme, and the team and role this token acts with.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listCurrentUser(RequestOptions|array|null $requestOptions = null): User
    {
        // @phpstan-ignore-next-line argument.type
        $response =
            $this->raw->listCurrentUser(requestOptions: $requestOptions);

        return $response->parse();
    }
}
