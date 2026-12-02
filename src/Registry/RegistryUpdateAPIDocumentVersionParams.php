<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Update the registry file content for an API document version.
 *
 * @see ScalarSdk\Services\RegistryService::updateAPIDocumentVersion()
 *
 * @phpstan-type RegistryUpdateAPIDocumentVersionParamsShape = array{
 *   namespace: string, slug: string, document: string
 * }
 */
final class RegistryUpdateAPIDocumentVersionParams implements BaseModel
{
    /** @use SdkModel<RegistryUpdateAPIDocumentVersionParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $slug;

    #[Required]
    public string $document;

    /**
     * `new RegistryUpdateAPIDocumentVersionParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryUpdateAPIDocumentVersionParams::with(
     *   namespace: ..., slug: ..., document: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryUpdateAPIDocumentVersionParams)
     *   ->withNamespace(...)
     *   ->withSlug(...)
     *   ->withDocument(...)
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
        string $namespace,
        string $slug,
        string $document,
    ): self {
        $self = new self();

        $self['namespace'] = $namespace;
        $self['slug'] = $slug;
        $self['document'] = $document;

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

    public function withDocument(string $document): self
    {
        $self = clone $this;
        $self['document'] = $document;

        return $self;
    }
}
