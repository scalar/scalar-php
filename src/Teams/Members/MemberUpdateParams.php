<?php

declare(strict_types=1);

namespace ScalarSdk\Teams\Members;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Teams\Invites\Role;

/**
 * Change what a member of the current team is allowed to do.
 *
 * @see ScalarSdk\Services\Teams\MembersService::update()
 *
 * @phpstan-type MemberUpdateParamsShape = array{role: Role|value-of<Role>}
 */
final class MemberUpdateParams implements BaseModel
{
    /** @use SdkModel<MemberUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var value-of<Role> $role */
    #[Required(enum: Role::class)]
    public string $role;

    /**
     * `new MemberUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MemberUpdateParams::with(role: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MemberUpdateParams)->withRole(...)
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
    public static function with(Role|string $role): self
    {
        $self = new self();

        $self['role'] = $role;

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
