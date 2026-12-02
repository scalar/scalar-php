<?php

declare(strict_types=1);

namespace ScalarSdk;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use Psr\Log\LoggerInterface;
use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required as Property;
use ScalarSdk\Core\Concerns\SdkModel;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Core\Middleware;

/**
 * @phpstan-type MiddlewareItem = Middleware|callable(RequestInterface, callable(RequestInterface): ResponseInterface, RequestOptions): ResponseInterface
 * @phpstan-type RequestOptionShape = array{
 *   timeout?: float|null,
 *   maxRetries?: int|null,
 *   initialRetryDelay?: float|null,
 *   maxRetryDelay?: float|null,
 *   extraHeaders?: array<string,string|int|null|list<string|int>>|null,
 *   extraQueryParams?: array<string,mixed>|null,
 *   extraBodyParams?: mixed,
 *   transporter?: ClientInterface|null,
 *   streamingTransporter?: ClientInterface|null,
 *   uriFactory?: UriFactoryInterface|null,
 *   streamFactory?: StreamFactoryInterface|null,
 *   requestFactory?: RequestFactoryInterface|null,
 *   middleware?: list<MiddlewareItem>|null,
 *   logger?: LoggerInterface|null,
 *   logLevel?: string|null,
 *   idempotencyKey?: string|null,
 * }
 * @phpstan-type RequestOpts = null|RequestOptions|RequestOptionShape
 */
final class RequestOptions implements BaseModel
{
    /** @use SdkModel<RequestOptionShape> */
    use SdkModel;

    /**
     * Seconds a request may take, retries excluded, before it fails with `APITimeoutException`.
     * Zero or less means no SDK timeout; a streamed response then waits up to PHP's
     * `default_socket_timeout` under Guzzle's stream handler.
     */
    #[Property]
    public float $timeout = 60;

    #[Property]
    public int $maxRetries = 2;

    #[Property]
    public float $initialRetryDelay = 0.5;

    /**
     * Longest wait between retries, in seconds; anything past an hour is capped to one.
     */
    #[Property]
    public float $maxRetryDelay = 8.0;

    /** @var array<string,string|int|list<string|int>|null>|null $extraHeaders */
    #[Optional]
    public ?array $extraHeaders;

    /** @var array<string,mixed>|null $extraQueryParams */
    #[Optional]
    public ?array $extraQueryParams;

    #[Optional]
    public mixed $extraBodyParams;

    /**
     * The PSR-18 client requests are sent through. The SDK follows redirects itself, dropping the
     * credentials when a hop leaves the API's origin, and turns redirect following off per request on
     * Guzzle clients and on Symfony 6.2+ clients; any other client, an older Symfony one included, must
     * be built not to follow redirects (Symfony: `HttpClient::create(['max_redirects' => 0])`), or it
     * would carry the request's credentials to whatever host the API redirects to.
     */
    #[Optional]
    public ?ClientInterface $transporter;

    #[Optional]
    public ?ClientInterface $streamingTransporter;

    #[Optional]
    public ?UriFactoryInterface $uriFactory;

    #[Optional]
    public ?StreamFactoryInterface $streamFactory;

    #[Optional]
    public ?RequestFactoryInterface $requestFactory;

    /**
     * Middleware run around every HTTP attempt, retries and redirects included; see
     * {@see Middleware}. A call's own list runs inside the client's rather than replacing it.
     *
     * @var list<MiddlewareItem>|null $middleware
     */
    #[Optional]
    public ?array $middleware;

    /**
     * Where the request log goes: any PSR-3 logger. Without one, lines go to PHP's `error_log()`.
     * `psr/log` is suggested rather than required, so the type only has to exist when a logger is
     * passed.
     */
    #[Optional]
    public ?LoggerInterface $logger;

    /**
     * Least severe level the request log writes: `off`, `error`, `warn` (or `warning`), `info` or
     * `debug`. Unset, the `SCALAR_LOG` environment variable decides, then `warn`, which writes
     * nothing.
     */
    #[Optional]
    public ?string $logLevel;

    /**
     * The value sent in the client's idempotency header, on any method, `GET` included, in place of
     * the key generated for each call other than a `GET`; every retry of the call sends the same one,
     * while each later page of a paginated call is sent without it, with a generated key of its own
     * unless it is a `GET`. Read from a call's own options only, so one set on the client is ignored,
     * and ignored too when the API has no idempotency header configured.
     */
    #[Optional]
    public ?string $idempotencyKey;

    /**
     * The defaulted settings above, which always hold a value and so cannot say on their own
     * whether a caller chose it.
     *
     * @var list<string>
     */
    private const DEFAULTED = [
        'timeout',
        'maxRetries',
        'initialRetryDelay',
        'maxRetryDelay',
    ];

