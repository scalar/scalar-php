<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ScalarDocNewGuideResponseShape = array{slug: string, uid: string}
 */
final class ScalarDocNewGuideResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocNewGuideResponseShape> */
    use SdkModel;

    #[Required]
    public string $slug;

    #[Required]
    public string $uid;

    /**
     * `new ScalarDocNewGuideResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocNewGuideResponse::with(slug: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocNewGuideResponse)->withSlug(...)->withUID(...)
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
    public static function with(string $slug, string $uid): self
    {
        $self = new self();

        $self['slug'] = $slug;
        $self['uid'] = $uid;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }
}
