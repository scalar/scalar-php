<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a schema in a namespace.
 *
 * @see ScalarSdk\Services\SchemasService::create()
 *
 * @phpstan-type SchemaCreateParamsShape = array{
 *   document: string,
 *   slug: string,
 *   title: string,
 *   version: string,
 *   description?: string|null,
 *   isPrivate?: bool|null,
 * }
 */
final class SchemaCreateParams implements BaseModel
{
    /** @use SdkModel<SchemaCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $document;

    #[Required]
    public string $slug;

    #[Required]
    public string $title;

    #[Required]
    public string $version;

    #[Optional]
    public ?string $description;

    #[Optional]
    public ?bool $isPrivate;

    /**
     * `new SchemaCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SchemaCreateParams::with(document: ..., slug: ..., title: ..., version: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SchemaCreateParams)
     *   ->withDocument(...)
     *   ->withSlug(...)
     *   ->withTitle(...)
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
        string $document,
        string $slug,
        string $title,
        string $version,
        ?string $description = null,
        ?bool $isPrivate = null,
    ): self {
        $self = new self();

        $self['document'] = $document;
        $self['slug'] = $slug;
        $self['title'] = $title;
        $self['version'] = $version;

        null !== $description && ($self['description'] = $description);
        null !== $isPrivate && ($self['isPrivate'] = $isPrivate);

        return $self;
    }

    public function withDocument(string $document): self
    {
        $self = clone $this;
        $self['document'] = $document;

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

    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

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
}
