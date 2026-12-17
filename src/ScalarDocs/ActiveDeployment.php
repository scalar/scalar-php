<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ActiveDeploymentShape = array{
 *   domain: string,
 *   publishedAt: int,
 *   uid: string,
 *   searchForAgentsEnabled?: bool|null,
 * }
 */
final class ActiveDeployment implements BaseModel
{
    /** @use SdkModel<ActiveDeploymentShape> */
    use SdkModel;

    #[Required]
    public string $domain;

    #[Required]
    public int $publishedAt;

    #[Required]
    public string $uid;

    #[Optional]
    public ?bool $searchForAgentsEnabled;

    /**
     * `new ActiveDeployment()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ActiveDeployment::with(domain: ..., publishedAt: ..., uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ActiveDeployment)->withDomain(...)->withPublishedAt(...)->withUID(...)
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
        string $domain,
        int $publishedAt,
        string $uid,
        ?bool $searchForAgentsEnabled = null,
    ): self {
        $self = new self();

        $self['domain'] = $domain;
        $self['publishedAt'] = $publishedAt;
        $self['uid'] = $uid;

        null !== $searchForAgentsEnabled && ($self['searchForAgentsEnabled'] =
            $searchForAgentsEnabled);

        return $self;
    }

    public function withDomain(string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }

    public function withPublishedAt(int $publishedAt): self
    {
        $self = clone $this;
        $self['publishedAt'] = $publishedAt;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withSearchForAgentsEnabled(bool $searchForAgentsEnabled): self
    {
        $self = clone $this;
        $self['searchForAgentsEnabled'] = $searchForAgentsEnabled;

        return $self;
    }
}
