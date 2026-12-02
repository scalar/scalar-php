<?php

declare(strict_types=1);

namespace ScalarSdk\Mcp\Servers;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create an MCP server linking the API documents of the named versions and the named docs projects. The server builds from each linked document’s versions, not only the version named.
 *
 * @see ScalarSdk\Services\Mcp\ServersService::create()
 *
 * @phpstan-type ServerCreateParamsShape = array{
 *   name: string,
 *   projectUIDs?: list<string>|null,
 *   slug?: string|null,
 *   versionUIDs?: list<string>|null,
 * }
 */
final class ServerCreateParams implements BaseModel
{
    /** @use SdkModel<ServerCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $name;

    /** @var list<string>|null $projectUIDs */
    #[Optional('projectUids', list: 'string')]
    public ?array $projectUIDs;

    #[Optional]
    public ?string $slug;

    /** @var list<string>|null $versionUIDs */
    #[Optional('versionUids', list: 'string')]
    public ?array $versionUIDs;

    /**
     * `new ServerCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServerCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServerCreateParams)->withName(...)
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
     * @param list<string>|null $projectUIDs
     * @param list<string>|null $versionUIDs
     */
    public static function with(
        string $name,
        ?array $projectUIDs = null,
        ?string $slug = null,
        ?array $versionUIDs = null,
    ): self {
        $self = new self();

        $self['name'] = $name;

        null !== $projectUIDs && ($self['projectUIDs'] = $projectUIDs);
        null !== $slug && ($self['slug'] = $slug);
        null !== $versionUIDs && ($self['versionUIDs'] = $versionUIDs);

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param list<string> $projectUIDs
     */
    public function withProjectUIDs(array $projectUIDs): self
    {
        $self = clone $this;
        $self['projectUIDs'] = $projectUIDs;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    /**
     * @param list<string> $versionUIDs
     */
    public function withVersionUIDs(array $versionUIDs): self
    {
        $self = clone $this;
        $self['versionUIDs'] = $versionUIDs;

        return $self;
    }
}
