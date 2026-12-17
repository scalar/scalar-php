<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type SdkBuildResponseShape = array{buildUID: string, version: string}
 */
final class SdkBuildResponse implements BaseModel
{
    /** @use SdkModel<SdkBuildResponseShape> */
    use SdkModel;

    #[Required('buildUid')]
    public string $buildUID;

    #[Required]
    public string $version;

    /**
     * `new SdkBuildResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SdkBuildResponse::with(buildUID: ..., version: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SdkBuildResponse)->withBuildUID(...)->withVersion(...)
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
    public static function with(string $buildUID, string $version): self
    {
        $self = new self();

        $self['buildUID'] = $buildUID;
        $self['version'] = $version;

        return $self;
    }

    public function withBuildUID(string $buildUID): self
    {
        $self = clone $this;
        $self['buildUID'] = $buildUID;

        return $self;
    }

    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
