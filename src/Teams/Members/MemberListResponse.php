<?php

declare(strict_types=1);

namespace ScalarSdk\Teams\Members;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type TeamMemberShape from \ScalarSdk\Teams\Members\TeamMember
 * @phpstan-import-type TeamInviteShape from \ScalarSdk\Teams\Members\TeamInvite
 *
 * @phpstan-type MemberListResponseShape = array{
 *   members: list<TeamMember|TeamMemberShape>,
 *   pendingInvites: list<TeamInvite|TeamInviteShape>,
 * }
 */
final class MemberListResponse implements BaseModel
{
    /** @use SdkModel<MemberListResponseShape> */
    use SdkModel;

    /** @var list<TeamMember> $members */
    #[Required(list: TeamMember::class)]
    public array $members;

    /** @var list<TeamInvite> $pendingInvites */
    #[Required(list: TeamInvite::class)]
    public array $pendingInvites;

    /**
     * `new MemberListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MemberListResponse::with(members: ..., pendingInvites: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MemberListResponse)->withMembers(...)->withPendingInvites(...)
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
     * @param list<TeamMember|TeamMemberShape> $members
     * @param list<TeamInvite|TeamInviteShape> $pendingInvites
     */
    public static function with(array $members, array $pendingInvites): self
    {
        $self = new self();

        $self['members'] = $members;
        $self['pendingInvites'] = $pendingInvites;

        return $self;
    }

    /**
     * @param list<TeamMember|TeamMemberShape> $members
     */
    public function withMembers(array $members): self
    {
        $self = clone $this;
        $self['members'] = $members;

        return $self;
    }

    /**
     * @param list<TeamInvite|TeamInviteShape> $pendingInvites
     */
    public function withPendingInvites(array $pendingInvites): self
    {
        $self = clone $this;
        $self['pendingInvites'] = $pendingInvites;

        return $self;
    }
}
