<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Update SDK metadata, its linked API, or its JSON-string config. Targets using native GitHub delivery need separate repositories; delivery writes each package at the repository root. Sharing a repository across language targets in this SDK and using reserved promote branches are rejected before config saves. A `config` replaces the whole saved one, so send it complete: a language sent without its `destinations`, `promotion` and `publish` is unlinked from its repository, takes the team's policy for production and is no longer published.
 *
 * @see ScalarSdk\Services\SdksService::update()
 *
 * @phpstan-type SdkUpdateParamsShape = array{
 *   apiUID?: string|null,
 *   apiVersion?: mixed,
 *   config?: string|null,
 *   isPrivate?: bool|null,
 *   slug?: string|null,
 *   title?: string|null,
 * }
 */
final class SdkUpdateParams implements BaseModel
{
    /** @use SdkModel<SdkUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional('apiUid', nullable: true)]
    public ?string $apiUID;

    /**
     * @deprecated
     *
     * Removed. A request that carries it is refused with a 400.
     */
    #[Optional]
    public mixed $apiVersion;

    #[Optional]
    public ?string $config;

    #[Optional]
    public ?bool $isPrivate;

    #[Optional]
    public ?string $slug;

    #[Optional]
    public ?string $title;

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
        ?string $apiUID = null,
        mixed $apiVersion = null,
        ?string $config = null,
        ?bool $isPrivate = null,
        ?string $slug = null,
        ?string $title = null,
    ): self {
        $self = new self();

        null !== $apiUID && ($self['apiUID'] = $apiUID);
        null !== $apiVersion && ($self['apiVersion'] = $apiVersion);
        null !== $config && ($self['config'] = $config);
        null !== $isPrivate && ($self['isPrivate'] = $isPrivate);
        null !== $slug && ($self['slug'] = $slug);
        null !== $title && ($self['title'] = $title);

        return $self;
    }

    public function withAPIUID(?string $apiUID): self
    {
        $self = clone $this;
        $self['apiUID'] = $apiUID;

        return $self;
    }

    /**
     * Removed. A request that carries it is refused with a 400.
     */
    public function withAPIVersion(mixed $apiVersion): self
    {
        $self = clone $this;
        $self['apiVersion'] = $apiVersion;

        return $self;
    }

    public function withConfig(string $config): self
    {
        $self = clone $this;
        $self['config'] = $config;

        return $self;
    }

    public function withIsPrivate(bool $isPrivate): self
    {
        $self = clone $this;
        $self['isPrivate'] = $isPrivate;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
