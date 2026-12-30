<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Sdk;
use ScalarSdk\Sdks\SdkBuildResponse;
use ScalarSdk\Sdks\SdkCreateParams\Language;
use ScalarSdk\Sdks\SdkListResponse;
use ScalarSdk\ServiceContracts\SdksContract;
use ScalarSdk\Services\Sdks\RepositoriesService;
use ScalarSdk\Services\Sdks\VersionsService;
use ScalarSdk\UID;

/**
 * SDKs.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class SdksService implements SdksContract
{
    /**
     * @api
     */
    public SdksRawService $raw;

    /**
     * @api
     */
    public VersionsService $versions;

    /**
     * @api
     */
    public RepositoriesService $repositories;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new SdksRawService($client);
        $this->versions = new VersionsService($client);
        $this->repositories = new RepositoriesService($client);
    }

    /**
     * @api
     *
     * Create an SDK from an existing API document on the team. Its current version must have content. Send languages or a config declaring targets; omit languages to derive them from config. SDK and target counts must fit the team plan. Config is a JSON string.
     *
     * @param list<Language|value-of<Language>> $languages Languages to create. Defaults to the targets declared by config.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $apiUID,
        ?string $className = null,
        ?string $config = null,
        ?array $languages = null,
        ?string $slug = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): UID {
        $params = Util::removeNulls([
            'apiUID' => $apiUID,
            'className' => $className,
            'config' => $config,
            'languages' => $languages,
            'slug' => $slug,
            'title' => $title,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a single SDK by its uid. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): Sdk {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($uid, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update SDK metadata, its linked API, or its JSON-string config. Targets using native GitHub delivery need separate repositories; delivery writes each package at the repository root. Sharing a repository across language targets in this SDK and using reserved promote branches are rejected before config saves. A `config` replaces the whole saved one, so send it complete: a language sent without its `destinations`, `promotion` and `publish` is unlinked from its repository, takes the team's policy for production and is no longer published.
     *
     * @param mixed $apiVersion Removed. A request that carries it is refused with a 400.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $uid,
        ?string $apiUID = null,
        mixed $apiVersion = null,
        ?string $config = null,
        ?bool $isPrivate = null,
        ?string $slug = null,
        ?string $title = null,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls([
            'apiUID' => $apiUID,
            'apiVersion' => $apiVersion,
            'config' => $config,
            'isPrivate' => $isPrivate,
            'slug' => $slug,
            'title' => $title,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update(
            $uid,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List the SDKs on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one. `namespace` and `slug` narrow the list to the SDKs that have them. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.
     *
     * @param string $cursor the `nextCursor` of the previous page, to continue after it
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        ?int $limit = null,
        ?string $namespace = null,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): SdkListResponse {
        $params = Util::removeNulls([
            'cursor' => $cursor,
            'limit' => $limit,
            'namespace' => $namespace,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete an SDK and every version it holds.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($uid, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Start a build with the SDK's saved config, or with the `config` sent. Every input is optional: `version` is the version of the linked API description to build (default: its latest version), `customCodeRef` the branch, tag or commit each language merges as custom code (default: each language's `scalar-next` branch), `languages` the languages to build (default: every language the config declares), and `config` a JSON-string config to build once in place of the saved one, without saving it. Git destinations in a sent `config` are ignored: each language keeps the one in the saved config, if any. A language the SDK does not have yet is not built from a sent `config`: add it to the saved config with `updateSdk` first. A successful build of a sent `config` ships like any other: for each language the saved config declares it becomes the version's active build, and unless that language's policy is `manual` (its saved `promotion`, else the team's policy for production) it can also become the current build and sync to the linked repository. An SDK whose config comes from a linked git repository refuses `config` with a 403. The response names the version built and `buildUid`, the build's uid in the SDK's history. A 503 means the custom code could not be read from GitHub and nothing was built; try again.
     *
     * @param list<\ScalarSdk\Sdks\SdkBuildParams\Language|value-of<\ScalarSdk\Sdks\SdkBuildParams\Language>> $languages
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function build(
        string $uid,
        ?string $config = null,
        ?string $customCodeRef = null,
        ?array $languages = null,
        ?string $version = null,
        RequestOptions|array|null $requestOptions = null,
    ): SdkBuildResponse {
        $params = Util::removeNulls([
            'config' => $config,
            'customCodeRef' => $customCodeRef,
            'languages' => $languages,
            'version' => $version,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->build(
            $uid,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
