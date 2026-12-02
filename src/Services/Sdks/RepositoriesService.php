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
     * Link an existing language target to a GitHub repository accessible through the Scalar GitHub App. Requires team edit permission and a paid SDK automation plan. Native delivery writes at the repository root; use a separate repository for each target. Directory fields are unsupported. Linking can immediately sync the current build under automatic promotion; pass promotion: manual to hold it back. If GitHub access is missing, connect GitHub and grant the App access in Scalar Dashboard before retrying.
     *
     * @param string $baseBranch Release promote branch. Platform-managed branches such as scalar-next and scalar-generated are reserved.
     * @param Language|value-of<Language> $language
     * @param Promotion|value-of<Promotion> $promotion Controls when a build becomes current and syncs to GitHub. Omit to preserve the saved policy.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function link(
        string $uid,
        string $baseBranch,
        Language|string $language,
        int $repositoryID,
        ?string $prereleaseType = null,
        Promotion|string|null $promotion = null,
        RequestOptions|array|null $requestOptions = null,
    ): RepositoryLinkResponse {
        $params = Util::removeNulls([
            'baseBranch' => $baseBranch,
            'language' => $language,
            'repositoryID' => $repositoryID,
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
     * @param \ScalarSdk\Language|value-of<\ScalarSdk\Language> $language
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function unlink(
        \ScalarSdk\Language|string $language,
        string $uid,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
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
     * @param \ScalarSdk\Language|value-of<\ScalarSdk\Language> $language Path param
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
        \ScalarSdk\Language|string $language,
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
    ): mixed {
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
