<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Schemas;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface AccessGroupContract
{
    /**
     * @api
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
