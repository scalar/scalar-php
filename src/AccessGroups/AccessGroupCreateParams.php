<?php

declare(strict_types=1);

namespace ScalarSdk\AccessGroups;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a group for the current team. Requires docs edit permission and the access groups billing feature. Domains are exact email domains, without wildcards or implicit subdomain matching.
 *
 * @see ScalarSdk\Services\AccessGroupsService::create()
 *
 * @phpstan-type AccessGroupCreateParamsShape = array{
 *   allowedDomains?: mixed, name?: string|null, slug?: string|null
 * }
 */
final class AccessGroupCreateParams implements BaseModel
{
    /** @use SdkModel<AccessGroupCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public mixed $allowedDomains;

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
        mixed $allowedDomains = null,
        ?string $name = null,
        ?string $slug = null,
    ): self {
        $self = new self();

        null !== $allowedDomains && ($self['allowedDomains'] = $allowedDomains);
        null !== $name && ($self['name'] = $name);
        null !== $slug && ($self['slug'] = $slug);

        return $self;
    }

    public function withAllowedDomains(mixed $allowedDomains): self
    {
        $self = clone $this;
        $self['allowedDomains'] = $allowedDomains;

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
