<?php

declare(strict_types=1);

namespace ScalarSdk\Rules;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a rule in a namespace.
 *
 * @see ScalarSdk\Services\RulesService::createRuleset()
 *
 * @phpstan-type RuleCreateRulesetParamsShape = array{
 *   document: string,
 *   slug: string,
 *   title: string,
 *   description?: string|null,
 *   isPrivate?: bool|null,
 * }
 */
final class RuleCreateRulesetParams implements BaseModel
{
    /** @use SdkModel<RuleCreateRulesetParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $document;

    #[Required]
    public string $slug;

    #[Required]
    public string $title;

    #[Optional]
    public ?string $description;

    #[Optional]
    public ?bool $isPrivate;

    /**
     * `new RuleCreateRulesetParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RuleCreateRulesetParams::with(document: ..., slug: ..., title: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RuleCreateRulesetParams)->withDocument(...)->withSlug(...)->withTitle(...)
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
        ?string $description = null,
        ?bool $isPrivate = null,
    ): self {
        $self = new self();

        $self['document'] = $document;
        $self['slug'] = $slug;
        $self['title'] = $title;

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
