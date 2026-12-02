<?php

declare(strict_types=1);

namespace ScalarSdk\Teams\Members;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Teams\Invites\Role;

/**
 * @phpstan-type TeamMemberShape = array{
 *   displayName: string,
 *   role: Role|value-of<Role>,
 *   uid: string,
 *   imageURI?: string|null,
 * }
 */
final class TeamMember implements BaseModel
{
    /** @use SdkModel<TeamMemberShape> */
    use SdkModel;

    #[Required]
    public string $displayName;

    /** @var value-of<Role> $role */
    #[Required(enum: Role::class)]
    public string $role;

    #[Required]
    public string $uid;

    #[Optional('imageUri')]
    public ?string $imageURI;

    /**
     * `new TeamMember()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TeamMember::with(displayName: ..., role: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TeamMember)->withDisplayName(...)->withRole(...)->withUID(...)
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
        string $displayName,
        Role|string $role,
        string $uid,
        ?string $imageURI = null,
    ): self {
        $self = new self();

        $self['displayName'] = $displayName;
        $self['role'] = $role;
        $self['uid'] = $uid;

        null !== $imageURI && ($self['imageURI'] = $imageURI);

        return $self;
    }

    public function withDisplayName(string $displayName): self
    {
        $self = clone $this;
        $self['displayName'] = $displayName;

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

    public function withImageURI(string $imageURI): self
    {
        $self = clone $this;
        $self['imageURI'] = $imageURI;

        return $self;
    }
}
