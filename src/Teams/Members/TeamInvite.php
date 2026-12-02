<?php

declare(strict_types=1);

namespace ScalarSdk\Teams\Members;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Teams\Invites\Role;

/**
 * @phpstan-type TeamInviteShape = array{
 *   email: string, role: Role|value-of<Role>, uid: string, expires?: float|null
 * }
 */
final class TeamInvite implements BaseModel
{
    /** @use SdkModel<TeamInviteShape> */
    use SdkModel;

    #[Required]
    public string $email;

    /** @var value-of<Role> $role */
    #[Required(enum: Role::class)]
    public string $role;

    #[Required]
    public string $uid;

    #[Optional]
    public ?float $expires;

    /**
     * `new TeamInvite()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TeamInvite::with(email: ..., role: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TeamInvite)->withEmail(...)->withRole(...)->withUID(...)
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
     * @param Role|value-of<Role> $role
     */
    public static function with(
        string $email,
        Role|string $role,
        string $uid,
        ?float $expires = null,
    ): self {
        $self = new self();

        $self['email'] = $email;
        $self['role'] = $role;
        $self['uid'] = $uid;

        null !== $expires && ($self['expires'] = $expires);

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * @param Role|value-of<Role> $role
     */
    public function withRole(Role|string $role): self
    {
        $self = clone $this;
        $self['role'] = $role;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withExpires(float $expires): self
    {
        $self = clone $this;
        $self['expires'] = $expires;

        return $self;
    }
}
