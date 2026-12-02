<?php

declare(strict_types=1);

namespace ScalarSdk\Rules;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Delete a rule by slug.
 *
 * @see ScalarSdk\Services\RulesService::deleteRuleset()
 *
 * @phpstan-type RuleDeleteRulesetParamsShape = array{namespace: string}
 */
final class RuleDeleteRulesetParams implements BaseModel
{
    /** @use SdkModel<RuleDeleteRulesetParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * `new RuleDeleteRulesetParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RuleDeleteRulesetParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RuleDeleteRulesetParams)->withNamespace(...)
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
    public static function with(string $namespace): self
    {
        $self = new self();

        $self['namespace'] = $namespace;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }
}
