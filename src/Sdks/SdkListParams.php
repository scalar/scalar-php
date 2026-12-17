<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * List the SDKs on the team, a page of 50 at a time unless `limit` says otherwise: send the `nextCursor` of a page as `cursor` to get the next one. `namespace` and `slug` narrow the list to the SDKs that have them. `targets` are the languages its config declares, which the next build builds. `current` (the version label per language a request without a version serves) and each version label’s `languages`, highest label first, are what is served, and can include a language a later config dropped: a version keeps the languages its builds produced. Also returns the `currentVersion` and `latestVersion` tags.
 *
 * @see ScalarSdk\Services\SdksService::list()
 *
 * @phpstan-type SdkListParamsShape = array{
 *   cursor?: string|null,
 *   limit?: int|null,
 *   namespace?: string|null,
 *   slug?: string|null,
 * }
 */
final class SdkListParams implements BaseModel
{
    /** @use SdkModel<SdkListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The `nextCursor` of the previous page, to continue after it.
     */
    #[Optional]
    public ?string $cursor;

    #[Optional]
    public ?int $limit;

    #[Optional]
    public ?string $namespace;

    #[Optional]
    public ?string $slug;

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
        ?string $namespace = null,
        ?string $slug = null,
    ): self {
        $self = new self();

        null !== $cursor && ($self['cursor'] = $cursor);
        null !== $limit && ($self['limit'] = $limit);
        null !== $namespace && ($self['namespace'] = $namespace);
        null !== $slug && ($self['slug'] = $slug);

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

    public function withNamespace(string $namespace): self
    {
        $self = clone $this;
        $self['namespace'] = $namespace;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
