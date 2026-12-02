<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\LoginPortals\LoginPortal;
use ScalarSdk\LoginPortals\LoginPortalEmail;
use ScalarSdk\LoginPortals\LoginPortalGetResponse;
use ScalarSdk\LoginPortals\LoginPortalPage;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\LoginPortalsContract;
use ScalarSdk\UID;

/**
 * Login Portals.
 *
 * @phpstan-import-type LoginPortalEmailShape from \ScalarSdk\LoginPortals\LoginPortalEmail
 * @phpstan-import-type LoginPortalPageShape from \ScalarSdk\LoginPortals\LoginPortalPage
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class LoginPortalsService implements LoginPortalsContract
{
    /**
     * @api
     */
    public LoginPortalsRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new LoginPortalsRawService($client);
    }

    /**
     * @api
     *
     * Create a login portal for the current team.
     *
     * @param LoginPortalEmail|LoginPortalEmailShape $email
     * @param LoginPortalPage|LoginPortalPageShape $page
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        LoginPortalEmail|array $email,
        LoginPortalPage|array $page,
        string $slug,
        string $title,
        RequestOptions|array|null $requestOptions = null,
    ): UID {
        $params = Util::removeNulls([
            'email' => $email,
            'page' => $page,
            'slug' => $slug,
            'title' => $title,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a login portal by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): LoginPortalGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve(
            $slug,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Update metadata for a login portal.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['title' => $title]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List all login portals for the current team.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<LoginPortal>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): array
    {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a login portal.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($slug, requestOptions: $requestOptions);

        return $response->parse();
    }
}
