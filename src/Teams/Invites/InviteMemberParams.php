<?php

declare(strict_types=1);

namespace ScalarSdk\Teams\Invites;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Invite someone to the current team by email.
 *
 * @see ScalarSdk\Services\Teams\InvitesService::member()
 *
 * @phpstan-type InviteMemberParamsShape = array{
 *   email: string, role: Role|value-of<Role>
 * }
 */
final class InviteMemberParams implements BaseModel
{
    /** @use SdkModel<InviteMemberParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $email;

    /** @var value-of<Role> $role */
    #[Required(enum: Role::class)]
    public string $role;

    /**
     * `new InviteMemberParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * InviteMemberParams::with(email: ..., role: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new InviteMemberParams)->withEmail(...)->withRole(...)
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
    public static function with(string $email, Role|string $role): self
    {
        $self = new self();

        $self['email'] = $email;
        $self['role'] = $role;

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
}
