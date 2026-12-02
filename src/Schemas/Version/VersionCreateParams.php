<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas\Version;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a schema version.
 *
 * @see ScalarSdk\Services\Schemas\VersionService::create()
 *
 * @phpstan-type VersionCreateParamsShape = array{
 *   namespace: string, document: string, version: string, force?: bool|null
 * }
 */
final class VersionCreateParams implements BaseModel
{
    /** @use SdkModel<VersionCreateParamsShape> */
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
     * `new VersionCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VersionCreateParams::with(namespace: ..., document: ..., version: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VersionCreateParams)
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
    ): self {
        $self = new self();

        $self['namespace'] = $namespace;
        $self['document'] = $document;
        $self['version'] = $version;

        null !== $force && ($self['force'] = $force);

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
}
