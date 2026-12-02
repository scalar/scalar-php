<?php

declare(strict_types=1);

namespace ScalarSdk\AccessGroups\Domains;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Allow an exact email domain in a group. Requires docs edit permission. A group supports up to 1000 domains.
 *
 * @see ScalarSdk\Services\AccessGroups\DomainsService::create()
 *
 * @phpstan-type DomainCreateParamsShape = array{domain: string}
 */
final class DomainCreateParams implements BaseModel
{
    /** @use SdkModel<DomainCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $domain;

    /**
     * `new DomainCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DomainCreateParams::with(domain: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DomainCreateParams)->withDomain(...)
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
    public static function with(string $domain): self
    {
        $self = new self();

        $self['domain'] = $domain;

        return $self;
    }

    public function withDomain(string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }
}
