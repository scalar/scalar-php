<?php

declare(strict_types=1);

namespace ScalarSdk\Teams\Invites;

use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type EmailShape = array<string,mixed>
 */
final class Email implements BaseModel
{
    /** @use SdkModel<EmailShape> */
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
