<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Start a build and deploy. The returned `publishUid` identifies the publish record.
 *
 * @see ScalarSdk\Services\ScalarDocsService::publishProject()
 *
 * @phpstan-import-type CommitShaVariants from \ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams\CommitSha
 * @phpstan-import-type CommitShaShape from \ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams\CommitSha
 *
 * @phpstan-type ScalarDocPublishProjectParamsShape = array{
 *   commitSha?: CommitShaShape|null, configPath?: string|null, preview?: bool|null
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

    #[Optional]
    public ?string $configPath;

    #[Optional]
    public ?bool $preview;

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
    ): self {
        $self = new self();

        null !== $commitSha && ($self['commitSha'] = $commitSha);
        null !== $configPath && ($self['configPath'] = $configPath);
        null !== $preview && ($self['preview'] = $preview);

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
}
