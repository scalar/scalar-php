<?php

declare(strict_types=1);

namespace ScalarSdk\Registry;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type RegistryNewAPIDocumentResponseShape = array{
 *   jsonSha: string,
 *   title: string,
 *   uid: string,
 *   versionUID: string,
 *   yamlSha: string,
 * }
 */
final class RegistryNewAPIDocumentResponse implements BaseModel
{
    /** @use SdkModel<RegistryNewAPIDocumentResponseShape> */
    use SdkModel;

    #[Required]
    public string $jsonSha;

    #[Required]
    public string $title;

    #[Required]
    public string $uid;

    #[Required('versionUid')]
    public string $versionUID;

    #[Required]
    public string $yamlSha;

    /**
     * `new RegistryNewAPIDocumentResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RegistryNewAPIDocumentResponse::with(
     *   jsonSha: ..., title: ..., uid: ..., versionUID: ..., yamlSha: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RegistryNewAPIDocumentResponse)
     *   ->withJsonSha(...)
     *   ->withTitle(...)
     *   ->withUID(...)
     *   ->withVersionUID(...)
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
    public static function with(
        string $jsonSha,
        string $title,
        string $uid,
        string $versionUID,
        string $yamlSha,
    ): self {
        $self = new self();

        $self['jsonSha'] = $jsonSha;
        $self['title'] = $title;
        $self['uid'] = $uid;
        $self['versionUID'] = $versionUID;
        $self['yamlSha'] = $yamlSha;

        return $self;
    }

    public function withJsonSha(string $jsonSha): self
    {
        $self = clone $this;
        $self['jsonSha'] = $jsonSha;

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withVersionUID(string $versionUID): self
    {
        $self = clone $this;
        $self['versionUID'] = $versionUID;

        return $self;
    }

    public function withYamlSha(string $yamlSha): self
    {
        $self = clone $this;
        $self['yamlSha'] = $yamlSha;

        return $self;
    }
}
