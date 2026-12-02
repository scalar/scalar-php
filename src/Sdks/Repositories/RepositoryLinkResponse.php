<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type RepositoryLinkResponseShape = array{branch: string, repo: string}
 */
final class RepositoryLinkResponse implements BaseModel
{
    /** @use SdkModel<RepositoryLinkResponseShape> */
    use SdkModel;

    #[Required]
    public string $branch;

    #[Required]
    public string $repo;

    /**
     * `new RepositoryLinkResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryLinkResponse::with(branch: ..., repo: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryLinkResponse)->withBranch(...)->withRepo(...)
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
    public static function with(string $branch, string $repo): self
    {
        $self = new self();

        $self['branch'] = $branch;
        $self['repo'] = $repo;

        return $self;
    }

    public function withBranch(string $branch): self
    {
        $self = clone $this;
        $self['branch'] = $branch;

        return $self;
    }

    public function withRepo(string $repo): self
    {
        $self = clone $this;
        $self['repo'] = $repo;

        return $self;
    }
}
