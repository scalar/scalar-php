<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type AccessGroupShape = array{accessGroupSlug: string}
 */
final class AccessGroup implements BaseModel
{
    /** @use SdkModel<AccessGroupShape> */
    use SdkModel;

    #[Required]
    public string $accessGroupSlug;

    /**
     * `new AccessGroup()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AccessGroup::with(accessGroupSlug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AccessGroup)->withAccessGroupSlug(...)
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
    public static function with(string $accessGroupSlug): self
    {
        $self = new self();

        $self['accessGroupSlug'] = $accessGroupSlug;

        return $self;
    }

    public function withAccessGroupSlug(string $accessGroupSlug): self
    {
        $self = clone $this;
        $self['accessGroupSlug'] = $accessGroupSlug;

        return $self;
    }
}
