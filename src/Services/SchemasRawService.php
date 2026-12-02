<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\Schema;
use ScalarSdk\Schemas\SchemaCreateParams;
use ScalarSdk\Schemas\SchemaDeleteParams;
use ScalarSdk\Schemas\SchemaUpdateParams;
use ScalarSdk\ServiceContracts\SchemasRawContract;
use ScalarSdk\UID;

/**
 * Schemas.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class SchemasRawService implements SchemasRawContract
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
     * Create a schema in a namespace.
     *
     * @param array{
     *   document: string,
     *   slug: string,
     *   title: string,
     *   version: string,
     *   description?: string,
     *   isPrivate?: bool,
     * }|SchemaCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function create(
        string $namespace,
        array|SchemaCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SchemaCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/schemas/%1$s', $namespace],
            body: (object) $parsed,
            options: $options,
            convert: UID::class,
        );
    }

    /**
     * @api
     *
     * Update schema metadata.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, description?: string, isPrivate?: bool, title?: string
     * }|SchemaUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        array|SchemaUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SchemaUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/schemas/%1$s/%2$s', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * List schemas in a namespace.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<Schema>>
     *
     * @throws APIException
     */
    public function list(
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/schemas/%1$s', $namespace],
            options: $requestOptions,
            convert: new ListOf(Schema::class),
        );
    }

    /**
     * @api
     *
     * Delete a schema and all related versions.
     *
     * @param array{namespace: string}|SchemaDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        array|SchemaDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SchemaDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/schemas/%1$s/%2$s', $namespace, $slug],
            options: $options,
            convert: 'mixed',
        );
    }
}
