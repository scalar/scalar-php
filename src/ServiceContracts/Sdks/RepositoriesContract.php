<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts\Sdks;

use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Language;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Promotion;
use ScalarSdk\Sdks\Repositories\RepositoryLinkResponse;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Access;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\AuthMethod;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface RepositoriesContract
{
    /**
     * @api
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
    ): RepositoryLinkResponse;

    /**
     * @api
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
    ): null;

    /**
     * @api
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
    ): null;
}
