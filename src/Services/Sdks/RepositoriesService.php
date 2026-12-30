<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Sdks;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Language;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Promotion;
use ScalarSdk\Sdks\Repositories\RepositoryLinkResponse;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Access;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\AuthMethod;
use ScalarSdk\ServiceContracts\Sdks\RepositoriesContract;

/**
 * SDKs.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class RepositoriesService implements RepositoriesContract
{
    /**
     * @api
     */
    public RepositoriesRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new RepositoriesRawService($client);
    }

    /**
     * @api
     *
     * Link an existing language target to a GitHub repository accessible through the Scalar GitHub App. Requires team edit permission and a paid SDK automation plan. Native delivery writes at the repository root; use a separate repository for each target. Directory fields are unsupported. Linking can immediately sync the current build under an automatic policy; pass promotion: manual to hold it back. If GitHub access is missing, connect GitHub and grant the App access in Scalar Dashboard before retrying.
     *
     * @param Language|value-of<Language> $language
     * @param string $baseBranch release promote branch, which cannot be a platform-managed one such as scalar-next or scalar-generated; omit to keep the branch the config declares, or `main` when it declares none or a platform-managed one
     * @param Promotion|value-of<Promotion> $promotion Controls when a build becomes current and syncs to GitHub. The target follows the team's production policy unless it sets its own; a value equal to the team's is not stored. Omit to keep the current setting.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function link(
        string $uid,
        Language|string $language,
        int $repositoryID,
        ?string $baseBranch = null,
        ?string $prereleaseType = null,
        Promotion|string|null $promotion = null,
        RequestOptions|array|null $requestOptions = null,
    ): RepositoryLinkResponse {
        $params = Util::removeNulls([
            'language' => $language,
            'repositoryID' => $repositoryID,
            'baseBranch' => $baseBranch,
            'prereleaseType' => $prereleaseType,
            'promotion' => $promotion,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->link(
            $uid,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Unlink one language target from its repository.
     *
     * @param \ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams\Language|value-of<\ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams\Language> $language
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function unlink(
        \ScalarSdk\Sdks\Repositories\RepositoryUnlinkParams\Language|string $language,
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls(['uid' => $uid]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->unlink(
            $language,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Toggle publish-on-merge and the release settings for a linked target.
     *
     * @param \ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language|value-of<\ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language> $language Path param
     * @param string $uid Path param
     * @param bool $publishOnMerge Body param
     * @param Access|value-of<Access> $access Body param
     * @param string $artifactID Body param
     * @param AuthMethod|value-of<AuthMethod> $authMethod Body param
     * @param bool $cask Body param
     * @param string $registry Body param
     * @param bool $replaceFormula Body param
     * @param string $tag Body param
     * @param string $tapRepo Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updatePublishing(
        \ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Language|string $language,
        string $uid,
        bool $publishOnMerge,
        Access|string|null $access = null,
        ?string $artifactID = null,
        AuthMethod|string|null $authMethod = null,
        ?bool $cask = null,
        ?string $registry = null,
        ?bool $replaceFormula = null,
        ?string $tag = null,
        ?string $tapRepo = null,
        RequestOptions|array|null $requestOptions = null,
    ): null {
        $params = Util::removeNulls([
            'uid' => $uid,
            'publishOnMerge' => $publishOnMerge,
            'access' => $access,
            'artifactID' => $artifactID,
            'authMethod' => $authMethod,
            'cask' => $cask,
            'registry' => $registry,
            'replaceFormula' => $replaceFormula,
            'tag' => $tag,
            'tapRepo' => $tapRepo,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->updatePublishing(
            $language,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
