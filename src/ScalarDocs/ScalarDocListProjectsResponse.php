<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DocsProjectShape from \ScalarSdk\ScalarDocs\DocsProject
 *
 * @phpstan-type ScalarDocListProjectsResponseShape = array{
 *   data: list<DocsProject|DocsProjectShape>, hasMore: bool
 * }
 */
final class ScalarDocListProjectsResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocListProjectsResponseShape> */
    use SdkModel;

    /** @var list<DocsProject> $data */
    #[Required(list: DocsProject::class)]
    public array $data;

    #[Required]
    public bool $hasMore;

    /**
     * `new ScalarDocListProjectsResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocListProjectsResponse::with(data: ..., hasMore: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocListProjectsResponse)->withData(...)->withHasMore(...)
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
     * @param list<DocsProject|DocsProjectShape> $data
     */
    public static function with(array $data, bool $hasMore): self
    {
        $self = new self();

        $self['data'] = $data;
        $self['hasMore'] = $hasMore;

        return $self;
    }

    /**
     * @param list<DocsProject|DocsProjectShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    public function withHasMore(bool $hasMore): self
    {
        $self = clone $this;
        $self['hasMore'] = $hasMore;

        return $self;
    }
}
