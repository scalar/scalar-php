<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Delete a specific API document version.
 *
 * @see ScalarSdk\Services\RegistryService::deleteAPIDocumentVersion()
 *
 * @phpstan-type RegistryDeleteAPIDocumentVersionParamsShape = array{
 *   namespace: string, slug: string
 * }
 */
final class RegistryDeleteAPIDocumentVersionParams implements BaseModel
{
    /** @use SdkModel<RegistryDeleteAPIDocumentVersionParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $slug;

    /**
     * `new RegistryDeleteAPIDocumentVersionParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryDeleteAPIDocumentVersionParams::with(namespace: ..., slug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryDeleteAPIDocumentVersionParams)->withNamespace(...)->withSlug(...)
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
