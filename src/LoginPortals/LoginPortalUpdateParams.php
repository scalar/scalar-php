<?php

declare(strict_types=1);

namespace ScalarSdk\LoginPortals;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Update metadata for a login portal.
 *
 * @see ScalarSdk\Services\LoginPortalsService::update()
 *
 * @phpstan-type LoginPortalUpdateParamsShape = array{title?: string|null}
 */
final class LoginPortalUpdateParams implements BaseModel
{
    /** @use SdkModel<LoginPortalUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?string $title;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $title = null): self
    {
        $self = new self();

        null !== $title && ($self['title'] = $title);

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
