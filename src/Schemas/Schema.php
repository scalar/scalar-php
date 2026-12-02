<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ManagedSchemaVersionShape from \ScalarSdk\Schemas\ManagedSchemaVersion
 *
 * @phpstan-type SchemaShape = array{
 *   description: string,
 *   isPrivate: bool,
 *   namespace: string,
 *   slug: string,
 *   title: string,
 *   uid: string,
 *   versions: list<ManagedSchemaVersion|ManagedSchemaVersionShape>,
 * }
 */
final class Schema implements BaseModel
{
    /** @use SdkModel<SchemaShape> */
    use SdkModel;

    #[Required]
    public string $description;

    #[Required]
    public bool $isPrivate;

    #[Required]
    public string $namespace;

    #[Required]
    public string $slug;

    #[Required]
    public string $title;

    #[Required]
    public string $uid;

    /** @var list<ManagedSchemaVersion> $versions */
    #[Required(list: ManagedSchemaVersion::class)]
    public array $versions;

    /**
     * `new Schema()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Schema::with(
     *   description: ...,
     *   isPrivate: ...,
     *   namespace: ...,
     *   slug: ...,
     *   title: ...,
     *   uid: ...,
     *   versions: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Schema)
     *   ->withDescription(...)
     *   ->withIsPrivate(...)
     *   ->withNamespace(...)
     *   ->withSlug(...)
     *   ->withTitle(...)
     *   ->withUID(...)
     *   ->withVersions(...)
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
     * @param list<ManagedSchemaVersion|ManagedSchemaVersionShape> $versions
     */
    public static function with(
        string $description,
        bool $isPrivate,
        string $namespace,
        string $slug,
        string $title,
        string $uid,
        array $versions,
    ): self {
        $self = new self();

        $self['description'] = $description;
        $self['isPrivate'] = $isPrivate;
        $self['namespace'] = $namespace;
        $self['slug'] = $slug;
        $self['title'] = $title;
        $self['uid'] = $uid;
        $self['versions'] = $versions;

        return $self;
    }

    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withIsPrivate(bool $isPrivate): self
    {
        $self = clone $this;
        $self['isPrivate'] = $isPrivate;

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

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    /**
     * @param list<ManagedSchemaVersion|ManagedSchemaVersionShape> $versions
     */
    public function withVersions(array $versions): self
    {
        $self = clone $this;
        $self['versions'] = $versions;

        return $self;
    }
}
