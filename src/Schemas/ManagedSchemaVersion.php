<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type ManagedSchemaVersionShape = array{
 *   createdAt: int,
 *   uid: string,
 *   updatedAt: int,
 *   version: string,
 *   jsonSha?: string|null,
 *   yamlSha?: string|null,
 * }
 */
final class ManagedSchemaVersion implements BaseModel
{
    /** @use SdkModel<ManagedSchemaVersionShape> */
    use SdkModel;

    #[Required]
    public int $createdAt;

    #[Required]
    public string $uid;

    #[Required]
    public int $updatedAt;

    #[Required]
    public string $version;

    #[Optional]
    public ?string $jsonSha;

    #[Optional]
    public ?string $yamlSha;

    /**
     * `new ManagedSchemaVersion()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedSchemaVersion::with(
     *   createdAt: ..., uid: ..., updatedAt: ..., version: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedSchemaVersion)
     *   ->withCreatedAt(...)
     *   ->withUID(...)
     *   ->withUpdatedAt(...)
     *   ->withVersion(...)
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
        int $createdAt,
        string $uid,
        int $updatedAt,
        string $version,
        ?string $jsonSha = null,
        ?string $yamlSha = null,
    ): self {
        $self = new self();

        $self['createdAt'] = $createdAt;
        $self['uid'] = $uid;
        $self['updatedAt'] = $updatedAt;
        $self['version'] = $version;

        null !== $jsonSha && ($self['jsonSha'] = $jsonSha);
        null !== $yamlSha && ($self['yamlSha'] = $yamlSha);

        return $self;
    }

    public function withCreatedAt(int $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withUpdatedAt(int $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }

    public function withJsonSha(string $jsonSha): self
    {
        $self = clone $this;
        $self['jsonSha'] = $jsonSha;

        return $self;
    }

    public function withYamlSha(string $yamlSha): self
    {
        $self = clone $this;
        $self['yamlSha'] = $yamlSha;

        return $self;
    }
}
