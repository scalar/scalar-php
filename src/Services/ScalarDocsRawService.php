<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ScalarDocs\DocsProject;
use ScalarSdk\ScalarDocs\GithubProject;
use ScalarSdk\ScalarDocs\ScalarDocCreateGuideParams;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\BitbucketRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GithubRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GitlabRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\Provider;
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
use ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams\Promotion;
use ScalarSdk\ServiceContracts\ScalarDocsRawContract;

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
final class ScalarDocsRawService implements ScalarDocsRawContract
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
     * Create a guide project.
     *
     * @param array{
     *   allowedDomains: list<string>,
     *   allowedUsers: list<string>,
     *   isPrivate: bool,
     *   name: string,
     *   slug?: string,
     * }|ScalarDocCreateGuideParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocNewGuideResponse>
     *
     * @throws APIException
     */
    public function createGuide(
        array|ScalarDocCreateGuideParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScalarDocCreateGuideParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/guides',
            body: (object) $parsed,
            options: $options,
            convert: ScalarDocNewGuideResponse::class,
        );
    }

    /**
     * @api
     *
     * Create a docs project. Omit `provider` to have Scalar host the repository.
     *
     * @param array{
     *   name: string,
     *   provider: Provider|value-of<Provider>,
     *   bitbucketRepository?: BitbucketRepository|BitbucketRepositoryShape,
     *   blank?: bool,
     *   githubRepository?: GithubRepository|GithubRepositoryShape,
     *   gitlabRepository?: GitlabRepository|GitlabRepositoryShape,
     *   isPrivate?: bool,
     *   slug?: string,
     * }|ScalarDocCreateProjectParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DocsProject>
     *
     * @throws APIException
     */
    public function createProject(
        array|ScalarDocCreateProjectParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScalarDocCreateProjectParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/docs',
            body: (object) $parsed,
            options: $options,
            convert: DocsProject::class,
        );
    }

    /**
     * @api
     *
     * Delete a docs project, its deploys, its publish records and its cached builds.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function deleteProject(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/docs/%1$s', $slug],
            options: $requestOptions,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * List all guide projects.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<GithubProject>>
     *
     * @throws APIException
     */
    public function listGuides(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/guides',
            options: $requestOptions,
            convert: new ListOf(GithubProject::class),
        );
    }

    /**
     * @api
     *
     * Read `scalar.config.json` straight from the project repository, without cloning it. `baseToken` is the compare-and-swap handle for a later write.
     *
     * @param array{ref?: string}|ScalarDocListProjectConfigParams $params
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
    ): BaseResponse {
        [$parsed, $options] = ScalarDocListProjectConfigParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/docs/%1$s/config', $slug],
            query: $parsed,
            options: $options,
            convert: ScalarDocListProjectConfigResponse::class,
        );
    }

    /**
     * @api
     *
     * The domains the project serves on — the Scalar-hosted one and the custom one, when set.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/docs/%1$s/domain', $slug],
            options: $requestOptions,
            convert: ScalarDocListProjectDomainResponse::class,
        );
    }

    /**
     * @api
     *
     * Whether the project custom domain points at Scalar yet. `expected` is the CNAME record to create; `found` is what resolves today. A project with no custom domain reports `verified` with no expected record, because Scalar serves its own subdomain directly.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/docs/%1$s/domain/status', $slug],
            options: $requestOptions,
            convert: ScalarDocListProjectDomainStatusResponse::class,
        );
    }

    /**
     * @api
     *
     * List the docs projects on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one.
     *
     * @param array{cursor?: string, limit?: int}|ScalarDocListProjectsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ScalarDocListProjectsResponse>
     *
     * @throws APIException
     */
    public function listProjects(
        array|ScalarDocListProjectsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScalarDocListProjectsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/docs',
            query: $parsed,
            options: $options,
            convert: ScalarDocListProjectsResponse::class,
        );
    }

    /**
     * @api
     *
     * Start a new publish process.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/guides/%1$s/publish', $slug],
            options: $requestOptions,
            convert: ScalarDocPublishGuideResponse::class,
        );
    }

    /**
     * @api
     *
     * Start a build and deploy of the tracked branch, of `commitSha`, or of the archive uploaded as `uploadUid`. The returned `publishUid` identifies the publish record.
     *
     * @param array{
     *   commitSha?: CommitShaShape,
     *   configPath?: string,
     *   preview?: bool,
     *   uploadUID?: string,
     * }|ScalarDocPublishProjectParams $params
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
    ): BaseResponse {
        [$parsed, $options] = ScalarDocPublishProjectParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/docs/%1$s/publish', $slug],
            body: (object) $parsed,
            options: $options,
            convert: ScalarDocPublishProjectResponse::class,
        );
    }

    /**
     * @api
     *
     * Get a single docs project by its slug.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/docs/%1$s', $slug],
            options: $requestOptions,
            convert: DocsProject::class,
        );
    }

    /**
     * @api
     *
     * Update project settings. Set `isPrivate` with `accessGroups` to put the site behind a login.
     *
     * @param array{
     *   accessGroups?: list<string>,
     *   activeThemeID?: string,
     *   agentEnabled?: bool,
     *   analyticsEnabled?: bool,
     *   isPrivate?: bool,
     *   loginPortalUID?: LoginPortalUIDShape,
     *   name?: string,
     *   promotion?: Promotion|value-of<Promotion>,
     * }|ScalarDocUpdateProjectParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function updateProject(
        string $slug,
        array|ScalarDocUpdateProjectParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ScalarDocUpdateProjectParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/docs/%1$s', $slug],
            body: (object) $parsed,
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * Commit `scalar.config.json` straight to the project repository. Pass the `baseToken` from the read this edit was based on; a conflict means the file moved underneath it.
     *
     * @param array{
     *   content: string,
     *   baseToken?: string,
     *   message?: string,
     *   path?: string,
     *   ref?: string,
     * }|ScalarDocUpdateProjectConfigParams $params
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
    ): BaseResponse {
        [$parsed, $options] = ScalarDocUpdateProjectConfigParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['v1/docs/%1$s/config', $slug],
            body: (object) $parsed,
            options: $options,
            convert: ScalarDocUpdateProjectConfigResponse::class,
        );
    }
}
