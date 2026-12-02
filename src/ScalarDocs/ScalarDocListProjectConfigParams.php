<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Read `scalar.config.json` straight from the project repository, without cloning it. `baseToken` is the compare-and-swap handle for a later write.
 *
 * @see ScalarSdk\Services\ScalarDocsService::listProjectConfig()
 *
 * @phpstan-type ScalarDocListProjectConfigParamsShape = array{ref?: string|null}
 */
final class ScalarDocListProjectConfigParams implements BaseModel
{
    /** @use SdkModel<ScalarDocListProjectConfigParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?string $ref;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $ref = null): self
    {
        $self = new self();

        null !== $ref && ($self['ref'] = $ref);

        return $self;
    }

    public function withRef(string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
