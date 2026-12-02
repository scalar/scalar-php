<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Get metadata (uid, content shas, version sha, tags) for a specific API document version.
 *
 * @see ScalarSdk\Services\RegistryService::listAPIDocumentVersionMetadata()
 *
 * @phpstan-type RegistryListAPIDocumentVersionMetadataParamsShape = array{
 *   namespace: string, slug: string
 * }
 */
final class RegistryListAPIDocumentVersionMetadataParams implements BaseModel
{
    /** @use SdkModel<RegistryListAPIDocumentVersionMetadataParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $slug;

    /**
     * `new RegistryListAPIDocumentVersionMetadataParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryListAPIDocumentVersionMetadataParams::with(namespace: ..., slug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryListAPIDocumentVersionMetadataParams)
     *   ->withNamespace(...)
     *   ->withSlug(...)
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