    /**
     * Which of the {@see DEFAULTED} settings this object was given explicitly.
     *
     * Options are layered — the client's, then a method's configured defaults, then the call's — and
     * every layer is a full `RequestOptions` carrying the class defaults. Without this record a
     * layer's untouched default would override a value an earlier layer set, so a client built with
     * `maxRetries: 0` would still retry. Private, so it stays out of `toProperties()`.
     *
     * @var array<string,true>
     */
    private array $explicit = [];

    /**
     * Values a method's configuration gives the {@see DEFAULTED} settings, applied by
     * {@see resolveFallbacks()} only where no layer — the client's or the call's — set one, so a
     * value the caller chose on the client is never overridden by a method's configured default.
     * Private, so it stays out of `toProperties()`.
     *
     * @var array<string,mixed>
     */
    private array $fallbacks = [];

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * @param RequestOpts|null $options
     */
    public static function parse(RequestOptions|array|null ...$options): self
    {
        $parsed = array_map(static fn($o) => $o instanceof self
            ? $o->explicitProperties()
            : $o ?? [], array: $options);

        // @phpstan-ignore-next-line argument.type
        $self = self::with(...array_merge(...$parsed));
        foreach ($options as $option) {
            if ($option instanceof self) {
                $self->fallbacks = [...$self->fallbacks, ...$option->fallbacks];
            }
        }

        return $self;
    }

    /**
     * The call's options, carrying a method's configured defaults as fallbacks beneath both the
     * call's and the client's own settings.
     *
     * @internal
     *
     * @param array<string,mixed> $defaults
     * @param RequestOpts|null $options
     */
    public static function withMethodDefaults(
        array $defaults,
        RequestOptions|array|null $options,
    ): self {
        $self = self::parse($options);
        $self->fallbacks = [...$defaults, ...$self->fallbacks];

        return $self;
    }

    /**
     * These options with each fallback applied where no layer set the setting explicitly. Run once,
     * on the fully merged options a request is sent with.
     *
     * @internal
     */
    public function resolveFallbacks(): self
    {
        $self = clone $this;
        foreach ($this->fallbacks as $name => $value) {
            if (null !== $value && !$self->isExplicit($name)) {
                $self->{$name} = $value;
                $self->explicit[$name] = true;
            }
        }

        return $self;
    }

    /**
     * @param array<string,string|int|list<string|int>|null>|null $extraHeaders
     * @param array<string,mixed>|null $extraQueryParams
     * @param list<MiddlewareItem>|null $middleware
     */
    public static function with(
        ?float $timeout = null,
        ?int $maxRetries = null,
        ?float $initialRetryDelay = null,
        ?float $maxRetryDelay = null,
        ?array $extraHeaders = null,
        ?array $extraQueryParams = null,
        mixed $extraBodyParams = null,
        ?ClientInterface $transporter = null,
        ?ClientInterface $streamingTransporter = null,
        ?UriFactoryInterface $uriFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?array $middleware = null,
        ?LoggerInterface $logger = null,
        ?string $logLevel = null,
        ?string $idempotencyKey = null,
    ): self {
        $self = new self();

        null !== $timeout && ($self->timeout = $timeout);
        null !== $maxRetries && ($self->maxRetries = $maxRetries);
        null !== $initialRetryDelay && ($self->initialRetryDelay =
            $initialRetryDelay);
        null !== $maxRetryDelay && ($self->maxRetryDelay = $maxRetryDelay);
        null !== $extraHeaders && ($self->extraHeaders = $extraHeaders);
        null !== $extraQueryParams && ($self->extraQueryParams =
            $extraQueryParams);
        null !== $extraBodyParams && ($self->extraBodyParams =
            $extraBodyParams);
        null !== $transporter && ($self->transporter = $transporter);
        null !== $streamingTransporter && ($self->streamingTransporter =
            $streamingTransporter);
        null !== $uriFactory && ($self->uriFactory = $uriFactory);
        null !== $streamFactory && ($self->streamFactory = $streamFactory);
        null !== $requestFactory && ($self->requestFactory = $requestFactory);
        null !== $middleware && ($self->middleware = $middleware);
        null !== $logger && ($self->logger = $logger);
        null !== $logLevel && ($self->logLevel = $logLevel);
        null !== $idempotencyKey && ($self->idempotencyKey = $idempotencyKey);

        foreach (compact(...self::DEFAULTED) as $name => $value) {
            null !== $value && ($self->explicit[$name] = true);
        }

        return $self;
    }

    /**
     * Whether a defaulted setting holds a value someone chose rather than the class default.
     *
     * @internal
     */
    public function isExplicit(string $name): bool
    {
        return array_key_exists($name, array: $this->explicitProperties());
    }

