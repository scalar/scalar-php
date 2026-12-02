<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\AccessGroups;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface DomainsContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        string $domain,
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
        string $domain,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
