<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type GithubProjectRepositoryShape = array{
 *   id: float,
 *   branch: string,
 *   configPath: string,
 *   expired: bool,
 *   linkedBy: string,
 *   name: string,
 *   prComments: bool,
 *   publishOnMerge: bool,
 *   publishPreviews: bool,
 * }
 */
final class GithubProjectRepository implements BaseModel
{
    /** @use SdkModel<GithubProjectRepositoryShape> */
    use SdkModel;

    #[Required]
    public float $id;

    #[Required]
    public string $branch;

    #[Required]
    public string $configPath;

    #[Required]
    public bool $expired;

    #[Required]
    public string $linkedBy;

    #[Required]
    public string $name;

    #[Required]
    public bool $prComments;

    #[Required]
    public bool $publishOnMerge;

    #[Required]
    public bool $publishPreviews;

    /**
     * `new GithubProjectRepository()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GithubProjectRepository::with(
     *   id: ...,
     *   branch: ...,
     *   configPath: ...,
     *   expired: ...,
     *   linkedBy: ...,
     *   name: ...,
     *   prComments: ...,
     *   publishOnMerge: ...,
     *   publishPreviews: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GithubProjectRepository)
     *   ->withID(...)
     *   ->withBranch(...)
     *   ->withConfigPath(...)
     *   ->withExpired(...)
     *   ->withLinkedBy(...)
     *   ->withName(...)
     *   ->withPrComments(...)
     *   ->withPublishOnMerge(...)
     *   ->withPublishPreviews(...)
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
    public static function with(
        float $id,
        string $branch,
        string $configPath,
        bool $expired,
        string $linkedBy,
        string $name,
        bool $prComments,
        bool $publishOnMerge,
        bool $publishPreviews,
    ): self {
        $self = new self();

        $self['id'] = $id;
        $self['branch'] = $branch;
        $self['configPath'] = $configPath;
        $self['expired'] = $expired;
        $self['linkedBy'] = $linkedBy;
        $self['name'] = $name;
        $self['prComments'] = $prComments;
        $self['publishOnMerge'] = $publishOnMerge;
        $self['publishPreviews'] = $publishPreviews;

        return $self;
    }

    public function withID(float $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withBranch(string $branch): self
    {
        $self = clone $this;
        $self['branch'] = $branch;

        return $self;
    }

    public function withConfigPath(string $configPath): self
    {
        $self = clone $this;
        $self['configPath'] = $configPath;

        return $self;
    }

    public function withExpired(bool $expired): self
    {
        $self = clone $this;
        $self['expired'] = $expired;

        return $self;
    }

    public function withLinkedBy(string $linkedBy): self
    {
        $self = clone $this;
        $self['linkedBy'] = $linkedBy;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withPrComments(bool $prComments): self
    {
        $self = clone $this;
        $self['prComments'] = $prComments;

        return $self;
    }

    public function withPublishOnMerge(bool $publishOnMerge): self
    {
        $self = clone $this;
        $self['publishOnMerge'] = $publishOnMerge;

        return $self;
    }

    public function withPublishPreviews(bool $publishPreviews): self
    {
        $self = clone $this;
        $self['publishPreviews'] = $publishPreviews;

        return $self;
    }
}
