<?php

declare(strict_types=1);

namespace ScalarSdk\Teams;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type TeamShape = array{
 *   name: string, slug: string, theme: string, uid: string, imageURI?: string|null
 * }
 */
final class Team implements BaseModel
{
    /** @use SdkModel<TeamShape> */
    use SdkModel;

    #[Required]
    public string $name;

    #[Required]
    public string $slug;

    #[Required]
    public string $theme;

    #[Required]
    public string $uid;

    #[Optional('imageUri')]
    public ?string $imageURI;

    /**
     * `new Team()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Team::with(name: ..., slug: ..., theme: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Team)->withName(...)->withSlug(...)->withTheme(...)->withUID(...)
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
        string $name,
        string $slug,
        string $theme,
        string $uid,
        ?string $imageURI = null,
    ): self {
        $self = new self();

        $self['name'] = $name;
        $self['slug'] = $slug;
        $self['theme'] = $theme;
        $self['uid'] = $uid;

        null !== $imageURI && ($self['imageURI'] = $imageURI);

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

    public function withTheme(string $theme): self
    {
        $self = clone $this;
        $self['theme'] = $theme;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withImageURI(string $imageURI): self
    {
        $self = clone $this;
        $self['imageURI'] = $imageURI;

        return $self;
    }
}
