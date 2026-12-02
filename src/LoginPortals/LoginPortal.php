<?php

declare(strict_types=1);

namespace ScalarSdk\LoginPortals;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type LoginPortalShape = array{slug: string, title: string, uid: string}
 */
final class LoginPortal implements BaseModel
{
    /** @use SdkModel<LoginPortalShape> */
    use SdkModel;

    #[Required]
    public string $slug;

    #[Required]
    public string $title;

    #[Required]
    public string $uid;

    /**
     * `new LoginPortal()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginPortal::with(slug: ..., title: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginPortal)->withSlug(...)->withTitle(...)->withUID(...)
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
    public static function with(string $slug, string $title, string $uid): self
    {
        $self = new self();

        $self['slug'] = $slug;
        $self['title'] = $title;
        $self['uid'] = $uid;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }
}
