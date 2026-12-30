<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams\Promotion;

/**
 * Update project settings. Set `isPrivate` with `accessGroups` to put the site behind a login.
 *
 * @see ScalarSdk\Services\ScalarDocsService::updateProject()
 *
 * @phpstan-import-type LoginPortalUIDVariants from \ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams\LoginPortalUID
 * @phpstan-import-type LoginPortalUIDShape from \ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams\LoginPortalUID
 *
 * @phpstan-type ScalarDocUpdateProjectParamsShape = array{
 *   accessGroups?: list<string>|null,
 *   activeThemeID?: string|null,
 *   agentEnabled?: bool|null,
 *   analyticsEnabled?: bool|null,
 *   isPrivate?: bool|null,
 *   loginPortalUID?: LoginPortalUIDShape|null,
 *   name?: string|null,
 *   promotion?: null|Promotion|value-of<Promotion>,
 * }
 */
final class ScalarDocUpdateProjectParams implements BaseModel
{
    /** @use SdkModel<ScalarDocUpdateProjectParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var list<string>|null $accessGroups */
    #[Optional(list: 'string')]
    public ?array $accessGroups;

    #[Optional('activeThemeId')]
    public ?string $activeThemeID;

    #[Optional]
    public ?bool $agentEnabled;

    #[Optional]
    public ?bool $analyticsEnabled;

    #[Optional]
    public ?bool $isPrivate;

    /** @var LoginPortalUIDVariants|null $loginPortalUID */
    #[Optional('loginPortalUid')]
    public ?string $loginPortalUID;

    #[Optional]
    public ?string $name;

    /**
     * When a build a dependency caused goes live: `automatic` on its own, `manual` when `rollbackDocsPublish` sets it live. A value equal to the team's policy for production is not stored, so the project keeps following the team.
     *
     * @var value-of<Promotion>|null $promotion
     */
    #[Optional(enum: Promotion::class)]
    public ?string $promotion;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $accessGroups
     * @param LoginPortalUIDShape|null $loginPortalUID
     * @param Promotion|value-of<Promotion>|null $promotion
     */
    public static function with(
        ?array $accessGroups = null,
        ?string $activeThemeID = null,
        ?bool $agentEnabled = null,
        ?bool $analyticsEnabled = null,
        ?bool $isPrivate = null,
        ?string $loginPortalUID = null,
        ?string $name = null,
        Promotion|string|null $promotion = null,
    ): self {
        $self = new self();

        null !== $accessGroups && ($self['accessGroups'] = $accessGroups);
        null !== $activeThemeID && ($self['activeThemeID'] = $activeThemeID);
        null !== $agentEnabled && ($self['agentEnabled'] = $agentEnabled);
        null !== $analyticsEnabled && ($self['analyticsEnabled'] =
            $analyticsEnabled);
        null !== $isPrivate && ($self['isPrivate'] = $isPrivate);
        null !== $loginPortalUID && ($self['loginPortalUID'] = $loginPortalUID);
        null !== $name && ($self['name'] = $name);
        null !== $promotion && ($self['promotion'] = $promotion);

        return $self;
    }

    /**
     * @param list<string> $accessGroups
     */
    public function withAccessGroups(array $accessGroups): self
    {
        $self = clone $this;
        $self['accessGroups'] = $accessGroups;

        return $self;
    }

    public function withActiveThemeID(string $activeThemeID): self
    {
        $self = clone $this;
        $self['activeThemeID'] = $activeThemeID;

        return $self;
    }

    public function withAgentEnabled(bool $agentEnabled): self
    {
        $self = clone $this;
        $self['agentEnabled'] = $agentEnabled;

        return $self;
    }

    public function withAnalyticsEnabled(bool $analyticsEnabled): self
    {
        $self = clone $this;
        $self['analyticsEnabled'] = $analyticsEnabled;

        return $self;
    }

    public function withIsPrivate(bool $isPrivate): self
    {
        $self = clone $this;
        $self['isPrivate'] = $isPrivate;

        return $self;
    }

    /**
     * @param LoginPortalUIDShape $loginPortalUID
     */
    public function withLoginPortalUID(string $loginPortalUID): self
    {
        $self = clone $this;
        $self['loginPortalUID'] = $loginPortalUID;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * When a build a dependency caused goes live: `automatic` on its own, `manual` when `rollbackDocsPublish` sets it live. A value equal to the team's policy for production is not stored, so the project keeps following the team.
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
