<?php

declare(strict_types=1);

namespace ScalarSdk\Rules;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Update rule metadata by slug.
 *
 * @see ScalarSdk\Services\RulesService::updateRuleset()
 *
 * @phpstan-type RuleUpdateRulesetParamsShape = array{
 *   pathnamespace: string,
 *   description?: string|null,
 *   isPrivate?: bool|null,
 *   bodynamespace?: string|null,
 *   slug?: string|null,
 *   title?: string|null,
 * }
 */
final class RuleUpdateRulesetParams implements BaseModel
{
    /** @use SdkModel<RuleUpdateRulesetParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $pathnamespace;

    #[Optional]
    public ?string $description;

    #[Optional]
    public ?bool $isPrivate;

    #[Optional('namespace')]
    public ?string $bodynamespace;

    #[Optional]
    public ?string $slug;

    #[Optional]
    public ?string $title;

    /**
     * `new RuleUpdateRulesetParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RuleUpdateRulesetParams::with(pathnamespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RuleUpdateRulesetParams)->withPathnamespace(...)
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
        string $pathnamespace,
        ?string $description = null,
        ?bool $isPrivate = null,
        ?string $bodynamespace = null,
        ?string $slug = null,
        ?string $title = null,
    ): self {
        $self = new self();

        $self['pathnamespace'] = $pathnamespace;

        null !== $description && ($self['description'] = $description);
        null !== $isPrivate && ($self['isPrivate'] = $isPrivate);
        null !== $bodynamespace && ($self['bodynamespace'] = $bodynamespace);
        null !== $slug && ($self['slug'] = $slug);
        null !== $title && ($self['title'] = $title);

        return $self;
    }

    public function withPathnamespace(string $pathnamespace): self
    {
        $self = clone $this;
        $self['pathnamespace'] = $pathnamespace;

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

    public function withBodynamespace(string $bodynamespace): self
    {
        $self = clone $this;
        $self['bodynamespace'] = $bodynamespace;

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
}
