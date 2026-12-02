<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Sdks\SdkBuildParams\Language;

/**
 * Start a build with the SDK's saved config. Every input is optional: `version` is the version of the linked API description to build (default: its latest version), `customCodeRef` the branch, tag or commit each language merges as custom code (default: each language's `scalar-next` branch), and `languages` the languages to build (default: every language the config declares). The response names the version built. A 503 means the custom code could not be read from GitHub and nothing was built; try again.
 *
 * @see ScalarSdk\Services\SdksService::build()
 *
 * @phpstan-type SdkBuildParamsShape = array{
 *   customCodeRef?: string|null,
 *   languages?: list<Language|value-of<Language>>|null,
 *   version?: string|null,
 * }
 */
final class SdkBuildParams implements BaseModel
{
    /** @use SdkModel<SdkBuildParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?string $customCodeRef;

    /** @var list<value-of<Language>>|null $languages */
    #[Optional(list: Language::class)]
    public ?array $languages;

    #[Optional]
    public ?string $version;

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
        ?string $customCodeRef = null,
        ?array $languages = null,
        ?string $version = null,
    ): self {
        $self = new self();

        null !== $customCodeRef && ($self['customCodeRef'] = $customCodeRef);
        null !== $languages && ($self['languages'] = $languages);
        null !== $version && ($self['version'] = $version);

        return $self;
    }

    public function withCustomCodeRef(string $customCodeRef): self
    {
        $self = clone $this;
        $self['customCodeRef'] = $customCodeRef;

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
