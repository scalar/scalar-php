<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Sdks\SdkVersion\Language;

/**
 * @phpstan-type SdkVersionShape = array{
 *   createdAt: int, languages: list<Language|value-of<Language>>, version: string
 * }
 */
final class SdkVersion implements BaseModel
{
    /** @use SdkModel<SdkVersionShape> */
    use SdkModel;

    #[Required]
    public int $createdAt;

    /** @var list<value-of<Language>> $languages */
    #[Required(list: Language::class)]
    public array $languages;

    #[Required]
    public string $version;

    /**
     * `new SdkVersion()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SdkVersion::with(createdAt: ..., languages: ..., version: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SdkVersion)->withCreatedAt(...)->withLanguages(...)->withVersion(...)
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
     * @param list<Language|value-of<Language>> $languages
     */
    public static function with(
        int $createdAt,
        array $languages,
        string $version,
    ): self {
        $self = new self();

        $self['createdAt'] = $createdAt;
        $self['languages'] = $languages;
        $self['version'] = $version;

        return $self;
    }

    public function withCreatedAt(int $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param list<Language|value-of<Language>> $languages
     */
    public function withLanguages(array $languages): self
    {
        $self = clone $this;
        $self['languages'] = $languages;

        return $self;
    }

    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
