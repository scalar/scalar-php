<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ScalarDocListProjectDomainResponseShape = array{
 *   customDomain: string|null, scalarDomain: string|null
 * }
 */
final class ScalarDocListProjectDomainResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocListProjectDomainResponseShape> */
    use SdkModel;

    #[Required]
    public ?string $customDomain;

    #[Required]
    public ?string $scalarDomain;

    /**
     * `new ScalarDocListProjectDomainResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocListProjectDomainResponse::with(customDomain: ..., scalarDomain: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocListProjectDomainResponse)
     *   ->withCustomDomain(...)
     *   ->withScalarDomain(...)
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
        ?string $customDomain,
        ?string $scalarDomain,
    ): self {
        $self = new self();

        $self['customDomain'] = $customDomain;
        $self['scalarDomain'] = $scalarDomain;

        return $self;
    }

    public function withCustomDomain(?string $customDomain): self
    {
        $self = clone $this;
        $self['customDomain'] = $customDomain;

        return $self;
    }

    public function withScalarDomain(?string $scalarDomain): self
    {
        $self = clone $this;
        $self['scalarDomain'] = $scalarDomain;

        return $self;
    }
}
