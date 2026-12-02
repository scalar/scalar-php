<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ScalarDocUpdateProjectConfigResponseShape = array{
 *   baseToken: string, commitSha: string|null, ref: string
 * }
 */
final class ScalarDocUpdateProjectConfigResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocUpdateProjectConfigResponseShape> */
    use SdkModel;

    #[Required]
    public string $baseToken;

    #[Required]
    public ?string $commitSha;

    #[Required]
    public string $ref;

    /**
     * `new ScalarDocUpdateProjectConfigResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocUpdateProjectConfigResponse::with(
     *   baseToken: ..., commitSha: ..., ref: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocUpdateProjectConfigResponse)
     *   ->withBaseToken(...)
     *   ->withCommitSha(...)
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
        ?string $commitSha,
        string $ref,
    ): self {
        $self = new self();

        $self['baseToken'] = $baseToken;
        $self['commitSha'] = $commitSha;
        $self['ref'] = $ref;

        return $self;
    }

    public function withBaseToken(string $baseToken): self
    {
        $self = clone $this;
        $self['baseToken'] = $baseToken;

        return $self;
    }

    public function withCommitSha(?string $commitSha): self
    {
        $self = clone $this;
        $self['commitSha'] = $commitSha;

        return $self;
    }

    public function withRef(string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
