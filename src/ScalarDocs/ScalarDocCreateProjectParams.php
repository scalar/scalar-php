<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\BitbucketRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GithubRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GitlabRepository;
use ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\Provider;

/**
 * Create a docs project. Omit `provider` to have Scalar host the repository.
 *
 * @see ScalarSdk\Services\ScalarDocsService::createProject()
 *
 * @phpstan-import-type BitbucketRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\BitbucketRepository
 * @phpstan-import-type GithubRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GithubRepository
 * @phpstan-import-type GitlabRepositoryShape from \ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams\GitlabRepository
 *
 * @phpstan-type ScalarDocCreateProjectParamsShape = array{
 *   name: string,
 *   provider: Provider|value-of<Provider>,
 *   bitbucketRepository?: null|BitbucketRepository|BitbucketRepositoryShape,
 *   blank?: bool|null,
 *   githubRepository?: null|GithubRepository|GithubRepositoryShape,
 *   gitlabRepository?: null|GitlabRepository|GitlabRepositoryShape,
 *   isPrivate?: bool|null,
 *   slug?: string|null,
 * }
 */
final class ScalarDocCreateProjectParams implements BaseModel
{
    /** @use SdkModel<ScalarDocCreateProjectParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $name;

    /** @var value-of<Provider> $provider */
    #[Required(enum: Provider::class)]
    public string $provider;

    #[Optional]
    public ?BitbucketRepository $bitbucketRepository;

    #[Optional]
    public ?bool $blank;

    #[Optional]
    public ?GithubRepository $githubRepository;

    #[Optional]
    public ?GitlabRepository $gitlabRepository;

    #[Optional]
    public ?bool $isPrivate;

    #[Optional]
    public ?string $slug;

    /**
     * `new ScalarDocCreateProjectParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocCreateProjectParams::with(name: ..., provider: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocCreateProjectParams)->withName(...)->withProvider(...)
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
     * @param Provider|value-of<Provider> $provider
     * @param BitbucketRepository|BitbucketRepositoryShape|null $bitbucketRepository
     * @param GithubRepository|GithubRepositoryShape|null $githubRepository
     * @param GitlabRepository|GitlabRepositoryShape|null $gitlabRepository
     */
    public static function with(
        string $name,
        Provider|string $provider,
        BitbucketRepository|array|null $bitbucketRepository = null,
        ?bool $blank = null,
        GithubRepository|array|null $githubRepository = null,
        GitlabRepository|array|null $gitlabRepository = null,
        ?bool $isPrivate = null,
        ?string $slug = null,
    ): self {
        $self = new self();

        $self['name'] = $name;
        $self['provider'] = $provider;

        null !== $bitbucketRepository && ($self['bitbucketRepository'] =
            $bitbucketRepository);
        null !== $blank && ($self['blank'] = $blank);
        null !== $githubRepository && ($self['githubRepository'] =
            $githubRepository);
        null !== $gitlabRepository && ($self['gitlabRepository'] =
            $gitlabRepository);
        null !== $isPrivate && ($self['isPrivate'] = $isPrivate);
        null !== $slug && ($self['slug'] = $slug);

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param Provider|value-of<Provider> $provider
     */
    public function withProvider(Provider|string $provider): self
    {
        $self = clone $this;
        $self['provider'] = $provider;

        return $self;
    }

    /**
     * @param BitbucketRepository|BitbucketRepositoryShape $bitbucketRepository
     */
    public function withBitbucketRepository(BitbucketRepository|array $bitbucketRepository): self
    {
        $self = clone $this;
        $self['bitbucketRepository'] = $bitbucketRepository;

        return $self;
    }

    public function withBlank(bool $blank): self
    {
        $self = clone $this;
        $self['blank'] = $blank;

        return $self;
    }

    /**
     * @param GithubRepository|GithubRepositoryShape $githubRepository
     */
    public function withGithubRepository(GithubRepository|array $githubRepository): self
    {
        $self = clone $this;
        $self['githubRepository'] = $githubRepository;

        return $self;
    }

    /**
     * @param GitlabRepository|GitlabRepositoryShape $gitlabRepository
     */
    public function withGitlabRepository(GitlabRepository|array $gitlabRepository): self
    {
        $self = clone $this;
        $self['gitlabRepository'] = $gitlabRepository;

        return $self;
    }

    public function withIsPrivate(bool $isPrivate): self
    {
        $self = clone $this;
        $self['isPrivate'] = $isPrivate;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
