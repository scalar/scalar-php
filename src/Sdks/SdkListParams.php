<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * List every SDK on the team. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.
 *
 * @see ScalarSdk\Services\SdksService::list()
 *
 * @phpstan-type SdkListParamsShape = array{limit?: int|null}
 */
final class SdkListParams implements BaseModel
{
    /** @use SdkModel<SdkListParamsShape> */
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
