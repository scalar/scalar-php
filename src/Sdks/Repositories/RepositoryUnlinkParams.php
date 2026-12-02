<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Unlink one language target from its repository.
 *
 * @see ScalarSdk\Services\Sdks\RepositoriesService::unlink()
 *
 * @phpstan-type RepositoryUnlinkParamsShape = array{uid: string}
 */
final class RepositoryUnlinkParams implements BaseModel
{
    /** @use SdkModel<RepositoryUnlinkParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $uid;

    /**
     * `new RepositoryUnlinkParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryUnlinkParams::with(uid: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryUnlinkParams)->withUID(...)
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
    public static function with(string $uid): self
    {
        $self = new self();

        $self['uid'] = $uid;

        return $self;
    }

    public function withUID(string $uid): self
    {
        $self = clone $this;
        $self['uid'] = $uid;

        return $self;
    }
}
