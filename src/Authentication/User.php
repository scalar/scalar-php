<?php

declare(strict_types=1);

namespace ScalarSdk\Authentication;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Teams\Invites\Role;

/**
 * @phpstan-import-type TeamSummaryShape from \ScalarSdk\Authentication\TeamSummary
 *
 * @phpstan-type UserShape = array{
 *   activeTeamID: string|null,
 *   createdAt: int,
 *   email: string,
 *   hasGithub: bool,
 *   teams: list<TeamSummary|TeamSummaryShape>,
 *   teamUID: string,
 *   uid: string,
 *   updatedAt: int,
 *   role?: null|Role|value-of<Role>,
 *   theme?: string|null,
 * }
 */
final class User implements BaseModel
{
    /** @use SdkModel<UserShape> */
    use SdkModel;

    /**
     * The team a new sign-in by the user starts in. It can differ from `teamUid`, the team this token acts in.
     */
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

    /**
     * The team this token acts in.
     */
    #[Required('teamUid')]
    public string $teamUID;

    #[Required]
    public string $uid;

    #[Required]
    public int $updatedAt;

    /**
     * The role this token acts with in `teamUid`: the role of the member, lowered to what the scopes of the token allow.
     *
     * @var value-of<Role>|null $role
     */
    #[Optional(enum: Role::class)]
    public ?string $role;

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
     *   teamUID: ...,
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
     *   ->withTeamUID(...)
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
     * @param Role|value-of<Role>|null $role
     */
    public static function with(
        ?string $activeTeamID,
        int $createdAt,
        string $email,
        bool $hasGithub,
        array $teams,
        string $teamUID,
        string $uid,
        int $updatedAt,
        Role|string|null $role = null,
        ?string $theme = null,
    ): self {
        $self = new self();

        $self['activeTeamID'] = $activeTeamID;
        $self['createdAt'] = $createdAt;
        $self['email'] = $email;
        $self['hasGithub'] = $hasGithub;
        $self['teams'] = $teams;
        $self['teamUID'] = $teamUID;
        $self['uid'] = $uid;
        $self['updatedAt'] = $updatedAt;

        null !== $role && ($self['role'] = $role);
        null !== $theme && ($self['theme'] = $theme);

        return $self;
    }

    /**
     * The team a new sign-in by the user starts in. It can differ from `teamUid`, the team this token acts in.
     */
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

    /**
     * The team this token acts in.
     */
    public function withTeamUID(string $teamUID): self
    {
        $self = clone $this;
        $self['teamUID'] = $teamUID;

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

    /**
     * The role this token acts with in `teamUid`: the role of the member, lowered to what the scopes of the token allow.
     *
     * @param Role|value-of<Role> $role
     */
    public function withRole(Role|string $role): self
    {
        $self = clone $this;
        $self['role'] = $role;

        return $self;
    }

    public function withTheme(string $theme): self
    {
        $self = clone $this;
        $self['theme'] = $theme;

        return $self;
    }
}
