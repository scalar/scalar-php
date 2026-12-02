<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas\Version;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Delete a schema version.
 *
 * @see ScalarSdk\Services\Schemas\VersionService::delete()
 *
 * @phpstan-type VersionDeleteParamsShape = array{namespace: string, slug: string}
 */
final class VersionDeleteParams implements BaseModel
{
    /** @use SdkModel<VersionDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $slug;

    /**
     * `new VersionDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VersionDeleteParams::with(namespace: ..., slug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VersionDeleteParams)->withNamespace(...)->withSlug(...)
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
    public static function with(string $namespace, string $slug): self
    {
        $self = new self();

        $self['namespace'] = $namespace;
        $self['slug'] = $slug;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
