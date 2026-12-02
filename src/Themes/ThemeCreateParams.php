<?php

declare(strict_types=1);

namespace ScalarSdk\Themes;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a team theme.
 *
 * @see ScalarSdk\Services\ThemesService::create()
 *
 * @phpstan-type ThemeCreateParamsShape = array{
 *   document: string, name: string, slug: string, description?: string|null
 * }
 */
final class ThemeCreateParams implements BaseModel
{
    /** @use SdkModel<ThemeCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $document;

    #[Required]
    public string $name;

    #[Required]
    public string $slug;

    #[Optional]
    public ?string $description;

    /**
     * `new ThemeCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ThemeCreateParams::with(document: ..., name: ..., slug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ThemeCreateParams)->withDocument(...)->withName(...)->withSlug(...)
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
        string $document,
        string $name,
        string $slug,
        ?string $description = null,
    ): self {
        $self = new self();

        $self['document'] = $document;
        $self['name'] = $name;
        $self['slug'] = $slug;

        null !== $description && ($self['description'] = $description);

        return $self;
    }

    public function withDocument(string $document): self
    {
        $self = clone $this;
        $self['document'] = $document;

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

    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }
}
