<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\Access;
use ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams\AuthMethod;

/**
 * Toggle publish-on-merge and the release settings for a linked target.
 *
 * @see ScalarSdk\Services\Sdks\RepositoriesService::updatePublishing()
 *
 * @phpstan-type RepositoryUpdatePublishingParamsShape = array{
 *   uid: string,
 *   publishOnMerge: bool,
 *   access?: null|Access|value-of<Access>,
 *   artifactID?: string|null,
 *   authMethod?: null|AuthMethod|value-of<AuthMethod>,
 *   cask?: bool|null,
 *   registry?: string|null,
 *   replaceFormula?: bool|null,
 *   tag?: string|null,
 *   tapRepo?: string|null,
 * }
 */
final class RepositoryUpdatePublishingParams implements BaseModel
{
    /** @use SdkModel<RepositoryUpdatePublishingParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $uid;

    #[Required]
    public bool $publishOnMerge;

    /** @var value-of<Access>|null $access */
    #[Optional(enum: Access::class)]
    public ?string $access;

    #[Optional('artifactId')]
    public ?string $artifactID;

    /** @var value-of<AuthMethod>|null $authMethod */
    #[Optional(enum: AuthMethod::class)]
    public ?string $authMethod;

    #[Optional]
    public ?bool $cask;

    #[Optional]
    public ?string $registry;

    #[Optional]
    public ?bool $replaceFormula;

    #[Optional]
    public ?string $tag;

    #[Optional]
    public ?string $tapRepo;

    /**
     * `new RepositoryUpdatePublishingParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryUpdatePublishingParams::with(uid: ..., publishOnMerge: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryUpdatePublishingParams)->withUID(...)->withPublishOnMerge(...)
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
     * @param Access|value-of<Access>|null $access
     * @param AuthMethod|value-of<AuthMethod>|null $authMethod
     */
    public static function with(
        string $uid,
        bool $publishOnMerge,
        Access|string|null $access = null,
        ?string $artifactID = null,
        AuthMethod|string|null $authMethod = null,
        ?bool $cask = null,
        ?string $registry = null,
        ?bool $replaceFormula = null,
        ?string $tag = null,
        ?string $tapRepo = null,
    ): self {
        $self = new self();

        $self['uid'] = $uid;
        $self['publishOnMerge'] = $publishOnMerge;

        null !== $access && ($self['access'] = $access);
        null !== $artifactID && ($self['artifactID'] = $artifactID);
        null !== $authMethod && ($self['authMethod'] = $authMethod);
        null !== $cask && ($self['cask'] = $cask);
        null !== $registry && ($self['registry'] = $registry);
        null !== $replaceFormula && ($self['replaceFormula'] = $replaceFormula);
        null !== $tag && ($self['tag'] = $tag);
        null !== $tapRepo && ($self['tapRepo'] = $tapRepo);

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }

    public function withPublishOnMerge(bool $publishOnMerge): self
    {
        $self = clone $this;
        $self['publishOnMerge'] = $publishOnMerge;

        return $self;
    }

    /**
     * @param Access|value-of<Access> $access
     */
    public function withAccess(Access|string $access): self
    {
        $self = clone $this;
        $self['access'] = $access;

        return $self;
    }

    public function withArtifactID(string $artifactID): self
    {
        $self = clone $this;
        $self['artifactID'] = $artifactID;

        return $self;
    }

    /**
     * @param AuthMethod|value-of<AuthMethod> $authMethod
     */
    public function withAuthMethod(AuthMethod|string $authMethod): self
    {
        $self = clone $this;
        $self['authMethod'] = $authMethod;

        return $self;
    }

    public function withCask(bool $cask): self
    {
        $self = clone $this;
        $self['cask'] = $cask;

        return $self;
    }

    public function withRegistry(string $registry): self
    {
        $self = clone $this;
        $self['registry'] = $registry;

        return $self;
    }

    public function withReplaceFormula(bool $replaceFormula): self
    {
        $self = clone $this;
        $self['replaceFormula'] = $replaceFormula;

        return $self;
    }

    public function withTag(string $tag): self
    {
        $self = clone $this;
        $self['tag'] = $tag;

        return $self;
    }

    public function withTapRepo(string $tapRepo): self
    {
        $self = clone $this;
        $self['tapRepo'] = $tapRepo;

        return $self;
    }
}
