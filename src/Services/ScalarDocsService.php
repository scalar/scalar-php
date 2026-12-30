<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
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
use ScalarSdk\ServiceContracts\ScalarDocsContract;

/**
 * Scalar Docs.
 *
 * @phpstan-import-type BitbucketRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\BitbucketRepository
 * @phpstan-import-type GithubRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GithubRepository
 * @phpstan-import-type GitlabRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GitlabRepository
 * @phpstan-import-type CommitShaShape from \ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams\CommitSha
 * @phpstan-import-type LoginPortalUIDShape from \ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams\LoginPortalUID
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class ScalarDocsService implements ScalarDocsContract
{
    /**
     * @api
     */
    public ScalarDocsRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new ScalarDocsRawService($client);
    }

    /**
     * @api
     *
     * Create a guide project.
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
    ): ScalarDocNewGuideResponse {
        $params = Util::removeNulls([
            'allowedDomains' => $allowedDomains,
            'allowedUsers' => $allowedUsers,
            'isPrivate' => $isPrivate,
            'name' => $name,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createGuide(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Create a docs project. Omit `provider` to have Scalar host the repository.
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
    ): DocsProject {
        $params = Util::removeNulls([
            'name' => $name,
            'provider' => $provider,
            'bitbucketRepository' => $bitbucketRepository,
            'blank' => $blank,
            'githubRepository' => $githubRepository,
            'gitlabRepository' => $gitlabRepository,
            'isPrivate' => $isPrivate,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->createProject(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a docs project, its deploys, its publish records and its cached builds.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function deleteProject(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deleteProject(
            $slug,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List all guide projects.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<GithubProject>
     *
     * @throws APIException
     */
    public function listGuides(RequestOptions|array|null $requestOptions = null): array
    {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listGuides(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Read `scalar.config.json` straight from the project repository, without cloning it. `baseToken` is the compare-and-swap handle for a later write.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProjectConfig(
        string $slug,
        ?string $ref = null,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocListProjectConfigResponse {
        $params = Util::removeNulls(['ref' => $ref]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listProjectConfig(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * The domains the project serves on — the Scalar-hosted one and the custom one, when set.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProjectDomain(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocListProjectDomainResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listProjectDomain(
            $slug,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Whether the project custom domain points at Scalar yet. `expected` is the CNAME record to create; `found` is what resolves today. A project with no custom domain reports `verified` with no expected record, because Scalar serves its own subdomain directly.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listProjectDomainStatus(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocListProjectDomainStatusResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listProjectDomainStatus(
            $slug,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List the docs projects on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one.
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
    ): ScalarDocListProjectsResponse {
        $params = Util::removeNulls(['cursor' => $cursor, 'limit' => $limit]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listProjects(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Start a new publish process.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function publishGuide(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): ScalarDocPublishGuideResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->publishGuide(
            $slug,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Start a build and deploy of the tracked branch, of `commitSha`, or of the archive uploaded as `uploadUid`. The returned `publishUid` identifies the publish record.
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
    ): ScalarDocPublishProjectResponse {
        $params = Util::removeNulls([
            'commitSha' => $commitSha,
            'configPath' => $configPath,
            'preview' => $preview,
            'uploadUID' => $uploadUID,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->publishProject(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a single docs project by its slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveProject(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): DocsProject {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveProject(
            $slug,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Update project settings. Set `isPrivate` with `accessGroups` to put the site behind a login.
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
    ): null {
        $params = Util::removeNulls([
            'accessGroups' => $accessGroups,
            'activeThemeID' => $activeThemeID,
            'agentEnabled' => $agentEnabled,
            'analyticsEnabled' => $analyticsEnabled,
            'isPrivate' => $isPrivate,
            'loginPortalUID' => $loginPortalUID,
            'name' => $name,
            'promotion' => $promotion,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateProject(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Commit `scalar.config.json` straight to the project repository. Pass the `baseToken` from the read this edit was based on; a conflict means the file moved underneath it.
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
    ): ScalarDocUpdateProjectConfigResponse {
        $params = Util::removeNulls([
            'content' => $content,
            'baseToken' => $baseToken,
            'message' => $message,
            'path' => $path,
            'ref' => $ref,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updateProjectConfig(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
