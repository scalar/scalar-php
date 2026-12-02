<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ScalarDocPublishGuideResponseShape = array{publishUID: string}
 */
final class ScalarDocPublishGuideResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocPublishGuideResponseShape> */
    use SdkModel;

    #[Required('publishUid')]
    public string $publishUID;

    /**
     * `new ScalarDocPublishGuideResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocPublishGuideResponse::with(publishUID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocPublishGuideResponse)->withPublishUID(...)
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
