<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\ScalarDocs\DocsProject\Promotion;

/**
 * @phpstan-type DocsProjectShape = array{
 *   accessGroups: mixed,
 *   activeThemeID: string,
 *   agentEnabled: bool,
 *   analyticsEnabled: bool,
 *   isPrivate: bool,
 *   lastPublished: int|null,
 *   loginPortalUID: string,
 *   name: string,
 *   publishStatus: string,
 *   slug: string,
 *   uid: string,
 *   promotion?: null|Promotion|value-of<Promotion>,
 * }
 */
final class DocsProject implements BaseModel
{
    /** @use SdkModel<DocsProjectShape> */
    use SdkModel;

    #[Required]
    public mixed $accessGroups;

    #[Required('activeThemeId')]
    public string $activeThemeID;

    #[Required]
    public bool $agentEnabled;

    #[Required]
    public bool $analyticsEnabled;

    #[Required]
    public bool $isPrivate;

    #[Required]
    public ?int $lastPublished;

    #[Required('loginPortalUid')]
    public string $loginPortalUID;

    #[Required]
    public string $name;

    #[Required]
    public string $publishStatus;

    #[Required]
    public string $slug;

    #[Required]
    public string $uid;

    /**
     * When a build a dependency caused goes live: the project's own setting, else the team's policy for production. `manual` holds it until `rollbackDocsPublish` sets it live.
     *
     * @var value-of<Promotion>|null $promotion
     */
    #[Optional(enum: Promotion::class)]
    public ?string $promotion;

    /**
     * `new DocsProject()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DocsProject::with(
     *   accessGroups: ...,
     *   activeThemeID: ...,
     *   agentEnabled: ...,
     *   analyticsEnabled: ...,
     *   isPrivate: ...,
     *   lastPublished: ...,
     *   loginPortalUID: ...,
     *   name: ...,
     *   publishStatus: ...,
     *   slug: ...,
     *   uid: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DocsProject)
     *   ->withAccessGroups(...)
     *   ->withActiveThemeID(...)
     *   ->withAgentEnabled(...)
     *   ->withAnalyticsEnabled(...)
     *   ->withIsPrivate(...)
     *   ->withLastPublished(...)
     *   ->withLoginPortalUID(...)
     *   ->withName(...)
     *   ->withPublishStatus(...)
     *   ->withSlug(...)
     *   ->withUID(...)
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
     * @param Promotion|value-of<Promotion>|null $promotion
     */
    public static function with(
        mixed $accessGroups,
        string $activeThemeID,
        bool $agentEnabled,
        bool $analyticsEnabled,
        bool $isPrivate,
        ?int $lastPublished,
        string $loginPortalUID,
        string $name,
        string $publishStatus,
        string $slug,
        string $uid,
        Promotion|string|null $promotion = null,
    ): self {
        $self = new self();

        $self['accessGroups'] = $accessGroups;
        $self['activeThemeID'] = $activeThemeID;
        $self['agentEnabled'] = $agentEnabled;
        $self['analyticsEnabled'] = $analyticsEnabled;
        $self['isPrivate'] = $isPrivate;
        $self['lastPublished'] = $lastPublished;
        $self['loginPortalUID'] = $loginPortalUID;
        $self['name'] = $name;
        $self['publishStatus'] = $publishStatus;
        $self['slug'] = $slug;
        $self['uid'] = $uid;

        null !== $promotion && ($self['promotion'] = $promotion);

        return $self;
    }

    public function withAccessGroups(mixed $accessGroups): self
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

    public function withLastPublished(?int $lastPublished): self
    {
        $self = clone $this;
        $self['lastPublished'] = $lastPublished;

        return $self;
    }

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

    public function withPublishStatus(string $publishStatus): self
    {
        $self = clone $this;
        $self['publishStatus'] = $publishStatus;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    /**
     * When a build a dependency caused goes live: the project's own setting, else the team's policy for production. `manual` holds it until `rollbackDocsPublish` sets it live.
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
