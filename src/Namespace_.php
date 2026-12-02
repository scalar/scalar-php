<?php

declare(strict_types=1);

namespace ScalarSdk;

use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type NamespaceShape = array<string,mixed>
 */
final class Namespace_ implements BaseModel
{
    /** @use SdkModel<NamespaceShape> */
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
