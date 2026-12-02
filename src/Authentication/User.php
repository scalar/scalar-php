<?php

declare(strict_types=1);

namespace ScalarSdk\Authentication;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type TeamSummaryShape from \ScalarSdk\Authentication\TeamSummary
 *
 * @phpstan-type UserShape = array{
 *   activeTeamID: string|null,
 *   createdAt: int,
 *   email: string,
 *   hasGithub: bool,
 *   teams: list<TeamSummary|TeamSummaryShape>,
 *   uid: string,
 *   updatedAt: int,
 *   theme?: string|null,
 * }
 */
final class User implements BaseModel
{
    /** @use SdkModel<UserShape> */
    use SdkModel;

    #[Required('activeTeamId')]
    public ?string $activeTeamID;

    #[Required]
    public int $createdAt;

    #[Required]
    public string $email;

    #[Required]
    public bool $hasGithub;

    /** @var list<TeamSummary> $teams */
    #[Required(list: TeamSummary::class)]
    public array $teams;

    #[Required]
    public string $uid;

    #[Required]
    public int $updatedAt;

    #[Optional]
    public ?string $theme;

    /**
     * `new User()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * User::with(
     *   activeTeamID: ...,
     *   createdAt: ...,
     *   email: ...,
     *   hasGithub: ...,
     *   teams: ...,
     *   uid: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new User)
     *   ->withActiveTeamID(...)
     *   ->withCreatedAt(...)
     *   ->withEmail(...)
     *   ->withHasGithub(...)
     *   ->withTeams(...)
     *   ->withUID(...)
     *   ->withUpdatedAt(...)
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
     * @param list<TeamSummary|TeamSummaryShape> $teams
     */
    public static function with(
        ?string $activeTeamID,
        int $createdAt,
        string $email,
        bool $hasGithub,
        array $teams,
        string $uid,
        int $updatedAt,
        ?string $theme = null,
    ): self {
        $self = new self();

        $self['activeTeamID'] = $activeTeamID;
        $self['createdAt'] = $createdAt;
        $self['email'] = $email;
        $self['hasGithub'] = $hasGithub;
        $self['teams'] = $teams;
        $self['uid'] = $uid;
        $self['updatedAt'] = $updatedAt;

        null !== $theme && ($self['theme'] = $theme);

        return $self;
    }

    public function withActiveTeamID(?string $activeTeamID): self
    {
        $self = clone $this;
        $self['activeTeamID'] = $activeTeamID;

        return $self;
    }

    public function withCreatedAt(int $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    public function withHasGithub(bool $hasGithub): self
    {
        $self = clone $this;
        $self['hasGithub'] = $hasGithub;

        return $self;
    }

    /**
     * @param list<TeamSummary|TeamSummaryShape> $teams
     */
    public function withTeams(array $teams): self
    {
        $self = clone $this;
        $self['teams'] = $teams;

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

    public function withTheme(string $theme): self
    {
        $self = clone $this;
        $self['theme'] = $theme;

        return $self;
    }
}
