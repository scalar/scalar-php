<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\ManagedDocVersion;
use ScalarSdk\Registry\APIDocument;
use ScalarSdk\Registry\RegistryNewAPIDocumentResponse;
use ScalarSdk\Registry\RegistryUpdateAPIDocumentVersionResponse;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface RegistryContract
{
    /**
     * @api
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
    ): RegistryNewAPIDocumentResponse;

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
    public function createAPIDocumentAccessGroup(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): null;

    /**
     * @api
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
    ): ManagedDocVersion;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteAPIDocument(
        string $slug,
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): null;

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
    public function deleteAPIDocumentAccessGroup(
        string $slug,
        string $namespace,
        string $accessGroupSlug,
        RequestOptions|array|null $requestOptions = null,
    ): null;

    /**
     * @api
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
    ): null;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<APIDocument>
     *
     * @throws APIException
     */
    public function listAllAPIDocuments(RequestOptions|array|null $requestOptions = null): array;

    /**
     * @api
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
    ): array;

    /**
     * @api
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
    ): ManagedDocVersion;

    /**
     * @api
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
    ): string;

    /**
     * @api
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
    ): null;

    /**
     * @api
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
    ): RegistryUpdateAPIDocumentVersionResponse;
}
