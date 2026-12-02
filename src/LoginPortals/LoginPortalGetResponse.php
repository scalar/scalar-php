<?php

declare(strict_types=1);

namespace ScalarSdk\LoginPortals;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type LoginPortalEmailShape from \ScalarSdk\LoginPortals\LoginPortalEmail
 * @phpstan-import-type LoginPortalPageShape from \ScalarSdk\LoginPortals\LoginPortalPage
 *
 * @phpstan-type LoginPortalGetResponseShape = array{
 *   email: LoginPortalEmail|LoginPortalEmailShape,
 *   page: LoginPortalPage|LoginPortalPageShape,
 *   slug: string,
 *   title: string,
 *   uid: string,
 * }
 */
final class LoginPortalGetResponse implements BaseModel
{
    /** @use SdkModel<LoginPortalGetResponseShape> */
    use SdkModel;

    #[Required]
    public LoginPortalEmail $email;

    #[Required]
    public LoginPortalPage $page;

    #[Required]
    public string $slug;

    #[Required]
    public string $title;

    #[Required]
    public string $uid;

    /**
     * `new LoginPortalGetResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginPortalGetResponse::with(
     *   email: ..., page: ..., slug: ..., title: ..., uid: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginPortalGetResponse)
     *   ->withEmail(...)
     *   ->withPage(...)
     *   ->withSlug(...)
     *   ->withTitle(...)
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
     *
     * @param LoginPortalEmail|LoginPortalEmailShape $email
     * @param LoginPortalPage|LoginPortalPageShape $page
     */
    public static function with(
        LoginPortalEmail|array $email,
        LoginPortalPage|array $page,
        string $slug,
        string $title,
        string $uid,
    ): self {
        $self = new self();

        $self['email'] = $email;
        $self['page'] = $page;
        $self['slug'] = $slug;
        $self['title'] = $title;
        $self['uid'] = $uid;

        return $self;
    }

    /**
     * @param LoginPortalEmail|LoginPortalEmailShape $email
     */
    public function withEmail(LoginPortalEmail|array $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * @param LoginPortalPage|LoginPortalPageShape $page
     */
    public function withPage(LoginPortalPage|array $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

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
