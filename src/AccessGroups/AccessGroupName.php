<?php

declare(strict_types=1);

namespace ScalarSdk\AccessGroups;

use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type AccessGroupNameShape = array<string,mixed>
 */
final class AccessGroupName implements BaseModel
{
    /** @use SdkModel<AccessGroupNameShape> */
    use SdkModel;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        $self = new self();

        return $self;
    }
}
