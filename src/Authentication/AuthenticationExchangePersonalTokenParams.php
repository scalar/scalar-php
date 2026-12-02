<?php

declare(strict_types=1);

namespace ScalarSdk\Authentication;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Exchange an API key for an access token.
 *
 * @see ScalarSdk\Services\AuthenticationService::exchangePersonalToken()
 *
 * @phpstan-type AuthenticationExchangePersonalTokenParamsShape = array{
 *   personalToken: string
 * }
 */
final class AuthenticationExchangePersonalTokenParams implements BaseModel
{
    /** @use SdkModel<AuthenticationExchangePersonalTokenParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $personalToken;

    /**
     * `new AuthenticationExchangePersonalTokenParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AuthenticationExchangePersonalTokenParams::with(personalToken: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AuthenticationExchangePersonalTokenParams)->withPersonalToken(...)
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
    public static function with(string $personalToken): self
    {
        $self = new self();

        $self['personalToken'] = $personalToken;

        return $self;
    }

    public function withPersonalToken(string $personalToken): self
    {
        $self = clone $this;
        $self['personalToken'] = $personalToken;

        return $self;
    }
}
