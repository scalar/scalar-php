<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type SdkShape from \ScalarSdk\Sdks\Sdk
 *
 * @phpstan-type SdkListResponseShape = array{
 *   data: list<Sdk|SdkShape>, hasMore: bool, nextCursor: string|null
 * }
 */
final class SdkListResponse implements BaseModel
{
    /** @use SdkModel<SdkListResponseShape> */
    use SdkModel;

    /** @var list<Sdk> $data */
    #[Required(list: Sdk::class)]
    public array $data;

    #[Required]
    public bool $hasMore;

    /**
     * Send as `cursor` to get the next page. Null when this is the last page.
     */
    #[Required]
    public ?string $nextCursor;

    /**
     * `new SdkListResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SdkListResponse::with(data: ..., hasMore: ..., nextCursor: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SdkListResponse)->withData(...)->withHasMore(...)->withNextCursor(...)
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
     * @param list<Sdk|SdkShape> $data
     */
    public static function with(
        array $data,
        bool $hasMore,
        ?string $nextCursor,
    ): self {
        $self = new self();

        $self['data'] = $data;
        $self['hasMore'] = $hasMore;
        $self['nextCursor'] = $nextCursor;

        return $self;
    }

    /**
     * @param list<Sdk|SdkShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    public function withHasMore(bool $hasMore): self
    {
        $self = clone $this;
        $self['hasMore'] = $hasMore;

        return $self;
    }

    /**
     * Send as `cursor` to get the next page. Null when this is the last page.
     */
    public function withNextCursor(?string $nextCursor): self
    {
        $self = clone $this;
        $self['nextCursor'] = $nextCursor;

        return $self;
    }
}
