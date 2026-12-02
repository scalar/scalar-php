<?php

declare(strict_types=1);

namespace ScalarSdk\LoginPortals;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type LoginPortalEmailShape = array{
 *   buttonBackground: string,
 *   buttonColor: string,
 *   buttonText: string,
 *   cardBackground: string,
 *   cardColor: string,
 *   logo: string,
 *   logoSize: string,
 *   mainBackground: string,
 *   mainColor: string,
 *   message: string,
 *   title: string,
 * }
 */
final class LoginPortalEmail implements BaseModel
{
    /** @use SdkModel<LoginPortalEmailShape> */
    use SdkModel;

    #[Required]
    public string $buttonBackground;

    #[Required]
    public string $buttonColor;

    #[Required]
    public string $buttonText;

    #[Required]
    public string $cardBackground;

    #[Required]
    public string $cardColor;

    #[Required]
    public string $logo;

    #[Required]
    public string $logoSize;

    #[Required]
    public string $mainBackground;

    #[Required]
    public string $mainColor;

    #[Required]
    public string $message;

    #[Required]
    public string $title;

    /**
     * `new LoginPortalEmail()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoginPortalEmail::with(
     *   buttonBackground: ...,
     *   buttonColor: ...,
     *   buttonText: ...,
     *   cardBackground: ...,
     *   cardColor: ...,
     *   logo: ...,
     *   logoSize: ...,
     *   mainBackground: ...,
     *   mainColor: ...,
     *   message: ...,
     *   title: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoginPortalEmail)
     *   ->withButtonBackground(...)
     *   ->withButtonColor(...)
     *   ->withButtonText(...)
     *   ->withCardBackground(...)
     *   ->withCardColor(...)
     *   ->withLogo(...)
     *   ->withLogoSize(...)
     *   ->withMainBackground(...)
     *   ->withMainColor(...)
     *   ->withMessage(...)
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
        string $buttonBackground,
        string $buttonColor,
        string $buttonText,
        string $cardBackground,
        string $cardColor,
        string $logo,
        string $logoSize,
        string $mainBackground,
        string $mainColor,
        string $message,
        string $title,
    ): self {
        $self = new self();

        $self['buttonBackground'] = $buttonBackground;
        $self['buttonColor'] = $buttonColor;
        $self['buttonText'] = $buttonText;
        $self['cardBackground'] = $cardBackground;
        $self['cardColor'] = $cardColor;
        $self['logo'] = $logo;
        $self['logoSize'] = $logoSize;
        $self['mainBackground'] = $mainBackground;
        $self['mainColor'] = $mainColor;
        $self['message'] = $message;
        $self['title'] = $title;

        return $self;
    }

    public function withButtonBackground(string $buttonBackground): self
    {
        $self = clone $this;
        $self['buttonBackground'] = $buttonBackground;

        return $self;
    }

    public function withButtonColor(string $buttonColor): self
    {
        $self = clone $this;
        $self['buttonColor'] = $buttonColor;

        return $self;
    }

    public function withButtonText(string $buttonText): self
    {
        $self = clone $this;
        $self['buttonText'] = $buttonText;

        return $self;
    }

    public function withCardBackground(string $cardBackground): self
    {
        $self = clone $this;
        $self['cardBackground'] = $cardBackground;

        return $self;
    }

    public function withCardColor(string $cardColor): self
    {
        $self = clone $this;
        $self['cardColor'] = $cardColor;

        return $self;
    }

    public function withLogo(string $logo): self
    {
        $self = clone $this;
        $self['logo'] = $logo;

        return $self;
    }

    public function withLogoSize(string $logoSize): self
    {
        $self = clone $this;
        $self['logoSize'] = $logoSize;

        return $self;
    }

    public function withMainBackground(string $mainBackground): self
    {
        $self = clone $this;
        $self['mainBackground'] = $mainBackground;

        return $self;
    }

    public function withMainColor(string $mainColor): self
    {
        $self = clone $this;
        $self['mainColor'] = $mainColor;

        return $self;
    }

    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
