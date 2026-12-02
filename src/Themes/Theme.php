<?php

declare(strict_types=1);

namespace ScalarSdk\Themes;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ThemeShape = array{
 *   description: string, name: string, slug: string, uid: string
 * }
 */
final class Theme implements BaseModel
{
    /** @use SdkModel<ThemeShape> */
    use SdkModel;

    #[Required]
    public string $description;

    #[Required]
    public string $name;

    #[Required]
    public string $slug;

    #[Required]
    public string $uid;

    /**
     * `new Theme()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Theme::with(description: ..., name: ..., slug: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Theme)->withDescription(...)->withName(...)->withSlug(...)->withUID(...)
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
        string $description,
        string $name,
        string $slug,
        string $uid,
    ): self {
        $self = new self();

        $self['description'] = $description;
        $self['name'] = $name;
        $self['slug'] = $slug;
        $self['uid'] = $uid;

        return $self;
    }

    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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
