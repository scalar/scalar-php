<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Sdks;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface VersionsContract
{
    /**
     * @api
     *
     * @param mixed $apiVersion Removed. A request that carries it is refused with a 400.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $uid,
        string $version,
        mixed $apiVersion = null,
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
        string $version,
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
