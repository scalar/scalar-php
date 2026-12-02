<?php

declare(strict_types=1);

namespace ScalarSdk\Themes;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Update theme metadata.
 *
 * @see ScalarSdk\Services\ThemesService::update()
 *
 * @phpstan-type ThemeUpdateParamsShape = array{
 *   description?: string|null, name?: string|null
 * }
 */
final class ThemeUpdateParams implements BaseModel
{
    /** @use SdkModel<ThemeUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?string $description;

    #[Optional]
    public ?string $name;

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
        ?string $description = null,
        ?string $name = null,
    ): self {
        $self = new self();

        null !== $description && ($self['description'] = $description);
        null !== $name && ($self['name'] = $name);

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
}
