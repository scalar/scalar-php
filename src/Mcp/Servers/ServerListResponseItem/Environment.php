<?php

declare(strict_types=1);

namespace ScalarSdk\Mcp\Servers\ServerListResponseItem;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type EnvironmentShape = array{served: string|null, slug: string}
 */
final class Environment implements BaseModel
{
    /** @use SdkModel<EnvironmentShape> */
    use SdkModel;

    #[Required]
    public ?string $served;

    #[Required]
    public string $slug;

    /**
     * `new Environment()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Environment::with(served: ..., slug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Environment)->withServed(...)->withSlug(...)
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
    public static function with(?string $served, string $slug): self
    {
        $self = new self();

        $self['served'] = $served;
        $self['slug'] = $slug;

        return $self;
    }

    public function withServed(?string $served): self
    {
        $self = clone $this;
        $self['served'] = $served;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