    /**
     * The properties a later layer of options should carry forward: every set property, minus each
     * defaulted setting that was neither given explicitly nor assigned a value other than its default.
     *
     * Comparing against the default as well catches a direct property assignment, which bypasses
     * the `with*` methods that record an explicit choice.
     *
     * @internal
     *
     * @return array<string,mixed>
     */
    public function explicitProperties(): array
    {
        $properties = $this->toProperties();
        foreach (self::DEFAULTED as $name) {
            $default = (new \ReflectionProperty(
                self::class,
                $name,
            ))->getDefaultValue();
            // Loose on purpose: a whole-number float default reads back as an int.
            if (
                !isset($this->explicit[$name])
                && $properties[$name] == $default
            ) {
                unset($properties[$name]);
            }
        }

        return $properties;
    }

    public function withTimeout(float $timeout): self
    {
        $self = clone $this;
        $self->timeout = $timeout;
        $self->explicit['timeout'] = true;

        return $self;
    }

    public function withMaxRetries(int $maxRetries): self
    {
        $self = clone $this;
        $self->maxRetries = $maxRetries;
        $self->explicit['maxRetries'] = true;

        return $self;
    }

    public function withInitialRetryDelay(float $initialRetryDelay): self
    {
        $self = clone $this;
        $self->initialRetryDelay = $initialRetryDelay;
        $self->explicit['initialRetryDelay'] = true;

        return $self;
    }

    public function withMaxRetryDelay(float $maxRetryDelay): self
    {
        $self = clone $this;
        $self->maxRetryDelay = $maxRetryDelay;
        $self->explicit['maxRetryDelay'] = true;

        return $self;
    }

    /**
     * @param array<string,string|int|list<string|int>|null> $extraHeaders
     */
    public function withExtraHeaders(array $extraHeaders): self
    {
        $self = clone $this;
        $self->extraHeaders = $extraHeaders;

        return $self;
    }

    /**
     * @param array<string,mixed> $extraQueryParams
     */
    public function withExtraQueryParams(array $extraQueryParams): self
    {
        $self = clone $this;
        $self->extraQueryParams = $extraQueryParams;

        return $self;
    }

    public function withExtraBodyParams(mixed $extraBodyParams): self
    {
        $self = clone $this;
        $self->extraBodyParams = $extraBodyParams;

        return $self;
    }

    public function withTransporter(ClientInterface $transporter): self
    {
        $self = clone $this;
        $self->transporter = $transporter;

        return $self;
    }

    public function withStreamingTransporter(ClientInterface $streamingTransporter): self
    {
        $self = clone $this;
        $self->streamingTransporter = $streamingTransporter;

        return $self;
    }

    public function withUriFactory(UriFactoryInterface $uriFactory): self
    {
        $self = clone $this;
        $self->uriFactory = $uriFactory;

        return $self;
    }

    public function withStreamFactory(StreamFactoryInterface $streamFactory): self
    {
        $self = clone $this;
        $self->streamFactory = $streamFactory;

        return $self;
    }

    public function withRequestFactory(RequestFactoryInterface $requestFactory): self
    {
        $self = clone $this;
        $self->requestFactory = $requestFactory;

        return $self;
    }

    /**
     * These options with `$middleware` run around every attempt. On a call's options the list runs
     * inside the client's own rather than replacing it.
     *
     * @param list<MiddlewareItem> $middleware
     */
    public function withMiddleware(array $middleware): self
    {
        $self = clone $this;
        $self->middleware = $middleware;

        return $self;
    }

    /**
     * These options with the request log written to `$logger`, any PSR-3 logger.
     */
    public function withLogger(LoggerInterface $logger): self
    {
        $self = clone $this;
        $self->logger = $logger;

        return $self;
    }

    /**
     * These options with the request log at `$logLevel`: `off`, `error`, `warn` (or PSR-3's
     * `warning`), `info` or `debug`. Any other value is ignored, so the environment variable or the
     * `warn` default decides instead.
     */
    public function withLogLevel(string $logLevel): self
    {
        $self = clone $this;
        $self->logLevel = $logLevel;

        return $self;
    }

    /**
     * These options with `$idempotencyKey` sent in the idempotency header on any method, in place of
     * the key generated for a call other than a `GET`.
     */
    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self->idempotencyKey = $idempotencyKey;

        return $self;
    }

    /**
     * These options without an idempotency key, for the client's own options, which every call
     * merges in.
     *
     * @internal
     */
    public function withoutIdempotencyKey(): self
    {
        $self = clone $this;
        unset($self->idempotencyKey);

        return $self;
    }
}
