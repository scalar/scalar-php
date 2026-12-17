<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a new API document version.
 *
 * @see ScalarSdk\Services\RegistryService::createAPIDocumentVersion()
 *
 * @phpstan-type RegistryCreateAPIDocumentVersionParamsShape = array{
 *   namespace: string,
 *   document: string,
 *   version: string,
 *   force?: bool|null,
 *   isCurrent?: bool|null,
 * }
 */
final class RegistryCreateAPIDocumentVersionParams implements BaseModel
{
    /** @use SdkModel<RegistryCreateAPIDocumentVersionParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $document;

    #[Required]
    public string $version;

    #[Optional]
    public ?bool $force;

    /**
     * Make this the current version of the document or, for a tagged version such as `1.0.0-beta`, of that tag only. Defaults to true; send false to add the version without making it current. Either way, linked SDKs build a new untagged version, and those builds can become current and sync to their repositories.
     */
    #[Optional]
    public ?bool $isCurrent;

    /**
     * `new RegistryCreateAPIDocumentVersionParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryCreateAPIDocumentVersionParams::with(
     *   namespace: ..., document: ..., version: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryCreateAPIDocumentVersionParams)
     *   ->withNamespace(...)
     *   ->withDocument(...)
     *   ->withVersion(...)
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
        string $document,
        string $version,
        ?bool $force = null,
        ?bool $isCurrent = null,
    ): self {
        $self = new self();

        $self['namespace'] = $namespace;
        $self['document'] = $document;
        $self['version'] = $version;

        null !== $force && ($self['force'] = $force);
        null !== $isCurrent && ($self['isCurrent'] = $isCurrent);

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withDocument(string $document): self
    {
        $self = clone $this;
        $self['document'] = $document;

        return $self;
    }

    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }

    public function withForce(bool $force): self
    {
        $self = clone $this;
        $self['force'] = $force;

        return $self;
    }

    /**
     * Make this the current version of the document or, for a tagged version such as `1.0.0-beta`, of that tag only. Defaults to true; send false to add the version without making it current. Either way, linked SDKs build a new untagged version, and those builds can become current and sync to their repositories.
     */
    public function withIsCurrent(bool $isCurrent): self
    {
        $self = clone $this;
        $self['isCurrent'] = $isCurrent;

        return $self;
    }
}
