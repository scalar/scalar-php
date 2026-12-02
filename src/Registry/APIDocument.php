<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\ManagedDocVersion;

/**
 * @phpstan-import-type ManagedDocVersionShape from \ScalarSdk\ManagedDocVersion
 *
 * @phpstan-type APIDocumentShape = array{
 *   description: string,
 *   isPrivate: bool,
 *   namespace: string,
 *   slug: string,
 *   tags: mixed,
 *   title: string,
 *   uid: string,
 *   version: string,
 *   versions: list<ManagedDocVersion|ManagedDocVersionShape>,
 * }
 */
final class APIDocument implements BaseModel
{
    /** @use SdkModel<APIDocumentShape> */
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
    public mixed $tags;

    #[Required]
    public string $title;

    #[Required]
    public string $uid;

    #[Required]
    public string $version;

    /** @var list<ManagedDocVersion> $versions */
    #[Required(list: ManagedDocVersion::class)]
    public array $versions;

    /**
     * `new APIDocument()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * APIDocument::with(
     *   description: ...,
     *   isPrivate: ...,
     *   namespace: ...,
     *   slug: ...,
     *   tags: ...,
     *   title: ...,
     *   uid: ...,
     *   version: ...,
     *   versions: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new APIDocument)
     *   ->withDescription(...)
     *   ->withIsPrivate(...)
     *   ->withNamespace(...)
     *   ->withSlug(...)
     *   ->withTags(...)
     *   ->withTitle(...)
     *   ->withUID(...)
     *   ->withVersion(...)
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
     * @param list<ManagedDocVersion|ManagedDocVersionShape> $versions
     */
    public static function with(
        string $description,
        bool $isPrivate,
        string $namespace,
        string $slug,
        mixed $tags,
        string $title,
        string $uid,
        string $version,
        array $versions,
    ): self {
        $self = new self();

        $self['description'] = $description;
        $self['isPrivate'] = $isPrivate;
        $self['namespace'] = $namespace;
        $self['slug'] = $slug;
        $self['tags'] = $tags;
        $self['title'] = $title;
        $self['uid'] = $uid;
        $self['version'] = $version;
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

    public function withTags(mixed $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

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

    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }

    /**
     * @param list<ManagedDocVersion|ManagedDocVersionShape> $versions
     */
    public function withVersions(array $versions): self
    {
        $self = clone $this;
        $self['versions'] = $versions;

        return $self;
    }
}
