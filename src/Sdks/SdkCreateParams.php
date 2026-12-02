<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Sdks\SdkCreateParams\Language;

/**
 * Create an SDK from an existing API document on the team. Its current version must have content. Send languages or a config declaring targets; omit languages to derive them from config. SDK and target counts must fit the team plan. Config is a JSON string.
 *
 * @see ScalarSdk\Services\SdksService::create()
 *
 * @phpstan-type SdkCreateParamsShape = array{
 *   apiUID: string,
 *   className?: string|null,
 *   config?: string|null,
 *   languages?: list<Language|value-of<Language>>|null,
 *   slug?: string|null,
 *   title?: string|null,
 * }
 */
final class SdkCreateParams implements BaseModel
{
    /** @use SdkModel<SdkCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required('apiUid')]
    public string $apiUID;

    #[Optional]
    public ?string $className;

    #[Optional]
    public ?string $config;

    /**
     * Languages to create. Defaults to the targets declared by config.
     *
     * @var list<value-of<Language>>|null $languages
     */
    #[Optional(list: Language::class)]
    public ?array $languages;

    #[Optional]
    public ?string $slug;

    #[Optional]
    public ?string $title;

    /**
     * `new SdkCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SdkCreateParams::with(apiUID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SdkCreateParams)->withAPIUID(...)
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
     * @param list<Language|value-of<Language>>|null $languages
     */
    public static function with(
        string $apiUID,
        ?string $className = null,
        ?string $config = null,
        ?array $languages = null,
        ?string $slug = null,
        ?string $title = null,
    ): self {
        $self = new self();

        $self['apiUID'] = $apiUID;

        null !== $className && ($self['className'] = $className);
        null !== $config && ($self['config'] = $config);
        null !== $languages && ($self['languages'] = $languages);
        null !== $slug && ($self['slug'] = $slug);
        null !== $title && ($self['title'] = $title);

        return $self;
    }

    public function withAPIUID(string $apiUID): self
    {
        $self = clone $this;
        $self['apiUID'] = $apiUID;

        return $self;
    }

    public function withClassName(string $className): self
    {
        $self = clone $this;
        $self['className'] = $className;

        return $self;
    }

    public function withConfig(string $config): self
    {
        $self = clone $this;
        $self['config'] = $config;

        return $self;
    }

    /**
     * Languages to create. Defaults to the targets declared by config.
     *
     * @param list<Language|value-of<Language>> $languages
     */
    public function withLanguages(array $languages): self
    {
        $self = clone $this;
        $self['languages'] = $languages;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
