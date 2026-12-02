<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type BitbucketRepositoryShape = array{
 *   repoUUID: string, workspaceUUID: string
 * }
 */
final class BitbucketRepository implements BaseModel
{
    /** @use SdkModel<BitbucketRepositoryShape> */
    use SdkModel;

    #[Required('repoUuid')]
    public string $repoUUID;

    #[Required('workspaceUuid')]
    public string $workspaceUUID;

    /**
     * `new BitbucketRepository()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BitbucketRepository::with(repoUUID: ..., workspaceUUID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BitbucketRepository)->withRepoUUID(...)->withWorkspaceUUID(...)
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
     */
    public static function with(string $repoUUID, string $workspaceUUID): self
    {
        $self = new self();

        $self['repoUUID'] = $repoUUID;
        $self['workspaceUUID'] = $workspaceUUID;

        return $self;
    }

    public function withRepoUUID(string $repoUUID): self
    {
        $self = clone $this;
        $self['repoUUID'] = $repoUUID;

        return $self;
    }

    public function withWorkspaceUUID(string $workspaceUUID): self
    {
        $self = clone $this;
        $self['workspaceUUID'] = $workspaceUUID;

        return $self;
    }
}
