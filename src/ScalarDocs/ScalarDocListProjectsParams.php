<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * List every docs project on the team.
 *
 * @see ScalarSdk\Services\ScalarDocsService::listProjects()
 *
 * @phpstan-type ScalarDocListProjectsParamsShape = array{limit?: int|null}
 */
final class ScalarDocListProjectsParams implements BaseModel
{
    /** @use SdkModel<ScalarDocListProjectsParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?int $limit;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?int $limit = null): self
    {
        $self = new self();

        null !== $limit && ($self['limit'] = $limit);

        return $self;
    }

    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }
}
