<?php

declare(strict_types=1);

namespace ScalarSdk;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type Value400Shape = array{code: string, message: string}
 */
final class Value400 implements BaseModel
{
    /** @use SdkModel<Value400Shape> */
    use SdkModel;

    #[Required]
    public string $code;

    #[Required]
    public string $message;

    /**
     * `new Value400()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Value400::with(code: ..., message: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Value400)->withCode(...)->withMessage(...)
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
    public static function with(string $code, string $message): self
    {
        $self = new self();

        $self['code'] = $code;
        $self['message'] = $message;

        return $self;
    }

    public function withCode(string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }
}
