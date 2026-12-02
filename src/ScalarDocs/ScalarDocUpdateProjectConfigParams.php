<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Commit `scalar.config.json` straight to the project repository. Pass the `baseToken` from the read this edit was based on; a conflict means the file moved underneath it.
 *
 * @see ScalarSdk\Services\ScalarDocsService::updateProjectConfig()
 *
 * @phpstan-type ScalarDocUpdateProjectConfigParamsShape = array{
 *   content: string,
 *   baseToken?: string|null,
 *   message?: string|null,
 *   path?: string|null,
 *   ref?: string|null,
 * }
 */
final class ScalarDocUpdateProjectConfigParams implements BaseModel
{
    /** @use SdkModel<ScalarDocUpdateProjectConfigParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $content;

    #[Optional]
    public ?string $baseToken;

    #[Optional]
    public ?string $message;

    #[Optional]
    public ?string $path;

    #[Optional]
    public ?string $ref;

    /**
     * `new ScalarDocUpdateProjectConfigParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocUpdateProjectConfigParams::with(content: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocUpdateProjectConfigParams)->withContent(...)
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
        string $content,
        ?string $baseToken = null,
        ?string $message = null,
        ?string $path = null,
        ?string $ref = null,
    ): self {
        $self = new self();

        $self['content'] = $content;

        null !== $baseToken && ($self['baseToken'] = $baseToken);
        null !== $message && ($self['message'] = $message);
        null !== $path && ($self['path'] = $path);
        null !== $ref && ($self['ref'] = $ref);

        return $self;
    }

    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    public function withBaseToken(string $baseToken): self
    {
        $self = clone $this;
        $self['baseToken'] = $baseToken;

        return $self;
    }

    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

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
