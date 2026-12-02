<?php

namespace ScalarSdk\Core\Concerns;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use ScalarSdk\Core\Contracts\BaseStream;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;
use ScalarSdk\Core\Implementation\IteratorExit;

/**
 * @internal
 *
 * @template TRaw mixed
 * @template TEvent
 *
 * @implements BaseStream<TEvent>
 */
trait SdkStream
{
    /** @var \Generator<TRaw> */
    protected \Generator $stream;

    /** @var \Generator<TEvent> */
    private \Generator $generator;

    private bool $closed = false;

    public function __construct(
        protected string|Converter|ConverterSource $convert,
        protected RequestInterface $request,
        protected ResponseInterface $response,
        protected mixed $parsedBody,
    ) {
        // @phpstan-ignore-next-line
        $this->stream = $parsedBody;
        $this->generator = $this->parsedGenerator();
    }

    /**
     * What `var_dump()` and `print_r()` show. Both print private properties all the way down, and
     * a stream keeps the request as it was sent, so without this a printed stream would show the
     * credential headers or query the API is authenticated with.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'statusCode' => $this->response->getStatusCode(),
            'closed' => $this->closed,
        ];
    }

    /** @return \Iterator<TEvent> */
    public function getIterator(): \Iterator
    {
        return $this->generator;
    }

    /**
     * Closes the response body and ends iteration; closing again does nothing.
     *
     * The body is closed directly rather than by throwing into the generators that decode it: PHP
     * 8.3.30+, 8.4.17+ and 8.5.2+ can crash unwinding a suspended generator that has a `finally`
     * block, and a decoder left suspended would hold the body open. Only the generator of events is
     * thrown into, so a `parsedGenerator()` with cleanup of its own still runs it; both generators
     * are swapped for empty ones first, so iterating a closed stream yields nothing.
     */
    public function close(): void
    {
        $this->response->getBody()->close();

        if ($this->closed) {
            return;
        }
        $this->closed = true;

        [$generator, $this->generator] = [
            $this->generator,
            (static function (): \Generator {
                yield from [];
            })(),
        ];
        // Throws on its first pull, so a `parsedGenerator()` that had not started stops before reading.
        // The unreachable `yield` is what makes the closure a generator.
        $this->stream = (static function (): \Generator {
            throw new IteratorExit();

            yield;
        })();

        try {
            $generator->throw(new IteratorExit());
        } catch (IteratorExit $_) {
            // IteratorExit shouldn't be noticed.
        }
    }

    /** @return \Generator<TEvent> $stream */
    abstract private function parsedGenerator(): \Generator;
}
