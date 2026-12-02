<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Sdks\SdkTargetSummary\Language;

/**
 * @phpstan-type SdkTargetSummaryShape = array{
 *   language: Language|value-of<Language>, slug: string
 * }
 */
final class SdkTargetSummary implements BaseModel
{
    /** @use SdkModel<SdkTargetSummaryShape> */
    use SdkModel;

    /** @var value-of<Language> $language */
    #[Required(enum: Language::class)]
    public string $language;

    #[Required]
    public string $slug;

    /**
     * `new SdkTargetSummary()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SdkTargetSummary::with(language: ..., slug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SdkTargetSummary)->withLanguage(...)->withSlug(...)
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
     * @param Language|value-of<Language> $language
     */
    public static function with(Language|string $language, string $slug): self
    {
        $self = new self();

        $self['language'] = $language;
        $self['slug'] = $slug;

        return $self;
    }

    /**
     * @param Language|value-of<Language> $language
     */
    public function withLanguage(Language|string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
