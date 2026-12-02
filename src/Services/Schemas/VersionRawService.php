<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Schemas;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Schemas\Version\VersionCreateParams;
use ScalarSdk\Schemas\Version\VersionDeleteParams;
use ScalarSdk\Schemas\Version\VersionNewResponse;
use ScalarSdk\Schemas\Version\VersionRetrieveParams;
use ScalarSdk\ServiceContracts\Schemas\VersionRawContract;

/**
 * Schemas.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class VersionRawService implements VersionRawContract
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
     * Create a schema version.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, document: string, version: string, force?: bool
     * }|VersionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<VersionNewResponse>
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        array|VersionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VersionCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/schemas/%1$s/%2$s/version', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: VersionNewResponse::class,
        );
    }

    /**
     * @api
     *
     * Get a specific schema version document.
     *
     * @param array{namespace: string, slug: string}|VersionRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieve(
        string $semver,
        array|VersionRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VersionRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $slug = $parsed['slug'];
        unset($parsed['slug']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/schemas/%1$s/%2$s/version/%3$s',
                $namespace,
                $slug,
                $semver,
            ],
            headers: ['Accept' => 'text/plain'],
            options: $options,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Delete a schema version.
     *
     * @param array{namespace: string, slug: string}|VersionDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $semver,
        array|VersionDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = VersionDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $slug = $parsed['slug'];
        unset($parsed['slug']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'v1/schemas/%1$s/%2$s/version/%3$s',
                $namespace,
                $slug,
                $semver,
            ],
            options: $options,
            convert: 'mixed',
        );
    }
}
