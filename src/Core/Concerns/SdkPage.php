<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Concerns;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;
use ScalarSdk\Core\Exceptions\APIStatusException;
use ScalarSdk\RequestOptions;

/**
 * @phpstan-import-type NormalizedRequest from \ScalarSdk\Core\BaseClient
 *
 * @internal
 *
 * @template Item
 */
trait SdkPage
{
    private Converter|ConverterSource|string $convert;

    private Client $client;

    /**
     * @return list<Item>
     */
    abstract public function getItems(): array;

    public function hasNextPage(): bool
    {
        return !is_null($this->nextRequest());
    }

    /**
     * Get the next page of results.
     * Before calling this method, you must check if there is a next page
     * using {@link hasNextPage()}.
     *
     * @return static of static<Item>
     *
     * @throws APIStatusException
     */
    public function getNextPage(): static
    {
        $next = $this->nextRequest();
        if (!$next) {
            throw new \RuntimeException(
                'No next page expected; please check `.hasNextPage()` before calling `.getNextPage()`.',
            );
        }

        return $this->fetchPage($next);
    }

    /**
     * Whether {@link getPreviousPage()} has a page to fetch. A page-number
     * page, an offset page requested with a limit, a cursor page whose scheme
     * declares a separate backward parameter, and a cursor page whose response
     * carries a previous token for its one cursor parameter can step back,
     * never from the start of the listing.
     */
    public function hasPreviousPage(): bool
    {
        return !is_null($this->previousRequest());
    }

    /**
     * Get the page before this one in the listing's own order: from page
     * two of a forward walk, page one again. On a cursor listing with a
     * separate backward parameter the page it returns was fetched with the
     * backward cursor, so its own {@link getNextPage()} and iteration keep
     * walking backward, as a walk started with the backward cursor does; a
     * page fetched with a previous token for the one cursor parameter, or an
     * offset or page-number page, walks forward again.
     * Before calling this method, you must check if there is a previous page
     * using {@link hasPreviousPage()}.
     *
     * @return static of static<Item>
     *
     * @throws APIStatusException
     */
    public function getPreviousPage(): static
    {
        $previous = $this->previousRequest();
        if (!$previous) {
            throw new \RuntimeException(
                'No previous page expected; please check `.hasPreviousPage()` before calling `.getPreviousPage()`.',
            );
        }

        return $this->fetchPage($previous);
    }

    /**
     * Iterator yielding each page (instance of static).
     *
     * @return \Generator<static>
     */
    public function getIterator(): \Generator
    {
        $page = $this;

        yield $page;
        while ($page->hasNextPage()) {
            $page = $page->getNextPage();

            yield $page;
        }
    }

    /**
     * Iterator yielding each item across all pages.
     *
     * @return \Generator<Item>
     */
    public function pagingEachItem(): \Generator
    {
        foreach ($this as $page) {
            foreach ($page->getItems() as $item) {
                yield $item;
            }
        }
    }

    /**
     * @internal
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    abstract protected function nextRequest(): ?array;

    /**
     * @internal
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    abstract protected function previousRequest(): ?array;

    /**
     * Sends a page request built by {@link nextRequest()} or {@link previousRequest()}.
     *
     * @param array{NormalizedRequest, RequestOptions} $request
     *
     * @return static of static<Item>
     *
     * @throws APIStatusException
     */
    private function fetchPage(array $request): static
    {
        [$req, $opts] = $request;
        // A later page is sent without the previous page's idempotency key: with a fresh one, or
        // none for a GET.
        [$req, $opts] = $this->client->nextPageRequest($req, opts: $opts);

        // @phpstan-ignore-next-line argument.type
        /** @var BaseResponse<static> */
        $response = $this->client->request(
            ...$req,
            convert: $this->convert,
            page: $this::class,
            options: $opts,
        );

        // @phpstan-ignore-next-line return.type
        return $response->parse();
    }

    /**
     * @internal
     *
     * The value `$headers` sends for the paging header `$name`, compared
     * case-insensitively as HTTP header names are. The last spelling wins, as
     * `Util::withSetHeaders` applies them in order.
     *
     * @param array<array-key,mixed> $headers
     */
    private static function pagingHeader(array $headers, string $name): mixed
    {
        $value = null;
        foreach ($headers as $key => $candidate) {
            if (0 === strcasecmp((string) $key, $name)) {
                $value = $candidate;
            }
        }

        return $value;
    }

    /**
     * @internal
     *
     * `$headers` with every spelling of the paging header `$name` removed,
     * then `$name` set to `$value` unless it is null. A spelling left beside
     * the new value would be sent after it, and so in its place.
     *
     * @param array<array-key,mixed> $headers
     *
     * @return array<array-key,mixed>
     */
    private static function withPagingHeader(
        array $headers,
        string $name,
        mixed $value,
    ): array {
        $headers = array_filter(
            $headers,
            static fn($key): bool => 0 !== strcasecmp((string) $key, $name),
            ARRAY_FILTER_USE_KEY,
        );
        if (null !== $value) {
            $headers[$name] = $value;
        }

        return $headers;
    }

    /**
     * @internal
     *
     * `$options` without the paging headers `$names` in its `extraHeaders`.
     * The stored request already carries the caller's extra headers, so a
     * later page that left them in would send the caller's cursor after the
     * one the page set.
     *
     * @param list<string> $names
     */
    private static function withoutPagingHeaders(
        RequestOptions $options,
        array $names,
    ): RequestOptions {
        // `??` because an option the caller never set is left uninitialized rather than null.
        $headers = $options->extraHeaders ?? null;
        if (null === $headers) {
            return $options;
        }

        foreach ($names as $name) {
            $headers = self::withPagingHeader(
                $headers,
                name: $name,
                value: null,
            );
        }

        // @phpstan-ignore-next-line argument.type
        return $options->withExtraHeaders($headers);
    }

    /**
     * @internal
     *
     * `$options` without the paging body keys `$names` in its
     * `extraBodyParams`. The stored request's body already carries the
     * caller's extras, and `buildRequest` merges them over it again on every
     * replay, so one left in would put the caller's cursor back over the one
     * the page set.
     *
     * @param list<string> $names
     */
    private static function withoutPagingBodyParams(
        RequestOptions $options,
        array $names,
    ): RequestOptions {
        // `??` because an option the caller never set is left uninitialized rather than null.
        $extra = $options->extraBodyParams ?? null;
        $params = $extra instanceof \stdClass
            ? get_object_vars($extra)
            : $extra;
        if (!is_array($params)) {
            return $options;
        }

        return $options->withExtraBodyParams(array_diff_key(
            $params,
            array_flip($names),
        ));
    }
}
