<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create an API document.
 *
 * @see ScalarSdk\Services\RegistryService::createAPIDocument()
 *
 * @phpstan-type RegistryCreateAPIDocumentParamsShape = array{
 *   document: string,
 *   slug: string,
 *   title: string,
 *   version: string,
 *   description?: string|null,
 *   isPrivate?: bool|null,
 *   ruleset?: string|null,
 * }
 */
final class RegistryCreateAPIDocumentParams implements BaseModel
{
    /** @use SdkModel<RegistryCreateAPIDocumentParamsShape> */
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

    #[Optional]
    public ?string $ruleset;

    /**
     * `new RegistryCreateAPIDocumentParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryCreateAPIDocumentParams::with(
     *   document: ..., slug: ..., title: ..., version: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryCreateAPIDocumentParams)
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
        ?string $ruleset = null,
    ): self {
        $self = new self();

        $self['document'] = $document;
        $self['slug'] = $slug;
        $self['title'] = $title;
        $self['version'] = $version;

        null !== $description && ($self['description'] = $description);
        null !== $isPrivate && ($self['isPrivate'] = $isPrivate);
        null !== $ruleset && ($self['ruleset'] = $ruleset);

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

    public function withRuleset(string $ruleset): self
    {
        $self = clone $this;
        $self['ruleset'] = $ruleset;

        return $self;
    }
}
