<?php

declare(strict_types=1);

namespace ScalarSdk\AccessGroups\Domains;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Remove an exact email domain from a group. Requires docs edit permission. Other allowed domains and emails are preserved.
 *
 * @see ScalarSdk\Services\AccessGroups\DomainsService::delete()
 *
 * @phpstan-type DomainDeleteParamsShape = array{domain: string}
 */
final class DomainDeleteParams implements BaseModel
{
    /** @use SdkModel<DomainDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $domain;

    /**
     * `new DomainDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DomainDeleteParams::with(domain: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DomainDeleteParams)->withDomain(...)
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
