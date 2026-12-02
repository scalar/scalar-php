<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-type GithubRepositoryShape = array{installationID: int, repoID: int}
 */
final class GithubRepository implements BaseModel
{
    /** @use SdkModel<GithubRepositoryShape> */
    use SdkModel;

    #[Required('installationId')]
    public int $installationID;

    #[Required('repoId')]
    public int $repoID;

    /**
     * `new GithubRepository()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * GithubRepository::with(installationID: ..., repoID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new GithubRepository)->withInstallationID(...)->withRepoID(...)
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
    public static function with(int $installationID, int $repoID): self
    {
        $self = new self();

        $self['installationID'] = $installationID;
        $self['repoID'] = $repoID;

        return $self;
    }

    public function withInstallationID(int $installationID): self
    {
        $self = clone $this;
        $self['installationID'] = $installationID;

        return $self;
    }

    public function withRepoID(int $repoID): self
    {
        $self = clone $this;
        $self['repoID'] = $repoID;

        return $self;
    }
}
