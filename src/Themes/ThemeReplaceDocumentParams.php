<?php

declare(strict_types=1);

namespace ScalarSdk\Themes;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Replace the theme document.
 *
 * @see ScalarSdk\Services\ThemesService::replaceDocument()
 *
 * @phpstan-type ThemeReplaceDocumentParamsShape = array{document: string}
 */
final class ThemeReplaceDocumentParams implements BaseModel
{
    /** @use SdkModel<ThemeReplaceDocumentParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $document;

    /**
     * `new ThemeReplaceDocumentParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ThemeReplaceDocumentParams::with(document: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ThemeReplaceDocumentParams)->withDocument(...)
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
    public static function with(string $document): self
    {
        $self = new self();

        $self['document'] = $document;

        return $self;
    }

    public function withDocument(string $document): self
    {
        $self = clone $this;
        $self['document'] = $document;

        return $self;
    }
}
