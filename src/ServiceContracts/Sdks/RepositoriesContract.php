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
    ): RepositoryLinkResponse;

    /**
     * @api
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
    ): mixed;

    /**
     * @api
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
    ): mixed;
}
