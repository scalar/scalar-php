<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type SdkTargetSummaryShape from \ScalarSdk\Sdks\SdkTargetSummary
 * @phpstan-import-type SdkVersionShape from \ScalarSdk\Sdks\SdkVersion
 *
 * @phpstan-type SdkShape = array{
 *   apiUID: string|null,
 *   current: array<string,string>,
 *   currentVersion: string,
 *   description: string,
 *   isPrivate: bool,
 *   latestVersion: string|null,
 *   namespace: string,
 *   slug: string,
 *   targets: list<SdkTargetSummary|SdkTargetSummaryShape>,
 *   title: string,
 *   uid: string,
 *   versions: list<SdkVersion|SdkVersionShape>,
 * }
 */
final class Sdk implements BaseModel
{
    /** @use SdkModel<SdkShape> */
    use SdkModel;

    #[Required('apiUid')]
    public ?string $apiUID;

    /** @var array<string,string> $current */
    #[Required(map: 'string')]
    public array $current;

    #[Required]
    public string $currentVersion;

    #[Required]
    public string $description;

    #[Required]
    public bool $isPrivate;

    #[Required]
    public ?string $latestVersion;

    #[Required]
    public string $namespace;

    #[Required]
    public string $slug;

    /** @var list<SdkTargetSummary> $targets */
    #[Required(list: SdkTargetSummary::class)]
    public array $targets;

    #[Required]
    public string $title;

    #[Required]
    public string $uid;

    /** @var list<SdkVersion> $versions */
    #[Required(list: SdkVersion::class)]
    public array $versions;

    /**
     * `new Sdk()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Sdk::with(
     *   apiUID: ...,
     *   current: ...,
     *   currentVersion: ...,
     *   description: ...,
     *   isPrivate: ...,
     *   latestVersion: ...,
     *   namespace: ...,
     *   slug: ...,
     *   targets: ...,
     *   title: ...,
     *   uid: ...,
     *   versions: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Sdk)
     *   ->withAPIUID(...)
     *   ->withCurrent(...)
     *   ->withCurrentVersion(...)
     *   ->withDescription(...)
     *   ->withIsPrivate(...)
     *   ->withLatestVersion(...)
     *   ->withNamespace(...)
     *   ->withSlug(...)
     *   ->withTargets(...)
     *   ->withTitle(...)
     *   ->withUID(...)
     *   ->withVersions(...)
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
     * @param array<string,string> $current
     * @param list<SdkTargetSummary|SdkTargetSummaryShape> $targets
     * @param list<SdkVersion|SdkVersionShape> $versions
     */
    public static function with(
        ?string $apiUID,
        array $current,
        string $currentVersion,
        string $description,
        bool $isPrivate,
        ?string $latestVersion,
        string $namespace,
        string $slug,
        array $targets,
        string $title,
        string $uid,
        array $versions,
    ): self {
        $self = new self();

        $self['apiUID'] = $apiUID;
        $self['current'] = $current;
        $self['currentVersion'] = $currentVersion;
        $self['description'] = $description;
        $self['isPrivate'] = $isPrivate;
        $self['latestVersion'] = $latestVersion;
        $self['namespace'] = $namespace;
        $self['slug'] = $slug;
        $self['targets'] = $targets;
        $self['title'] = $title;
        $self['uid'] = $uid;
        $self['versions'] = $versions;

        return $self;
    }

    public function withAPIUID(?string $apiUID): self
    {
        $self = clone $this;
        $self['apiUID'] = $apiUID;

        return $self;
    }

    /**
     * @param array<string,string> $current
     */
    public function withCurrent(array $current): self
    {
        $self = clone $this;
        $self['current'] = $current;

        return $self;
    }

    public function withCurrentVersion(string $currentVersion): self
    {
        $self = clone $this;
        $self['currentVersion'] = $currentVersion;

        return $self;
    }

    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withIsPrivate(bool $isPrivate): self
    {
        $self = clone $this;
        $self['isPrivate'] = $isPrivate;

        return $self;
    }

    public function withLatestVersion(?string $latestVersion): self
    {
        $self = clone $this;
        $self['latestVersion'] = $latestVersion;

        return $self;
    }

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    /**
     * @param list<SdkTargetSummary|SdkTargetSummaryShape> $targets
     */
    public function withTargets(array $targets): self
    {
        $self = clone $this;
        $self['targets'] = $targets;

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

    /**
     * @param list<SdkVersion|SdkVersionShape> $versions
     */
    public function withVersions(array $versions): self
    {
        $self = clone $this;
        $self['versions'] = $versions;

        return $self;
    }
}
