<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ActiveDeploymentShape from \ScalarSdk\ScalarDocs\ActiveDeployment
 * @phpstan-import-type GithubProjectRepositoryShape from \ScalarSdk\ScalarDocs\GithubProjectRepository
 *
 * @phpstan-type GithubProjectShape = array{
 *   accessGroups: mixed,
 *   activeDeployment: null|ActiveDeployment|ActiveDeploymentShape,
 *   activeThemeID: string,
 *   agentEnabled: bool,
 *   analyticsEnabled: bool,
 *   chatInsightsEnabled: bool,
 *   createdAt: int,
 *   isPrivate: bool,
 *   lastPublished: int|null,
 *   lastPublishedUID: string|null,
 *   loginPortalUID: string,
 *   name: string,
 *   publishMessage: string,
 *   publishStatus: string,
 *   slug: string,
 *   uid: string,
 *   updatedAt: int,
 *   userInfoHookURL: string,
 *   privacyRevision?: string|null,
 *   repository?: null|GithubProjectRepository|GithubProjectRepositoryShape,
 *   signInExpirySeconds?: int|null,
 *   typesenseID?: float|null,
 *   userInfoHookSecretUID?: string|null,
 * }
 */
final class GithubProject implements BaseModel
{
    /** @use SdkModel<GithubProjectShape> */
    use SdkModel;

    #[Required]
    public mixed $accessGroups;

    #[Required]
    public ?ActiveDeployment $activeDeployment;

    #[Required('activeThemeId')]
    public string $activeThemeID;

    #[Required]
    public bool $agentEnabled;

    #[Required]
    public bool $analyticsEnabled;

    #[Required]
    public bool $chatInsightsEnabled;

    #[Required]
    public int $createdAt;

    #[Required]
    public bool $isPrivate;

    #[Required]
    public ?int $lastPublished;

    #[Required('lastPublishedUid')]
    public ?string $lastPublishedUID;

    #[Required('loginPortalUid')]
    public string $loginPortalUID;

    #[Required]
    public string $name;

    #[Required]
    public string $publishMessage;

    #[Required]
    public string $publishStatus;

    #[Required]
    public string $slug;

    #[Required]
    public string $uid;

    #[Required]
    public int $updatedAt;

    #[Required('userInfoHookUrl')]
    public string $userInfoHookURL;

    #[Optional]
    public ?string $privacyRevision;

    #[Optional(nullable: true)]
    public ?GithubProjectRepository $repository;

    #[Optional(nullable: true)]
    public ?int $signInExpirySeconds;

    #[Optional('typesenseId')]
    public ?float $typesenseID;

    #[Optional('userInfoHookSecretUid', nullable: true)]
    public ?string $userInfoHookSecretUID;

