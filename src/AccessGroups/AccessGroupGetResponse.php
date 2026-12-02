<?php

declare(strict_types=1);

namespace ScalarSdk\AccessGroups;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type AccessGroupGetResponseShape = array{
 *   allowedDomains: mixed,
 *   allowedEmails: mixed,
 *   name: string,
 *   slug: string,
 *   uid: string,
 * }
 */
final class AccessGroupGetResponse implements BaseModel
{
    /** @use SdkModel<AccessGroupGetResponseShape> */
    use SdkModel;

    #[Required]
    public mixed $allowedDomains;

    #[Required]
    public mixed $allowedEmails;

    #[Required]
    public string $name;

    #[Required]
    public string $slug;

    #[Required]
    public string $uid;

    /**
     * `new AccessGroupGetResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AccessGroupGetResponse::with(
     *   allowedDomains: ..., allowedEmails: ..., name: ..., slug: ..., uid: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AccessGroupGetResponse)
     *   ->withAllowedDomains(...)
     *   ->withAllowedEmails(...)
     *   ->withName(...)
     *   ->withSlug(...)
     *   ->withUID(...)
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
        mixed $allowedDomains,
        mixed $allowedEmails,
        string $name,
        string $slug,
        string $uid,
    ): self {
        $self = new self();

        $self['allowedDomains'] = $allowedDomains;
        $self['allowedEmails'] = $allowedEmails;
        $self['name'] = $name;
        $self['slug'] = $slug;
        $self['uid'] = $uid;

        return $self;
    }

    public function withAllowedDomains(mixed $allowedDomains): self
    {
        $self = clone $this;
        $self['allowedDomains'] = $allowedDomains;

        return $self;
    }

    public function withAllowedEmails(mixed $allowedEmails): self
    {
        $self = clone $this;
        $self['allowedEmails'] = $allowedEmails;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }
}
