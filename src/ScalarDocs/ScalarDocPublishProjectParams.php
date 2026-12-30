<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Start a build and deploy of the tracked branch, of `commitSha`, or of the archive uploaded as `uploadUid`. The returned `publishUid` identifies the publish record.
 *
 * @see ScalarSdk\Services\ScalarDocsService::publishProject()
 *
 * @phpstan-import-type CommitShaVariants from \ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams\CommitSha
 * @phpstan-import-type CommitShaShape from \ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams\CommitSha
 *
 * @phpstan-type ScalarDocPublishProjectParamsShape = array{
 *   commitSha?: CommitShaShape|null,
 *   configPath?: string|null,
 *   preview?: bool|null,
 *   uploadUID?: string|null,
 * }
 */
final class ScalarDocPublishProjectParams implements BaseModel
{
    /** @use SdkModel<ScalarDocPublishProjectParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var CommitShaVariants|null $commitSha */
    #[Optional]
    public ?string $commitSha;

    /**
     * The config file to build from, relative to the root of the repository or of the archive. For a repository it defaults to the path saved in the project's settings, otherwise to `scalar.config.json`.
     */
    #[Optional]
    public ?string $configPath;

    #[Optional]
    public ?bool $preview;

    /**
     * Build the archive of an upload from `createDocsUpload` instead of the repository. An upload is published once, and sending the same request again returns the same publish, unless it failed or was cancelled. To publish again, open a new upload. When Scalar hosts the repository, a production publish also replaces the content of the tracked branch with the archive, and a preview leaves the branch alone. Not together with `commitSha`.
     */
    #[Optional('uploadUid')]
    public ?string $uploadUID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param CommitShaShape|null $commitSha
     */
    public static function with(
        ?string $commitSha = null,
        ?string $configPath = null,
        ?bool $preview = null,
        ?string $uploadUID = null,
    ): self {
        $self = new self();

        null !== $commitSha && ($self['commitSha'] = $commitSha);
        null !== $configPath && ($self['configPath'] = $configPath);
        null !== $preview && ($self['preview'] = $preview);
        null !== $uploadUID && ($self['uploadUID'] = $uploadUID);

        return $self;
    }

    /**
     * @param CommitShaShape $commitSha
     */
    public function withCommitSha(string $commitSha): self
    {
        $self = clone $this;
        $self['commitSha'] = $commitSha;

        return $self;
    }

    /**
     * The config file to build from, relative to the root of the repository or of the archive. For a repository it defaults to the path saved in the project's settings, otherwise to `scalar.config.json`.
     */
    public function withConfigPath(string $configPath): self
    {
        $self = clone $this;
        $self['configPath'] = $configPath;

        return $self;
    }

    public function withPreview(bool $preview): self
    {
        $self = clone $this;
        $self['preview'] = $preview;

        return $self;
    }

    /**
     * Build the archive of an upload from `createDocsUpload` instead of the repository. An upload is published once, and sending the same request again returns the same publish, unless it failed or was cancelled. To publish again, open a new upload. When Scalar hosts the repository, a production publish also replaces the content of the tracked branch with the archive, and a preview leaves the branch alone. Not together with `commitSha`.
     */
    public function withUploadUID(string $uploadUID): self
    {
        $self = clone $this;
        $self['uploadUID'] = $uploadUID;

        return $self;
    }
}
