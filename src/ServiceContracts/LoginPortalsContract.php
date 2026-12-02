<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\LoginPortals\LoginPortal;
use ScalarSdk\LoginPortals\LoginPortalEmail;
use ScalarSdk\LoginPortals\LoginPortalGetResponse;
use ScalarSdk\LoginPortals\LoginPortalPage;
use ScalarSdk\RequestOptions;
use ScalarSdk\UID;

/**
 * @phpstan-import-type LoginPortalEmailShape from \ScalarSdk\LoginPortals\LoginPortalEmail
 * @phpstan-import-type LoginPortalPageShape from \ScalarSdk\LoginPortals\LoginPortalPage
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface LoginPortalsContract
{
    /**
     * @api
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
    ): UID;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): LoginPortalGetResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<LoginPortal>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): array;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
