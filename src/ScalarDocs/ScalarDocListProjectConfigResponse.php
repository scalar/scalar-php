<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ScalarDocListProjectConfigResponseShape = array{
 *   baseToken: string, content: string, path: string, ref: string
 * }
 */
final class ScalarDocListProjectConfigResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocListProjectConfigResponseShape> */
    use SdkModel;

    #[Required]
    public string $baseToken;

    #[Required]
    public string $content;

    #[Required]
    public string $path;

    #[Required]
    public string $ref;

    /**
     * `new ScalarDocListProjectConfigResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocListProjectConfigResponse::with(
     *   baseToken: ..., content: ..., path: ..., ref: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocListProjectConfigResponse)
     *   ->withBaseToken(...)
     *   ->withContent(...)
     *   ->withPath(...)
     *   ->withRef(...)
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
        string $baseToken,
        string $content,
        string $path,
        string $ref,
    ): self {
        $self = new self();

        $self['baseToken'] = $baseToken;
        $self['content'] = $content;
        $self['path'] = $path;
        $self['ref'] = $ref;

        return $self;
    }

    public function withBaseToken(string $baseToken): self
    {
        $self = clone $this;
        $self['baseToken'] = $baseToken;

        return $self;
    }

    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    public function withRef(string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
