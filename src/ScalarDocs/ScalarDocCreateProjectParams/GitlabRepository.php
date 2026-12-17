<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type GitlabRepositoryShape = array{id: int}
 */
final class GitlabRepository implements BaseModel
{
    /** @use SdkModel<GitlabRepositoryShape> */
    use SdkModel;

    #[Required]
    public int $id;

    /**
     * `new GitlabRepository()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GitlabRepository::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GitlabRepository)->withID(...)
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
    public static function with(int $id): self
    {
        $self = new self();

        $self['id'] = $id;

        return $self;
    }

    public function withID(int $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }
}
