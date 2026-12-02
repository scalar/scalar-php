<?php

declare(strict_types=1);

namespace ScalarSdk\Mcp\Servers;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Mcp\Servers\ServerListResponseItem\Environment;

/**
 * @phpstan-import-type EnvironmentShape from \ScalarSdk\Mcp\Servers\ServerListResponseItem\Environment
 *
 * @phpstan-type ServerListResponseItemShape = array{
 *   createdAt: int,
 *   domain: string|null,
 *   environments: list<Environment|EnvironmentShape>,
 *   name: string,
 *   namespace: string,
 *   slug: string,
 *   uid: string,
 *   updatedAt: int,
 * }
 */
final class ServerListResponseItem implements BaseModel
{
    /** @use SdkModel<ServerListResponseItemShape> */
    use SdkModel;

    #[Required]
    public int $createdAt;

    #[Required]
    public ?string $domain;

    /** @var list<Environment> $environments */
    #[Required(list: Environment::class)]
    public array $environments;

    #[Required]
    public string $name;

    #[Required]
    public string $namespace;

    #[Required]
    public string $slug;

    #[Required]
    public string $uid;

    #[Required]
    public int $updatedAt;

    /**
     * `new ServerListResponseItem()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ServerListResponseItem::with(
     *   createdAt: ...,
     *   domain: ...,
     *   environments: ...,
     *   name: ...,
     *   namespace: ...,
     *   slug: ...,
     *   uid: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ServerListResponseItem)
     *   ->withCreatedAt(...)
     *   ->withDomain(...)
     *   ->withEnvironments(...)
     *   ->withName(...)
     *   ->withNamespace(...)
     *   ->withSlug(...)
     *   ->withUID(...)
     *   ->withUpdatedAt(...)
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
     * @param list<Environment|EnvironmentShape> $environments
     */
    public static function with(
        int $createdAt,
        ?string $domain,
        array $environments,
        string $name,
        string $namespace,
        string $slug,
        string $uid,
        int $updatedAt,
    ): self {
        $self = new self();

        $self['createdAt'] = $createdAt;
        $self['domain'] = $domain;
        $self['environments'] = $environments;
        $self['name'] = $name;
        $self['namespace'] = $namespace;
        $self['slug'] = $slug;
        $self['uid'] = $uid;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    public function withCreatedAt(int $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withDomain(?string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }

    /**
     * @param list<Environment|EnvironmentShape> $environments
     */
    public function withEnvironments(array $environments): self
    {
        $self = clone $this;
        $self['environments'] = $environments;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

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
}
