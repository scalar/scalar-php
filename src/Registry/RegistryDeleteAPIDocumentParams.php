<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Delete an API document and all versions.
 *
 * @see ScalarSdk\Services\RegistryService::deleteAPIDocument()
 *
 * @phpstan-type RegistryDeleteAPIDocumentParamsShape = array{namespace: string}
 */
final class RegistryDeleteAPIDocumentParams implements BaseModel
{
    /** @use SdkModel<RegistryDeleteAPIDocumentParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $namespace;

    /**
     * `new RegistryDeleteAPIDocumentParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryDeleteAPIDocumentParams::with(namespace: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryDeleteAPIDocumentParams)->withNamespace(...)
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
