<?php

declare(strict_types=1);

namespace ScalarSdk\Schemas;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Delete a schema and all related versions.
 *
 * @see ScalarSdk\Services\SchemasService::delete()
 *
 * @phpstan-type SchemaDeleteParamsShape = array{namespace: string}
 */
final class SchemaDeleteParams implements BaseModel
{
    /** @use SdkModel<SchemaDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * `new SchemaDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SchemaDeleteParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SchemaDeleteParams)->withNamespace(...)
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
