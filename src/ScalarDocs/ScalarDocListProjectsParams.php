<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * List the docs projects on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one.
 *
 * @see ScalarSdk\Services\ScalarDocsService::listProjects()
 *
 * @phpstan-type ScalarDocListProjectsParamsShape = array{
 *   cursor?: string|null, limit?: int|null
 * }
 */
final class ScalarDocListProjectsParams implements BaseModel
{
    /** @use SdkModel<ScalarDocListProjectsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The `nextCursor` of the previous page, to continue after it.
     */
    #[Optional]
    public ?string $cursor;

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
    public static function with(
        ?string $cursor = null,
        ?int $limit = null,
    ): self {
        $self = new self();

        null !== $cursor && ($self['cursor'] = $cursor);
        null !== $limit && ($self['limit'] = $limit);

        return $self;
    }

    /**
     * The `nextCursor` of the previous page, to continue after it.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }
}
