<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\AccessGroups\AccessGroupGetResponse;
use ScalarSdk\AccessGroups\AccessGroupNewResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface AccessGroupsContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        mixed $allowedDomains = null,
        ?string $name = null,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): AccessGroupNewResponse;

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
    ): AccessGroupGetResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $slug_,
        ?string $name = null,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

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
