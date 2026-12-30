<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ScalarDocs\DocsProject;
use ScalarSdk\ScalarDocs\GithubProject;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\BitbucketRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GithubRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GitlabRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\Provider;
use ScalarSdk\ScalarDocs\ScalarDocListProjectConfigResponse;
use ScalarSdk\ScalarDocs\ScalarDocListProjectDomainResponse;
use ScalarSdk\ScalarDocs\ScalarDocListProjectDomainStatusResponse;
use ScalarSdk\ScalarDocs\ScalarDocListProjectsResponse;
use ScalarSdk\ScalarDocs\ScalarDocNewGuideResponse;
use ScalarSdk\ScalarDocs\ScalarDocPublishGuideResponse;
use ScalarSdk\ScalarDocs\ScalarDocPublishProjectResponse;
use ScalarSdk\ScalarDocs\ScalarDocUpdateProjectConfigResponse;
use ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams\Promotion;

/**
 * @phpstan-import-type BitbucketRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\BitbucketRepository
 * @phpstan-import-type GithubRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GithubRepository
 * @phpstan-import-type GitlabRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GitlabRepository
 * @phpstan-import-type CommitShaShape from \ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams\CommitSha
 * @phpstan-import-type LoginPortalUIDShape from \ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams\LoginPortalUID
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface ScalarDocsContract
{
    /**
     * @api
     *
     * @param list<string> $allowedDomains
     * @param list<string> $allowedUsers
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createGuide(
        array $allowedDomains,
        array $allowedUsers,
        bool $isPrivate,
        string $name,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocNewGuideResponse;

    /**
     * @api
     *
     * @param Provider|value-of<Provider> $provider
     * @param BitbucketRepository|BitbucketRepositoryShape $bitbucketRepository
     * @param GithubRepository|GithubRepositoryShape $githubRepository
     * @param GitlabRepository|GitlabRepositoryShape $gitlabRepository
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createProject(
        string $name,
        Provider|string $provider,
        BitbucketRepository|array|null $bitbucketRepository = null,
        ?bool $blank = null,
        GithubRepository|array|null $githubRepository = null,
        GitlabRepository|array|null $gitlabRepository = null,
        ?bool $isPrivate = null,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): DocsProject;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteProject(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): null;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<GithubProject>
     *
     * @throws APIException
     */
    public function listGuides(RequestOptions|array|null $requestOptions = null): array;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProjectConfig(
        string $slug,
        ?string $ref = null,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocListProjectConfigResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProjectDomain(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocListProjectDomainResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProjectDomainStatus(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocListProjectDomainStatusResponse;

    /**
     * @api
     *
     * @param string $cursor the `nextCursor` of the previous page, to continue after it
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProjects(
        ?string $cursor = null,
        ?int $limit = null,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocListProjectsResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function publishGuide(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocPublishGuideResponse;

    /**
     * @api
     *
     * @param CommitShaShape $commitSha
     * @param string $configPath The config file to build from, relative to the root of the repository or of the archive. For a repository it defaults to the path saved in the project's settings, otherwise to `scalar.config.json`.
     * @param string $uploadUID Build the archive of an upload from `createDocsUpload` instead of the repository. An upload is published once, and sending the same request again returns the same publish, unless it failed or was cancelled. To publish again, open a new upload. When Scalar hosts the repository, a production publish also replaces the content of the tracked branch with the archive, and a preview leaves the branch alone. Not together with `commitSha`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function publishProject(
        string $slug,
        ?string $commitSha = null,
        ?string $configPath = null,
        ?bool $preview = null,
        ?string $uploadUID = null,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocPublishProjectResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveProject(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): DocsProject;

    /**
     * @api
     *
     * @param list<string> $accessGroups
     * @param LoginPortalUIDShape $loginPortalUID
     * @param Promotion|value-of<Promotion> $promotion When a build a dependency caused goes live: `automatic` on its own, `manual` when `rollbackDocsPublish` sets it live. A value equal to the team's policy for production is not stored, so the project keeps following the team.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateProject(
        string $slug,
        ?array $accessGroups = null,
        ?string $activeThemeID = null,
        ?bool $agentEnabled = null,
        ?bool $analyticsEnabled = null,
        ?bool $isPrivate = null,
        ?string $loginPortalUID = null,
        ?string $name = null,
        Promotion|string|null $promotion = null,
        RequestOptions|array|null $requestOptions = null,
    ): null;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateProjectConfig(
        string $slug,
        string $content,
        ?string $baseToken = null,
        ?string $message = null,
        ?string $path = null,
        ?string $ref = null,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocUpdateProjectConfigResponse;
}
