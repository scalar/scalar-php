<?php

declare(strict_types=1);

namespace ScalarSdk\Authentication;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type AuthenticationExchangePersonalTokenResponseShape = array{
 *   accessToken: string
 * }
 */
final class AuthenticationExchangePersonalTokenResponse implements BaseModel
{
    /** @use SdkModel<AuthenticationExchangePersonalTokenResponseShape> */
    use SdkModel;

    #[Required]
    public string $accessToken;

    /**
     * `new AuthenticationExchangePersonalTokenResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AuthenticationExchangePersonalTokenResponse::with(accessToken: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AuthenticationExchangePersonalTokenResponse)->withAccessToken(...)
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
    public static function with(string $accessToken): self
    {
        $self = new self();

        $self['accessToken'] = $accessToken;

        return $self;
    }

    public function withAccessToken(string $accessToken): self
    {
        $self = clone $this;
        $self['accessToken'] = $accessToken;

        return $self;
    }
}
