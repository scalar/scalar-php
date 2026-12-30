<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Sdks\SdkBuildParams\Language;

/**
 * Start a build with the SDK's saved config, or with the `config` sent. Every input is optional: `version` is the version of the linked API description to build (default: its latest version), `customCodeRef` the branch, tag or commit each language merges as custom code (default: each language's `scalar-next` branch), `languages` the languages to build (default: every language the config declares), and `config` a JSON-string config to build once in place of the saved one, without saving it. Git destinations in a sent `config` are ignored: each language keeps the one in the saved config, if any. A language the SDK does not have yet is not built from a sent `config`: add it to the saved config with `updateSdk` first. A successful build of a sent `config` ships like any other: for each language the saved config declares it becomes the version's active build, and unless that language's policy is `manual` (its saved `promotion`, else the team's policy for production) it can also become the current build and sync to the linked repository. An SDK whose config comes from a linked git repository refuses `config` with a 403. The response names the version built and `buildUid`, the build's uid in the SDK's history. A 503 means the custom code could not be read from GitHub and nothing was built; try again.
 *
 * @see ScalarSdk\Services\SdksService::build()
 *
 * @phpstan-type SdkBuildParamsShape = array{
 *   config?: string|null,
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
    public ?string $config;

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
        ?string $config = null,
        ?string $customCodeRef = null,
        ?array $languages = null,
        ?string $version = null,
    ): self {
        $self = new self();

        null !== $config && ($self['config'] = $config);
        null !== $customCodeRef && ($self['customCodeRef'] = $customCodeRef);
        null !== $languages && ($self['languages'] = $languages);
        null !== $version && ($self['version'] = $version);

        return $self;
    }

    public function withConfig(string $config): self
    {
        $self = clone $this;
        $self['config'] = $config;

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
