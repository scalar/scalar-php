<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Sdk;
use ScalarSdk\Sdks\SdkBuildParams;
use ScalarSdk\Sdks\SdkBuildResponse;
use ScalarSdk\Sdks\SdkCreateParams;
use ScalarSdk\Sdks\SdkCreateParams\Language;
use ScalarSdk\Sdks\SdkListParams;
use ScalarSdk\Sdks\SdkListResponse;
use ScalarSdk\Sdks\SdkUpdateParams;
use ScalarSdk\ServiceContracts\SdksRawContract;
use ScalarSdk\UID;

/**
 * SDKs.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class SdksRawService implements SdksRawContract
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
     * Create an SDK from an existing API document on the team. Its current version must have content. Send languages or a config declaring targets; omit languages to derive them from config. SDK and target counts must fit the team plan. Config is a JSON string.
     *
     * @param array{
     *   apiUID: string,
     *   className?: string,
     *   config?: string,
     *   languages?: list<Language|value-of<Language>>,
     *   slug?: string,
     *   title?: string,
     * }|SdkCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function create(
        array|SdkCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SdkCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/sdks',
            body: (object) $parsed,
            options: $options,
            convert: UID::class,
        );
    }

    /**
     * @api
     *
     * Get a single SDK by its uid. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Sdk>
     *
     * @throws APIException
     */
    public function retrieve(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sdks/%1$s', $uid],
            options: $requestOptions,
            convert: Sdk::class,
        );
    }

    /**
     * @api
     *
     * Update SDK metadata, its linked API, or its JSON-string config. Targets using native GitHub delivery need separate repositories; delivery writes each package at the repository root. Sharing a repository across language targets in this SDK and using reserved promote branches are rejected before config saves. A `config` replaces the whole saved one, so send it complete: a language sent without its `destinations`, `promotion` and `publish` is unlinked from its repository, takes the team's policy for production and is no longer published.
     *
     * @param array{
     *   apiUID?: string|null,
     *   apiVersion?: mixed,
     *   config?: string,
     *   isPrivate?: bool,
     *   slug?: string,
     *   title?: string,
     * }|SdkUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function update(
        string $uid,
        array|SdkUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SdkUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/sdks/%1$s', $uid],
            body: (object) $parsed,
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * List the SDKs on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one. `namespace` and `slug` narrow the list to the SDKs that have them. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.
     *
     * @param array{
     *   cursor?: string, limit?: int, namespace?: string, slug?: string
     * }|SdkListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SdkListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|SdkListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SdkListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/sdks',
            query: $parsed,
            options: $options,
            convert: SdkListResponse::class,
        );
    }

    /**
     * @api
     *
     * Delete an SDK and every version it holds.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function delete(
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/sdks/%1$s', $uid],
            options: $requestOptions,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * Start a build with the SDK's saved config, or with the `config` sent. Every input is optional: `version` is the version of the linked API description to build (default: its latest version), `customCodeRef` the branch, tag or commit each language merges as custom code (default: each language's `scalar-next` branch), `languages` the languages to build (default: every language the config declares), and `config` a JSON-string config to build once in place of the saved one, without saving it. Git destinations in a sent `config` are ignored: each language keeps the one in the saved config, if any. A language the SDK does not have yet is not built from a sent `config`: add it to the saved config with `updateSdk` first. A successful build of a sent `config` ships like any other: for each language the saved config declares it becomes the version's active build, and unless that language's policy is `manual` (its saved `promotion`, else the team's policy for production) it can also become the current build and sync to the linked repository. An SDK whose config comes from a linked git repository refuses `config` with a 403. The response names the version built and `buildUid`, the build's uid in the SDK's history. A 503 means the custom code could not be read from GitHub and nothing was built; try again.
     *
     * @param array{
     *   config?: string,
     *   customCodeRef?: string,
     *   languages?: list<\ScalarSdk\Sdks\SdkBuildParams\Language|value-of<\ScalarSdk\Sdks\SdkBuildParams\Language>>,
     *   version?: string,
     * }|SdkBuildParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SdkBuildResponse>
     *
     * @throws APIException
     */
    public function build(
        string $uid,
        array|SdkBuildParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SdkBuildParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/sdks/%1$s/build', $uid],
            body: (object) $parsed,
            options: $options,
            convert: SdkBuildResponse::class,
        );
    }
}
