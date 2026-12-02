<?php

declare(strict_types=1);

namespace ScalarSdk\LoginPortals;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a login portal for the current team.
 *
 * @see ScalarSdk\Services\LoginPortalsService::create()
 *
 * @phpstan-import-type LoginPortalEmailShape from \ScalarSdk\LoginPortals\LoginPortalEmail
 * @phpstan-import-type LoginPortalPageShape from \ScalarSdk\LoginPortals\LoginPortalPage
 *
 * @phpstan-type LoginPortalCreateParamsShape = array{
 *   email: LoginPortalEmail|LoginPortalEmailShape,
 *   page: LoginPortalPage|LoginPortalPageShape,
 *   slug: string,
 *   title: string,
 * }
 */
final class LoginPortalCreateParams implements BaseModel
{
    /** @use SdkModel<LoginPortalCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public LoginPortalEmail $email;

    #[Required]
    public LoginPortalPage $page;

    #[Required]
    public string $slug;

    #[Required]
    public string $title;

    /**
     * `new LoginPortalCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginPortalCreateParams::with(email: ..., page: ..., slug: ..., title: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginPortalCreateParams)
     *   ->withEmail(...)
     *   ->withPage(...)
     *   ->withSlug(...)
     *   ->withTitle(...)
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
    ): self {
        $self = new self();

        $self['email'] = $email;
        $self['page'] = $page;
        $self['slug'] = $slug;
        $self['title'] = $title;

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
}
