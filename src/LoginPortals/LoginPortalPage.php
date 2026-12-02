<?php

declare(strict_types=1);

namespace ScalarSdk\LoginPortals;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type LoginPortalPageShape = array{
 *   companyName: string,
 *   description: string,
 *   favicon: string,
 *   formDescription: string,
 *   formImage: string,
 *   formTitle: string,
 *   head: string,
 *   logo: string,
 *   logoURL: string,
 *   privacyLink: string,
 *   script: string,
 *   termsLink: string,
 *   theme: string,
 *   title: string,
 * }
 */
final class LoginPortalPage implements BaseModel
{
    /** @use SdkModel<LoginPortalPageShape> */
    use SdkModel;

    #[Required]
    public string $companyName;

    #[Required]
    public string $description;

    #[Required]
    public string $favicon;

    #[Required]
    public string $formDescription;

    #[Required]
    public string $formImage;

    #[Required]
    public string $formTitle;

    #[Required]
    public string $head;

    #[Required]
    public string $logo;

    #[Required]
    public string $logoURL;

    #[Required]
    public string $privacyLink;

    #[Required]
    public string $script;

    #[Required]
    public string $termsLink;

    #[Required]
    public string $theme;

    #[Required]
    public string $title;

    /**
     * `new LoginPortalPage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginPortalPage::with(
     *   companyName: ...,
     *   description: ...,
     *   favicon: ...,
     *   formDescription: ...,
     *   formImage: ...,
     *   formTitle: ...,
     *   head: ...,
     *   logo: ...,
     *   logoURL: ...,
     *   privacyLink: ...,
     *   script: ...,
     *   termsLink: ...,
     *   theme: ...,
     *   title: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginPortalPage)
     *   ->withCompanyName(...)
     *   ->withDescription(...)
     *   ->withFavicon(...)
     *   ->withFormDescription(...)
     *   ->withFormImage(...)
     *   ->withFormTitle(...)
     *   ->withHead(...)
     *   ->withLogo(...)
     *   ->withLogoURL(...)
     *   ->withPrivacyLink(...)
     *   ->withScript(...)
     *   ->withTermsLink(...)
     *   ->withTheme(...)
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
     */
    public static function with(
        string $companyName,
        string $description,
        string $favicon,
        string $formDescription,
        string $formImage,
        string $formTitle,
        string $head,
        string $logo,
        string $logoURL,
        string $privacyLink,
        string $script,
        string $termsLink,
        string $theme,
        string $title,
    ): self {
        $self = new self();

        $self['companyName'] = $companyName;
        $self['description'] = $description;
        $self['favicon'] = $favicon;
        $self['formDescription'] = $formDescription;
        $self['formImage'] = $formImage;
        $self['formTitle'] = $formTitle;
        $self['head'] = $head;
        $self['logo'] = $logo;
        $self['logoURL'] = $logoURL;
        $self['privacyLink'] = $privacyLink;
        $self['script'] = $script;
        $self['termsLink'] = $termsLink;
        $self['theme'] = $theme;
        $self['title'] = $title;

        return $self;
    }

    public function withCompanyName(string $companyName): self
    {
        $self = clone $this;
        $self['companyName'] = $companyName;

        return $self;
    }

    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withFavicon(string $favicon): self
    {
        $self = clone $this;
        $self['favicon'] = $favicon;

        return $self;
    }

    public function withFormDescription(string $formDescription): self
    {
        $self = clone $this;
        $self['formDescription'] = $formDescription;

        return $self;
    }

    public function withFormImage(string $formImage): self
    {
        $self = clone $this;
        $self['formImage'] = $formImage;

        return $self;
    }

    public function withFormTitle(string $formTitle): self
    {
        $self = clone $this;
        $self['formTitle'] = $formTitle;

        return $self;
    }

    public function withHead(string $head): self
    {
        $self = clone $this;
        $self['head'] = $head;

        return $self;
    }

    public function withLogo(string $logo): self
    {
        $self = clone $this;
        $self['logo'] = $logo;

        return $self;
    }

    public function withLogoURL(string $logoURL): self
    {
        $self = clone $this;
        $self['logoURL'] = $logoURL;

        return $self;
    }

    public function withPrivacyLink(string $privacyLink): self
    {
        $self = clone $this;
        $self['privacyLink'] = $privacyLink;

        return $self;
    }

    public function withScript(string $script): self
    {
        $self = clone $this;
        $self['script'] = $script;

        return $self;
    }

    public function withTermsLink(string $termsLink): self
    {
        $self = clone $this;
        $self['termsLink'] = $termsLink;

        return $self;
    }

    public function withTheme(string $theme): self
    {
        $self = clone $this;
        $self['theme'] = $theme;

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
