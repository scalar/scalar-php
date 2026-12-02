<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocListProjectDomainStatusResponse;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ExpectedShape = array{target: string, type: 'CNAME'}
 */
final class Expected implements BaseModel
{
    /** @use SdkModel<ExpectedShape> */
    use SdkModel;

    /** @var 'CNAME' $type */
    #[Required]
    public string $type = 'CNAME';

    #[Required]
    public string $target;

    /**
     * `new Expected()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Expected::with(target: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Expected)->withTarget(...)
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
    public static function with(string $target): self
    {
        $self = new self();

        $self['target'] = $target;

        return $self;
    }

    public function withTarget(string $target): self
    {
        $self = clone $this;
        $self['target'] = $target;

        return $self;
    }

    /**
     * @param 'CNAME' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
