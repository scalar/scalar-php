<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Language;
use ScalarSdk\Sdks\Repositories\RepositoryLinkParams\Promotion;

/**
 * Link an existing language target to a GitHub repository accessible through the Scalar GitHub App. Requires team edit permission and a paid SDK automation plan. Native delivery writes at the repository root; use a separate repository for each target. Directory fields are unsupported. Linking can immediately sync the current build under an automatic policy; pass promotion: manual to hold it back. If GitHub access is missing, connect GitHub and grant the App access in Scalar Dashboard before retrying.
 *
 * @see ScalarSdk\Services\Sdks\RepositoriesService::link()
 *
 * @phpstan-type RepositoryLinkParamsShape = array{
 *   language: Language|value-of<Language>,
 *   repositoryID: int,
 *   baseBranch?: string|null,
 *   prereleaseType?: string|null,
 *   promotion?: null|Promotion|value-of<Promotion>,
 * }
 */
final class RepositoryLinkParams implements BaseModel
{
    /** @use SdkModel<RepositoryLinkParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var value-of<Language> $language */
    #[Required(enum: Language::class)]
    public string $language;

    #[Required('repositoryId')]
    public int $repositoryID;

    /**
     * Release promote branch, which cannot be a platform-managed one such as scalar-next or scalar-generated; omit to keep the branch the config declares, or `main` when it declares none or a platform-managed one.
     */
    #[Optional]
    public ?string $baseBranch;

    #[Optional]
    public ?string $prereleaseType;

    /**
     * Controls when a build becomes current and syncs to GitHub. The target follows the team's production policy unless it sets its own; a value equal to the team's is not stored. Omit to keep the current setting.
     *
     * @var value-of<Promotion>|null $promotion
     */
    #[Optional(enum: Promotion::class)]
    public ?string $promotion;

    /**
     * `new RepositoryLinkParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryLinkParams::with(language: ..., repositoryID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryLinkParams)->withLanguage(...)->withRepositoryID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Language|value-of<Language> $language
     * @param Promotion|value-of<Promotion>|null $promotion
     */
    public static function with(
        Language|string $language,
        int $repositoryID,
        ?string $baseBranch = null,
        ?string $prereleaseType = null,
        Promotion|string|null $promotion = null,
    ): self {
        $self = new self();

        $self['language'] = $language;
        $self['repositoryID'] = $repositoryID;

        null !== $baseBranch && ($self['baseBranch'] = $baseBranch);
        null !== $prereleaseType && ($self['prereleaseType'] = $prereleaseType);
        null !== $promotion && ($self['promotion'] = $promotion);

        return $self;
    }

    /**
     * @param Language|value-of<Language> $language
     */
    public function withLanguage(Language|string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    public function withRepositoryID(int $repositoryID): self
    {
        $self = clone $this;
        $self['repositoryID'] = $repositoryID;

        return $self;
    }

    /**
     * Release promote branch, which cannot be a platform-managed one such as scalar-next or scalar-generated; omit to keep the branch the config declares, or `main` when it declares none or a platform-managed one.
     */
    public function withBaseBranch(string $baseBranch): self
    {
        $self = clone $this;
        $self['baseBranch'] = $baseBranch;

        return $self;
    }

    public function withPrereleaseType(string $prereleaseType): self
    {
        $self = clone $this;
        $self['prereleaseType'] = $prereleaseType;

        return $self;
    }

    /**
     * Controls when a build becomes current and syncs to GitHub. The target follows the team's production policy unless it sets its own; a value equal to the team's is not stored. Omit to keep the current setting.
     *
     * @param Promotion|value-of<Promotion> $promotion
     */
    public function withPromotion(Promotion|string $promotion): self
    {
        $self = clone $this;
        $self['promotion'] = $promotion;

        return $self;
    }
}
