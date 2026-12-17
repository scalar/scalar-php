<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\ManagedDocVersion;
use ScalarSdk\Registry\APIDocument;
use ScalarSdk\Registry\RegistryCreateAPIDocumentAccessGroupParams;
use ScalarSdk\Registry\RegistryCreateAPIDocumentParams;
use ScalarSdk\Registry\RegistryCreateAPIDocumentVersionParams;
use ScalarSdk\Registry\RegistryDeleteAPIDocumentAccessGroupParams;
use ScalarSdk\Registry\RegistryDeleteAPIDocumentParams;
use ScalarSdk\Registry\RegistryDeleteAPIDocumentVersionParams;
use ScalarSdk\Registry\RegistryListAPIDocumentVersionMetadataParams;
use ScalarSdk\Registry\RegistryNewAPIDocumentResponse;
use ScalarSdk\Registry\RegistryRetrieveAPIDocumentVersionParams;
use ScalarSdk\Registry\RegistryUpdateAPIDocumentParams;
use ScalarSdk\Registry\RegistryUpdateAPIDocumentVersionParams;
use ScalarSdk\Registry\RegistryUpdateAPIDocumentVersionResponse;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\RegistryRawContract;

/**
 * Registry.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class RegistryRawService implements RegistryRawContract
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
     * Create an API document.
     *
     * @param array{
     *   document: string,
     *   slug: string,
     *   title: string,
     *   version: string,
     *   description?: string,
     *   isPrivate?: bool,
     *   ruleset?: string,
     * }|RegistryCreateAPIDocumentParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RegistryNewAPIDocumentResponse>
     *
     * @throws APIException
     */
    public function createAPIDocument(
        string $namespace,
        array|RegistryCreateAPIDocumentParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RegistryCreateAPIDocumentParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/apis/%1$s', $namespace],
            body: (object) $parsed,
            options: $options,
            convert: RegistryNewAPIDocumentResponse::class,
        );
    }

    /**
     * @api
     *
     * Add an access group to an API document.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, accessGroupSlug: string
     * }|RegistryCreateAPIDocumentAccessGroupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function createAPIDocumentAccessGroup(
        string $slug,
        array|RegistryCreateAPIDocumentAccessGroupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            RegistryCreateAPIDocumentAccessGroupParams::parseRequest(
                $params,
                $requestOptions,
            );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/apis/%1$s/%2$s/access-group', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * Create a new API document version.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string,
     *   document: string,
     *   version: string,
     *   force?: bool,
     *   isCurrent?: bool,
     * }|RegistryCreateAPIDocumentVersionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedDocVersion>
     *
     * @throws APIException
     */
    public function createAPIDocumentVersion(
        string $slug,
        array|RegistryCreateAPIDocumentVersionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            RegistryCreateAPIDocumentVersionParams::parseRequest(
                $params,
                $requestOptions,
            );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/apis/%1$s/%2$s/version', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: ManagedDocVersion::class,
        );
    }

    /**
     * @api
     *
     * Delete an API document and all versions.
     *
     * @param array{namespace: string}|RegistryDeleteAPIDocumentParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function deleteAPIDocument(
        string $slug,
        array|RegistryDeleteAPIDocumentParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RegistryDeleteAPIDocumentParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/apis/%1$s/%2$s', $namespace, $slug],
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * Remove an access group from an API document.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, accessGroupSlug: string
     * }|RegistryDeleteAPIDocumentAccessGroupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function deleteAPIDocumentAccessGroup(
        string $slug,
        array|RegistryDeleteAPIDocumentAccessGroupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            RegistryDeleteAPIDocumentAccessGroupParams::parseRequest(
                $params,
                $requestOptions,
            );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/apis/%1$s/%2$s/access-group', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * Delete a specific API document version.
     *
     * @param array{
     *   namespace: string, slug: string
     * }|RegistryDeleteAPIDocumentVersionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function deleteAPIDocumentVersion(
        string $semver,
        array|RegistryDeleteAPIDocumentVersionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            RegistryDeleteAPIDocumentVersionParams::parseRequest(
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
                'v1/apis/%1$s/%2$s/version/%3$s',
                $namespace,
                $slug,
                $semver,
            ],
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * List all API documents across every namespace the caller can access.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<APIDocument>>
     *
     * @throws APIException
     */
    public function listAllAPIDocuments(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/apis',
            options: $requestOptions,
            convert: new ListOf(APIDocument::class),
        );
    }

    /**
     * @api
     *
     * List API documents in a namespace.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<APIDocument>>
     *
     * @throws APIException
     */
    public function listAPIDocuments(
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/apis/%1$s', $namespace],
            options: $requestOptions,
            convert: new ListOf(APIDocument::class),
        );
    }

    /**
     * @api
     *
     * Get metadata (uid, content shas, version sha, tags) for a specific API document version.
     *
     * @param array{
     *   namespace: string, slug: string
     * }|RegistryListAPIDocumentVersionMetadataParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedDocVersion>
     *
     * @throws APIException
     */
    public function listAPIDocumentVersionMetadata(
        string $semver,
        array|RegistryListAPIDocumentVersionMetadataParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            RegistryListAPIDocumentVersionMetadataParams::parseRequest(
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
                'v1/apis/%1$s/%2$s/version/%3$s/metadata',
                $namespace,
                $slug,
                $semver,
            ],
            options: $options,
            convert: ManagedDocVersion::class,
        );
    }

    /**
     * @api
     *
     * Get a specific API document version.
     *
     * @param array{
     *   namespace: string, slug: string
     * }|RegistryRetrieveAPIDocumentVersionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieveAPIDocumentVersion(
        string $semver,
        array|RegistryRetrieveAPIDocumentVersionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            RegistryRetrieveAPIDocumentVersionParams::parseRequest(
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
                'v1/apis/%1$s/%2$s/version/%3$s',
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
     * Update metadata for an API document.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string,
     *   description?: string,
     *   isPrivate?: bool,
     *   ruleset?: string,
     *   title?: string,
     * }|RegistryUpdateAPIDocumentParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function updateAPIDocument(
        string $slug,
        array|RegistryUpdateAPIDocumentParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RegistryUpdateAPIDocumentParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/apis/%1$s/%2$s', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * Update the registry file content for an API document version.
     *
     * @param string $semver Path param
     * @param array{
     *   namespace: string, slug: string, document: string
     * }|RegistryUpdateAPIDocumentVersionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RegistryUpdateAPIDocumentVersionResponse>
     *
     * @throws APIException
     */
    public function updateAPIDocumentVersion(
        string $semver,
        array|RegistryUpdateAPIDocumentVersionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] =
            RegistryUpdateAPIDocumentVersionParams::parseRequest(
                $params,
                $requestOptions,
            );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);
        $slug = $parsed['slug'];
        unset($parsed['slug']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: [
                'v1/apis/%1$s/%2$s/version/%3$s',
                $namespace,
                $slug,
                $semver,
            ],
            body: (object) array_diff_key(
                $parsed,
                array_flip(['namespace', 'slug']),
            ),
            options: $options,
            convert: RegistryUpdateAPIDocumentVersionResponse::class,
        );
    }
}
