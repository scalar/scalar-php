<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\Schema;
use ScalarSdk\UID;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface SchemasContract
{
    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        string $document,
        string $slug,
        string $title,
        string $version,
        ?string $description = null,
        ?bool $isPrivate = null,
        RequestOptions|array|null $requestOptions = null,
    ): UID;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $description Body param
     * @param bool $isPrivate Body param
     * @param string $title Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        string $namespace,
        ?string $description = null,
        ?bool $isPrivate = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<Schema>
     *
     * @throws APIException
     */
    public function list(
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): array;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
