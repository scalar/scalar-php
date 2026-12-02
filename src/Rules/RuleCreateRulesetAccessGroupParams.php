<?php

declare(strict_types=1);

namespace ScalarSdk\Rules;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Grant an access group to a rule.
 *
 * @see ScalarSdk\Services\RulesService::createRulesetAccessGroup()
 *
 * @phpstan-type RuleCreateRulesetAccessGroupParamsShape = array{
 *   namespace: string, accessGroupSlug: string
 * }
 */
final class RuleCreateRulesetAccessGroupParams implements BaseModel
{
    /** @use SdkModel<RuleCreateRulesetAccessGroupParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    #[Required]
    public string $accessGroupSlug;

    /**
     * `new RuleCreateRulesetAccessGroupParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RuleCreateRulesetAccessGroupParams::with(namespace: ..., accessGroupSlug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RuleCreateRulesetAccessGroupParams)
     *   ->withNamespace(...)
     *   ->withAccessGroupSlug(...)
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
        string $accessGroupSlug,
    ): self {
        $self = new self();

        $self['namespace'] = $namespace;
        $self['accessGroupSlug'] = $accessGroupSlug;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withAccessGroupSlug(string $accessGroupSlug): self
    {
        $self = clone $this;
        $self['accessGroupSlug'] = $accessGroupSlug;

        return $self;
    }
}
