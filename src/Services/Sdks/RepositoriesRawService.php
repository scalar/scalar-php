<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Sdks;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Language;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Promotion;
use ScalarSdk\Sdks\Repositories\RepositoryLinkResponse;
use ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Access;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\AuthMethod;
use ScalarSdk\ServiceContracts\Sdks\RepositoriesRawContract;

/**
 * SDKs.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class RepositoriesRawService implements RepositoriesRawContract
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
     * Link an existing language target to a GitHub repository accessible through the Scalar GitHub App. Requires team edit permission and a paid SDK automation plan. Native delivery writes at the repository root; use a separate repository for each target. Directory fields are unsupported. Linking can immediately sync the current build under an automatic policy; pass promotion: manual to hold it back. If GitHub access is missing, connect GitHub and grant the App access in Scalar Dashboard before retrying.
     *
     * @param array{
     *   language: Language|value-of<Language>,
     *   repositoryID: int,
     *   baseBranch?: string,
     *   prereleaseType?: string,
     *   promotion?: Promotion|value-of<Promotion>,
     * }|RepositoryLinkParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<RepositoryLinkResponse>
     *
     * @throws APIException
     */
    public function link(
        string $uid,
        array|RepositoryLinkParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RepositoryLinkParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/sdks/%1$s/repositories', $uid],
            body: (object) $parsed,
            options: $options,
            convert: RepositoryLinkResponse::class,
        );
    }

    /**
     * @api
     *
     * Unlink one language target from its repository.
     *
     * @param \ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams\Language|value-of<\ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams\Language> $language
     * @param array{uid: string}|RepositoryUnlinkParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function unlink(
        \ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams\Language|string $language,
        array|RepositoryUnlinkParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RepositoryUnlinkParams::parseRequest(
            $params,
            $requestOptions,
        );
        $uid = $parsed['uid'];
        unset($parsed['uid']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/sdks/%1$s/repositories/%2$s', $uid, $language],
            options: $options,
            convert: 'null',
        );
    }

    /**
     * @api
     *
     * Toggle publish-on-merge and the release settings for a linked target.
     *
     * @param \ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language|value-of<\ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language> $language Path param
     * @param array{
     *   uid: string,
     *   publishOnMerge: bool,
     *   access?: Access|value-of<Access>,
     *   artifactID?: string,
     *   authMethod?: AuthMethod|value-of<AuthMethod>,
     *   cask?: bool,
     *   registry?: string,
     *   replaceFormula?: bool,
     *   tag?: string,
     *   tapRepo?: string,
     * }|RepositoryUpdatePublishingParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<null>
     *
     * @throws APIException
     */
    public function updatePublishing(
        \ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language|string $language,
        array|RepositoryUpdatePublishingParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RepositoryUpdatePublishingParams::parseRequest(
            $params,
            $requestOptions,
        );
        $uid = $parsed['uid'];
        unset($parsed['uid']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/sdks/%1$s/repositories/%2$s/publishing',
                $uid,
                $language,
            ],
            body: (object) array_diff_key($parsed, array_flip(['uid'])),
            options: $options,
            convert: 'null',
        );
    }
}
