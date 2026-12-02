<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Concerns\SdkParams;
use ScalarSdk\Core\Contracts\BaseModel;

/**
 * Create a guide project.
 *
 * @see ScalarSdk\Services\ScalarDocsService::createGuide()
 *
 * @phpstan-type ScalarDocCreateGuideParamsShape = array{
 *   allowedDomains: list<string>,
 *   allowedUsers: list<string>,
 *   isPrivate: bool,
 *   name: string,
 *   slug?: string|null,
 * }
 */
final class ScalarDocCreateGuideParams implements BaseModel
{
    /** @use SdkModel<ScalarDocCreateGuideParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var list<string> $allowedDomains */
    #[Required(list: 'string')]
    public array $allowedDomains;

    /** @var list<string> $allowedUsers */
    #[Required(list: 'string')]
    public array $allowedUsers;

    #[Required]
    public bool $isPrivate;

    #[Required]
    public string $name;

    #[Optional]
    public ?string $slug;

    /**
     * `new ScalarDocCreateGuideParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocCreateGuideParams::with(
     *   allowedDomains: ..., allowedUsers: ..., isPrivate: ..., name: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocCreateGuideParams)
     *   ->withAllowedDomains(...)
     *   ->withAllowedUsers(...)
     *   ->withIsPrivate(...)
     *   ->withName(...)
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
     * @param list<string> $allowedDomains
     * @param list<string> $allowedUsers
     */
    public static function with(
        array $allowedDomains,
        array $allowedUsers,
        bool $isPrivate,
        string $name,
        ?string $slug = null,
    ): self {
        $self = new self();

        $self['allowedDomains'] = $allowedDomains;
        $self['allowedUsers'] = $allowedUsers;
        $self['isPrivate'] = $isPrivate;
        $self['name'] = $name;

        null !== $slug && ($self['slug'] = $slug);

        return $self;
    }

    /**
     * @param list<string> $allowedDomains
     */
    public function withAllowedDomains(array $allowedDomains): self
    {
        $self = clone $this;
        $self['allowedDomains'] = $allowedDomains;

        return $self;
    }

    /**
     * @param list<string> $allowedUsers
     */
    public function withAllowedUsers(array $allowedUsers): self
    {
        $self = clone $this;
        $self['allowedUsers'] = $allowedUsers;

        return $self;
    }

    public function withIsPrivate(bool $isPrivate): self
    {
        $self = clone $this;
        $self['isPrivate'] = $isPrivate;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
