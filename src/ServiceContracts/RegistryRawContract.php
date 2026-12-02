<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Contracts\BaseResponse;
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

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface RegistryRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|RegistryCreateAPIDocumentParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|RegistryCreateAPIDocumentAccessGroupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function createAPIDocumentAccessGroup(
        string $slug,
        array|RegistryCreateAPIDocumentAccessGroupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|RegistryCreateAPIDocumentVersionParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|RegistryDeleteAPIDocumentParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAPIDocument(
        string $slug,
        array|RegistryDeleteAPIDocumentParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|RegistryDeleteAPIDocumentAccessGroupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAPIDocumentAccessGroup(
        string $slug,
        array|RegistryDeleteAPIDocumentAccessGroupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|RegistryDeleteAPIDocumentVersionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteAPIDocumentVersion(
        string $semver,
        array|RegistryDeleteAPIDocumentVersionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<APIDocument>>
     *
     * @throws APIException
     */
    public function listAllAPIDocuments(RequestOptions|array|null $requestOptions = null): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|RegistryListAPIDocumentVersionMetadataParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|RegistryRetrieveAPIDocumentVersionParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|RegistryUpdateAPIDocumentParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function updateAPIDocument(
        string $slug,
        array|RegistryUpdateAPIDocumentParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $semver Path param
     * @param array<string,mixed>|RegistryUpdateAPIDocumentVersionParams $params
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
    ): BaseResponse;
}
