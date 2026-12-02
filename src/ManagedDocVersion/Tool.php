<?php

declare(strict_types=1);

namespace ScalarSdk\ManagedDocVersion;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\ManagedDocVersion\Tool\EnabledTool;

/**
 * @phpstan-type ToolShape = array{
 *   enabledTools: list<EnabledTool|value-of<EnabledTool>>,
 *   method: string,
 *   path: string,
 * }
 */
final class Tool implements BaseModel
{
    /** @use SdkModel<ToolShape> */
    use SdkModel;

    /** @var list<value-of<EnabledTool>> $enabledTools */
    #[Required(list: EnabledTool::class)]
    public array $enabledTools;

    #[Required]
    public string $method;

    #[Required]
    public string $path;

    /**
     * `new Tool()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Tool::with(enabledTools: ..., method: ..., path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Tool)->withEnabledTools(...)->withMethod(...)->withPath(...)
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
     * @param list<EnabledTool|value-of<EnabledTool>> $enabledTools
     */
    public static function with(
        array $enabledTools,
        string $method,
        string $path,
    ): self {
        $self = new self();

        $self['enabledTools'] = $enabledTools;
        $self['method'] = $method;
        $self['path'] = $path;

        return $self;
    }

    /**
     * @param list<EnabledTool|value-of<EnabledTool>> $enabledTools
     */
    public function withEnabledTools(array $enabledTools): self
    {
        $self = clone $this;
        $self['enabledTools'] = $enabledTools;

        return $self;
    }

    public function withMethod(string $method): self
    {
        $self = clone $this;
        $self['method'] = $method;

        return $self;
    }

    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }
}
