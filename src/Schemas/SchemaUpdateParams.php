<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Update schema metadata.
 *
 * @see ScalarSdk\Services\SchemasService::update()
 *
 * @phpstan-type SchemaUpdateParamsShape = array{
 *   namespace: string,
 *   description?: string|null,
 *   isPrivate?: bool|null,
 *   title?: string|null,
 * }
 */
final class SchemaUpdateParams implements BaseModel
{
    /** @use SdkModel<SchemaUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Optional]
    public ?string $description;

    #[Optional]
    public ?bool $isPrivate;

    #[Optional]
    public ?string $title;

    /**
     * `new SchemaUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SchemaUpdateParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SchemaUpdateParams)->withNamespace(...)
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
        string $namespace,
        ?string $description = null,
        ?bool $isPrivate = null,
        ?string $title = null,
    ): self {
        $self = new self();

        $self['namespace'] = $namespace;

        null !== $description && ($self['description'] = $description);
        null !== $isPrivate && ($self['isPrivate'] = $isPrivate);
        null !== $title && ($self['title'] = $title);

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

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

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
