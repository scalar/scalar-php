<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas\Version;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type VersionNewResponseShape = array{uid: string}
 */
final class VersionNewResponse implements BaseModel
{
    /** @use SdkModel<VersionNewResponseShape> */
    use SdkModel;

    #[Required]
    public string $uid;

    /**
     * `new VersionNewResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VersionNewResponse::with(uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VersionNewResponse)->withUID(...)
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
    public static function with(string $uid): self
    {
        $self = new self();

        $self['uid'] = $uid;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }
}
