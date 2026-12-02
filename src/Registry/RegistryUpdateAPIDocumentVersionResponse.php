<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type RegistryUpdateAPIDocumentVersionResponseShape = array{
 *   jsonSha: string, yamlSha: string
 * }
 */
final class RegistryUpdateAPIDocumentVersionResponse implements BaseModel
{
    /** @use SdkModel<RegistryUpdateAPIDocumentVersionResponseShape> */
    use SdkModel;

    #[Required]
    public string $jsonSha;

    #[Required]
    public string $yamlSha;

    /**
     * `new RegistryUpdateAPIDocumentVersionResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryUpdateAPIDocumentVersionResponse::with(jsonSha: ..., yamlSha: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryUpdateAPIDocumentVersionResponse)
     *   ->withJsonSha(...)
     *   ->withYamlSha(...)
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
    public static function with(string $jsonSha, string $yamlSha): self
    {
        $self = new self();

        $self['jsonSha'] = $jsonSha;
        $self['yamlSha'] = $yamlSha;

        return $self;
    }

    public function withJsonSha(string $jsonSha): self
    {
        $self = clone $this;
        $self['jsonSha'] = $jsonSha;

        return $self;
    }

    public function withYamlSha(string $yamlSha): self
    {
        $self = clone $this;
        $self['yamlSha'] = $yamlSha;

        return $self;
    }
}
