<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ScalarDocPublishProjectResponseShape = array{publishUID: string}
 */
final class ScalarDocPublishProjectResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocPublishProjectResponseShape> */
    use SdkModel;

    #[Required('publishUid')]
    public string $publishUID;

    /**
     * `new ScalarDocPublishProjectResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocPublishProjectResponse::with(publishUID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocPublishProjectResponse)->withPublishUID(...)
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
    public static function with(string $publishUID): self
    {
        $self = new self();

        $self['publishUID'] = $publishUID;

        return $self;
    }

    public function withPublishUID(string $publishUID): self
    {
        $self = clone $this;
        $self['publishUID'] = $publishUID;

        return $self;
    }
}
