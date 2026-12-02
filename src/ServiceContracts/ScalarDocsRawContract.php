<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ScalarDocs\DocsProject;
use ScalarSdk\ScalarDocs\GithubProject;
use ScalarSdk\ScalarDocs\ScalarDocCreateGuideParams;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams;
use ScalarSdk\ScalarDocs\ScalarDocListProjectConfigParams;
use ScalarSdk\ScalarDocs\ScalarDocListProjectConfigResponse;
use ScalarSdk\ScalarDocs\ScalarDocListProjectDomainResponse;
use ScalarSdk\ScalarDocs\ScalarDocListProjectDomainStatusResponse;
use ScalarSdk\ScalarDocs\ScalarDocListProjectsParams;
use ScalarSdk\ScalarDocs\ScalarDocListProjectsResponse;
use ScalarSdk\ScalarDocs\ScalarDocNewGuideResponse;
use ScalarSdk\ScalarDocs\ScalarDocPublishGuideResponse;
use ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams;
use ScalarSdk\ScalarDocs\ScalarDocPublishProjectResponse;
use ScalarSdk\ScalarDocs\ScalarDocUpdateProjectConfigParams;
use ScalarSdk\ScalarDocs\ScalarDocUpdateProjectConfigResponse;
use ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface ScalarDocsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|ScalarDocCreateGuideParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocNewGuideResponse>
     *
     * @throws APIException
     */
    public function createGuide(
        array|ScalarDocCreateGuideParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ScalarDocCreateProjectParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DocsProject>
     *
     * @throws APIException
     */
    public function createProject(
        array|ScalarDocCreateProjectParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteProject(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<GithubProject>>
     *
     * @throws APIException
     */
    public function listGuides(RequestOptions|array|null $requestOptions = null): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ScalarDocListProjectConfigParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocListProjectConfigResponse>
     *
     * @throws APIException
     */
    public function listProjectConfig(
        string $slug,
        array|ScalarDocListProjectConfigParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocListProjectDomainResponse>
     *
     * @throws APIException
     */
    public function listProjectDomain(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocListProjectDomainStatusResponse>
     *
     * @throws APIException
     */
    public function listProjectDomainStatus(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ScalarDocListProjectsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocListProjectsResponse>
     *
     * @throws APIException
     */
    public function listProjects(
        array|ScalarDocListProjectsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocPublishGuideResponse>
     *
     * @throws APIException
     */
    public function publishGuide(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ScalarDocPublishProjectParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocPublishProjectResponse>
     *
     * @throws APIException
     */
    public function publishProject(
        string $slug,
        array|ScalarDocPublishProjectParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DocsProject>
     *
     * @throws APIException
     */
    public function retrieveProject(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ScalarDocUpdateProjectParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function updateProject(
        string $slug,
        array|ScalarDocUpdateProjectParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ScalarDocUpdateProjectConfigParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocUpdateProjectConfigResponse>
     *
     * @throws APIException
     */
    public function updateProjectConfig(
        string $slug,
        array|ScalarDocUpdateProjectConfigParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
