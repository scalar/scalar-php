<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Versions;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a version label from a version of the SDK's API document and start its build. The label is the document version, and it becomes `latestVersion` when it is the highest.
 *
 * @see ScalarSdk\Services\Sdks\VersionsService::create()
 *
 * @phpstan-type VersionCreateParamsShape = array{
 *   version: string, apiVersion?: mixed
 * }
 */
final class VersionCreateParams implements BaseModel
{
    /** @use SdkModel<VersionCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $version;

    /**
     * @deprecated
     *
     * Removed. A request that carries it is refused with a 400.
     */
    #[Optional]
    public mixed $apiVersion;

    /**
     * `new VersionCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VersionCreateParams::with(version: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VersionCreateParams)->withVersion(...)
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
    public static function with(string $version, mixed $apiVersion = null): self
    {
        $self = new self();

        $self['version'] = $version;

        null !== $apiVersion && ($self['apiVersion'] = $apiVersion);

        return $self;
    }

    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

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
}
