<?php

declare(strict_types=1);

namespace ScalarSdk\Authentication;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type TeamSummaryShape = array{
 *   name: string, uid: string, imageURI?: string|null
 * }
 */
final class TeamSummary implements BaseModel
{
    /** @use SdkModel<TeamSummaryShape> */
    use SdkModel;

    #[Required]
    public string $name;

    #[Required]
    public string $uid;

    #[Optional('imageUri')]
    public ?string $imageURI;

    /**
     * `new TeamSummary()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TeamSummary::with(name: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TeamSummary)->withName(...)->withUID(...)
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
        string $name,
        string $uid,
        ?string $imageURI = null,
    ): self {
        $self = new self();

        $self['name'] = $name;
        $self['uid'] = $uid;

        null !== $imageURI && ($self['imageURI'] = $imageURI);

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withImageURI(string $imageURI): self
    {
        $self = clone $this;
        $self['imageURI'] = $imageURI;

        return $self;
    }
}
