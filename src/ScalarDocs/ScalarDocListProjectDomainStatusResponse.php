<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs;

use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\ScalarDocs\ScalarDocListProjectDomainStatusResponse\Expected;
use ScalarSdk\ScalarDocs\ScalarDocListProjectDomainStatusResponse\Status;

/**
 * @phpstan-import-type ExpectedShape from \ScalarSdk\ScalarDocs\ScalarDocListProjectDomainStatusResponse\Expected
 *
 * @phpstan-type ScalarDocListProjectDomainStatusResponseShape = array{
 *   domain: string|null,
 *   expected: null|Expected|ExpectedShape,
 *   found: list<string>,
 *   status: Status|value-of<Status>,
 * }
 */
final class ScalarDocListProjectDomainStatusResponse implements BaseModel
{
    /** @use SdkModel<ScalarDocListProjectDomainStatusResponseShape> */
    use SdkModel;

    #[Required]
    public ?string $domain;

    #[Required]
    public ?Expected $expected;

    /** @var list<string> $found */
    #[Required(list: 'string')]
    public array $found;

    /** @var value-of<Status> $status */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * `new ScalarDocListProjectDomainStatusResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ScalarDocListProjectDomainStatusResponse::with(
     *   domain: ..., expected: ..., found: ..., status: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ScalarDocListProjectDomainStatusResponse)
     *   ->withDomain(...)
     *   ->withExpected(...)
     *   ->withFound(...)
     *   ->withStatus(...)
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
     * @param Expected|ExpectedShape|null $expected
     * @param list<string> $found
     * @param Status|value-of<Status> $status
     */
    public static function with(
        ?string $domain,
        Expected|array|null $expected,
        array $found,
        Status|string $status,
    ): self {
        $self = new self();

        $self['domain'] = $domain;
        $self['expected'] = $expected;
        $self['found'] = $found;
        $self['status'] = $status;

        return $self;
    }

    public function withDomain(?string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }

    /**
     * @param Expected|ExpectedShape|null $expected
     */
    public function withExpected(Expected|array|null $expected): self
    {
        $self = clone $this;
        $self['expected'] = $expected;

        return $self;
    }

    /**
     * @param list<string> $found
     */
    public function withFound(array $found): self
    {
        $self = clone $this;
        $self['found'] = $found;

        return $self;
    }

    /**
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }
}