    /**
     * `new GithubProject()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GithubProject::with(
     *   accessGroups: ...,
     *   activeDeployment: ...,
     *   activeThemeID: ...,
     *   agentEnabled: ...,
     *   analyticsEnabled: ...,
     *   chatInsightsEnabled: ...,
     *   createdAt: ...,
     *   isPrivate: ...,
     *   lastPublished: ...,
     *   lastPublishedUID: ...,
     *   loginPortalUID: ...,
     *   name: ...,
     *   publishMessage: ...,
     *   publishStatus: ...,
     *   slug: ...,
     *   uid: ...,
     *   updatedAt: ...,
     *   userInfoHookURL: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GithubProject)
     *   ->withAccessGroups(...)
     *   ->withActiveDeployment(...)
     *   ->withActiveThemeID(...)
     *   ->withAgentEnabled(...)
     *   ->withAnalyticsEnabled(...)
     *   ->withChatInsightsEnabled(...)
     *   ->withCreatedAt(...)
     *   ->withIsPrivate(...)
     *   ->withLastPublished(...)
     *   ->withLastPublishedUID(...)
     *   ->withLoginPortalUID(...)
     *   ->withName(...)
     *   ->withPublishMessage(...)
     *   ->withPublishStatus(...)
     *   ->withSlug(...)
     *   ->withUID(...)
     *   ->withUpdatedAt(...)
     *   ->withUserInfoHookURL(...)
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
     * @param ActiveDeployment|ActiveDeploymentShape|null $activeDeployment
     * @param GithubProjectRepository|GithubProjectRepositoryShape|null $repository
     */
    public static function with(
        mixed $accessGroups,
        ActiveDeployment|array|null $activeDeployment,
        string $activeThemeID,
        bool $agentEnabled,
        bool $analyticsEnabled,
        bool $chatInsightsEnabled,
        int $createdAt,
        bool $isPrivate,
        ?int $lastPublished,
        ?string $lastPublishedUID,
        string $loginPortalUID,
        string $name,
        string $publishMessage,
        string $publishStatus,
        string $slug,
        string $uid,
        int $updatedAt,
        string $userInfoHookURL,
        ?string $privacyRevision = null,
        GithubProjectRepository|array|null $repository = null,
        ?int $signInExpirySeconds = null,
        ?float $typesenseID = null,
        ?string $userInfoHookSecretUID = null,
    ): self {
        $self = new self();

        $self['accessGroups'] = $accessGroups;
        $self['activeDeployment'] = $activeDeployment;
        $self['activeThemeID'] = $activeThemeID;
        $self['agentEnabled'] = $agentEnabled;
        $self['analyticsEnabled'] = $analyticsEnabled;
        $self['chatInsightsEnabled'] = $chatInsightsEnabled;
        $self['createdAt'] = $createdAt;
        $self['isPrivate'] = $isPrivate;
        $self['lastPublished'] = $lastPublished;
        $self['lastPublishedUID'] = $lastPublishedUID;
        $self['loginPortalUID'] = $loginPortalUID;
        $self['name'] = $name;
        $self['publishMessage'] = $publishMessage;
        $self['publishStatus'] = $publishStatus;
        $self['slug'] = $slug;
        $self['uid'] = $uid;
        $self['updatedAt'] = $updatedAt;
        $self['userInfoHookURL'] = $userInfoHookURL;

        null !== $privacyRevision && ($self['privacyRevision'] =
            $privacyRevision);
        null !== $repository && ($self['repository'] = $repository);
        null !== $signInExpirySeconds && ($self['signInExpirySeconds'] =
            $signInExpirySeconds);
        null !== $typesenseID && ($self['typesenseID'] = $typesenseID);
        null !== $userInfoHookSecretUID && ($self['userInfoHookSecretUID'] =
            $userInfoHookSecretUID);

        return $self;
    }

    public function withAccessGroups(mixed $accessGroups): self
    {
        $self = clone $this;
        $self['accessGroups'] = $accessGroups;

        return $self;
    }

    /**
     * @param ActiveDeployment|ActiveDeploymentShape|null $activeDeployment
     */
    public function withActiveDeployment(ActiveDeployment|array|null $activeDeployment): self
    {
        $self = clone $this;
        $self['activeDeployment'] = $activeDeployment;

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

    public function withChatInsightsEnabled(bool $chatInsightsEnabled): self
    {
        $self = clone $this;
        $self['chatInsightsEnabled'] = $chatInsightsEnabled;

        return $self;
    }

    public function withCreatedAt(int $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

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

    public function withLastPublishedUID(?string $lastPublishedUID): self
    {
        $self = clone $this;
        $self['lastPublishedUID'] = $lastPublishedUID;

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

    public function withPublishMessage(string $publishMessage): self
    {
        $self = clone $this;
        $self['publishMessage'] = $publishMessage;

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

    public function withUpdatedAt(int $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    public function withUserInfoHookURL(string $userInfoHookURL): self
    {
        $self = clone $this;
        $self['userInfoHookURL'] = $userInfoHookURL;

        return $self;
    }

    public function withPrivacyRevision(string $privacyRevision): self
    {
        $self = clone $this;
        $self['privacyRevision'] = $privacyRevision;

        return $self;
    }

    /**
     * @param GithubProjectRepository|GithubProjectRepositoryShape|null $repository
     */
    public function withRepository(GithubProjectRepository|array|null $repository): self
    {
        $self = clone $this;
        $self['repository'] = $repository;

        return $self;
    }

    public function withSignInExpirySeconds(?int $signInExpirySeconds): self
    {
        $self = clone $this;
        $self['signInExpirySeconds'] = $signInExpirySeconds;

        return $self;
    }

    public function withTypesenseID(float $typesenseID): self
    {
        $self = clone $this;
        $self['typesenseID'] = $typesenseID;

        return $self;
    }

    public function withUserInfoHookSecretUID(?string $userInfoHookSecretUID): self
    {
        $self = clone $this;
        $self['userInfoHookSecretUID'] = $userInfoHookSecretUID;

        return $self;
    }
}
