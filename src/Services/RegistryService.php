<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\ManagedDocVersion;
use ScalarSdk\Registry\APIDocument;
use ScalarSdk\Registry\RegistryNewAPIDocumentResponse;
use ScalarSdk\Registry\RegistryUpdateAPIDocumentVersionResponse;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\RegistryContract;

/**
 * Registry.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class RegistryService implements RegistryContract
{
    /**
     * @api
     */
    public RegistryRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new RegistryRawService($client);
    }

    /**
     * @api
     *
     * Create an API document.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createAPIDocument(
        string $namespace,
        string $document,
        string $slug,
        string $title,
        string $version,
        ?string $description = null,
        ?bool $isPrivate = null,
        ?string $ruleset = null,
        RequestOptions|array|null $requestOptions = null,
    ): RegistryNewAPIDocumentResponse {
        $params = Util::removeNulls([
            'document' => $document,
            'slug' => $slug,
            'title' => $title,
            'version' => $version,
            'description' => $description,
            'isPrivate' => $isPrivate,
            'ruleset' => $ruleset,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createAPIDocument(
            $namespace,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Add an access group to an API document.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createAPIDocumentAccessGroup(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'accessGroupSlug' => $accessGroupSlug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createAPIDocumentAccessGroup(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Create a new API document version.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $document Body param
     * @param string $version Body param
     * @param bool $force Body param
     * @param bool $isCurrent Body param: Make this the current version of the document or, for a tagged version such as `1.0.0-beta`, of that tag only. Defaults to true; send false to add the version without making it current. Either way, linked SDKs build a new untagged version, and those builds can become current and sync to their repositories.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createAPIDocumentVersion(
        string $slug,
        string $namespace,
        string $document,
        string $version,
        ?bool $force = null,
        ?bool $isCurrent = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedDocVersion {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'document' => $document,
            'version' => $version,
            'force' => $force,
            'isCurrent' => $isCurrent,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createAPIDocumentVersion(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete an API document and all versions.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAPIDocument(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls(['namespace' => $namespace]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteAPIDocument(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Remove an access group from an API document.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $accessGroupSlug Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAPIDocumentAccessGroup(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'accessGroupSlug' => $accessGroupSlug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteAPIDocumentAccessGroup(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a specific API document version.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAPIDocumentVersion(
        string $semver,
        string $namespace,
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteAPIDocumentVersion(
            $semver,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List all API documents across every namespace the caller can access.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<APIDocument>
     *
     * @throws APIException
     */
    public function listAllAPIDocuments(RequestOptions|array|null $requestOptions = null): array
    {
        // @phpstan-ignore-next-line argument.type
        $response =
            $this->raw->listAllAPIDocuments(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List API documents in a namespace.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<APIDocument>
     *
     * @throws APIException
     */
    public function listAPIDocuments(
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): array {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listAPIDocuments(
            $namespace,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get metadata (uid, content shas, version sha, tags) for a specific API document version.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listAPIDocumentVersionMetadata(
        string $semver,
        string $namespace,
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedDocVersion {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listAPIDocumentVersionMetadata(
            $semver,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a specific API document version.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveAPIDocumentVersion(
        string $semver,
        string $namespace,
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): string {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveAPIDocumentVersion(
            $semver,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Update metadata for an API document.
     *
     * @param string $slug Path param
     * @param string $namespace Path param
     * @param string $description Body param
     * @param bool $isPrivate Body param
     * @param string $ruleset Body param
     * @param string $title Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateAPIDocument(
        string $slug,
        string $namespace,
        ?string $description = null,
        ?bool $isPrivate = null,
        ?string $ruleset = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'description' => $description,
            'isPrivate' => $isPrivate,
            'ruleset' => $ruleset,
            'title' => $title,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateAPIDocument(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Update the registry file content for an API document version.
     *
     * @param string $semver Path param
     * @param string $namespace Path param
     * @param string $slug Path param
     * @param string $document Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateAPIDocumentVersion(
        string $semver,
        string $namespace,
        string $slug,
        string $document,
        RequestOptions|array|null $requestOptions = null,
    ): RegistryUpdateAPIDocumentVersionResponse {
        $params = Util::removeNulls([
            'namespace' => $namespace,
            'slug' => $slug,
            'document' => $document,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateAPIDocumentVersion(
            $semver,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
