<?php

declare(strict_types=1);

namespace ScalarSdk\AccessGroups;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Update group metadata. Requires docs edit permission. After changing the slug, use the new slug in subsequent requests.
 *
 * @see ScalarSdk\Services\AccessGroupsService::update()
 *
 * @phpstan-type AccessGroupUpdateParamsShape = array{
 *   name?: string|null, slug?: string|null
 * }
 */
final class AccessGroupUpdateParams implements BaseModel
{
    /** @use SdkModel<AccessGroupUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?string $name;

    #[Optional]
    public ?string $slug;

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
        ?string $name = null,
        ?string $slug = null,
    ): self {
        $self = new self();

        null !== $name && ($self['name'] = $name);
        null !== $slug && ($self['slug'] = $slug);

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
}
