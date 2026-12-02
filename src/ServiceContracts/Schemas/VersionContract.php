<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Schemas;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\Version\VersionNewResponse;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface VersionContract
{
    /**
     * @api
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $document Body param
     * @param string $version Body param
     * @param bool $force Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        string $namespace,
        string $document,
        string $version,
        ?bool $force = null,
        RequestOptions|array|null $requestOptions = null,
    ): VersionNewResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $semver,
        string $namespace,
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): string;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $semver,
        string $namespace,
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
