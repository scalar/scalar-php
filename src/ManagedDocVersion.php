<?php

declare(strict_types=1);

namespace ScalarSdk;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\ManagedDocVersion\EmbedStatus;
use ScalarSdk\ManagedDocVersion\Tool;

/**
 * @phpstan-import-type ToolShape from \ScalarSdk\ManagedDocVersion\Tool
 *
 * @phpstan-type ManagedDocVersionShape = array{
 *   createdAt: float,
 *   embedStatus: null|EmbedStatus|value-of<EmbedStatus>,
 *   endpointCount: int|null,
 *   tags: list<string>,
 *   uid: string,
 *   upgraded: bool,
 *   version: string,
 *   jsonSha?: string|null,
 *   tools?: list<Tool|ToolShape>|null,
 *   yamlSha?: string|null,
 * }
 */
final class ManagedDocVersion implements BaseModel
{
    /** @use SdkModel<ManagedDocVersionShape> */
    use SdkModel;

    #[Required]
    public float $createdAt;

    /** @var value-of<EmbedStatus>|null $embedStatus */
    #[Required(enum: EmbedStatus::class)]
    public ?string $embedStatus;

    #[Required]
    public ?int $endpointCount;

    /** @var list<string> $tags */
    #[Required(list: 'string')]
    public array $tags;

    #[Required]
    public string $uid;

    #[Required]
    public bool $upgraded;

    #[Required]
    public string $version;

    #[Optional]
    public ?string $jsonSha;

    /** @var list<Tool>|null $tools */
    #[Optional(list: Tool::class)]
    public ?array $tools;

    #[Optional]
    public ?string $yamlSha;

    /**
     * `new ManagedDocVersion()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedDocVersion::with(
     *   createdAt: ...,
     *   embedStatus: ...,
     *   endpointCount: ...,
     *   tags: ...,
     *   uid: ...,
     *   upgraded: ...,
     *   version: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedDocVersion)
     *   ->withCreatedAt(...)
     *   ->withEmbedStatus(...)
     *   ->withEndpointCount(...)
     *   ->withTags(...)
     *   ->withUID(...)
     *   ->withUpgraded(...)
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
     *
     * @param EmbedStatus|value-of<EmbedStatus>|null $embedStatus
     * @param list<string> $tags
     * @param list<Tool|ToolShape>|null $tools
     */
    public static function with(
        float $createdAt,
        EmbedStatus|string|null $embedStatus,
        ?int $endpointCount,
        array $tags,
        string $uid,
        bool $upgraded,
        string $version,
        ?string $jsonSha = null,
        ?array $tools = null,
        ?string $yamlSha = null,
    ): self {
        $self = new self();

        $self['createdAt'] = $createdAt;
        $self['embedStatus'] = $embedStatus;
        $self['endpointCount'] = $endpointCount;
        $self['tags'] = $tags;
        $self['uid'] = $uid;
        $self['upgraded'] = $upgraded;
        $self['version'] = $version;

        null !== $jsonSha && ($self['jsonSha'] = $jsonSha);
        null !== $tools && ($self['tools'] = $tools);
        null !== $yamlSha && ($self['yamlSha'] = $yamlSha);

        return $self;
    }

    public function withCreatedAt(float $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param EmbedStatus|value-of<EmbedStatus>|null $embedStatus
     */
    public function withEmbedStatus(EmbedStatus|string|null $embedStatus): self
    {
        $self = clone $this;
        $self['embedStatus'] = $embedStatus;

        return $self;
    }

    public function withEndpointCount(?int $endpointCount): self
    {
        $self = clone $this;
        $self['endpointCount'] = $endpointCount;

        return $self;
    }

    /**
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withUpgraded(bool $upgraded): self
    {
        $self = clone $this;
        $self['upgraded'] = $upgraded;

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

    /**
     * @param list<Tool|ToolShape> $tools
     */
    public function withTools(array $tools): self
    {
        $self = clone $this;
        $self['tools'] = $tools;

        return $self;
    }

    public function withYamlSha(string $yamlSha): self
    {
        $self = clone $this;
        $self['yamlSha'] = $yamlSha;

        return $self;
    }
}
