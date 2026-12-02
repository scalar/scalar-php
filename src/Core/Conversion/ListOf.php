<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Conversion;

use ScalarSdk\Core\Conversion\Concerns\ArrayOf;
use ScalarSdk\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class ListOf implements Converter
{
    use ArrayOf {
        dump as private dumpEntries;
    }

    /**
     * Dumps every element, then re-indexes a list whose integer keys have gaps from zero.
     *
     * A list a caller filtered (`array_filter`, `array_unique`, `unset`) keeps its gapped keys, which
     * `array_is_list` rejects: the query encoder would write it as an object (`k[0]=a&k[2]=b`) under
     * every list format, and a JSON body would get an object rather than an array.
     *
     * An array with a string key is not a list at all, so it keeps its keys and scores as a `maybe`
     * match. A union that tries this variant before a map or model one (`oneOf: [array, object]`)
     * then falls through to the variant that fits, instead of taking this one and losing the keys.
     * A map keyed only by integers (PHP stores `'10'` as `10`) cannot be told from a filtered list,
     * so it is renumbered like one.
     */
    public function dump(mixed $value, DumpState $state): mixed
    {
        if (
            is_array($value)
            && !array_is_list($value)
            && [] !== array_filter(array_keys($value), 'is_string')
        ) {
            ++$state->maybe;

            return $this->dumpEntries($value, state: $state);
        }

        $dumped = $this->dumpEntries($value, state: $state);

        return is_array($dumped) ? array_values($dumped) : $dumped;
    }

    // @phpstan-ignore-next-line missingType.iterableValue
    private function empty(): array|object
    {
        return [];
    }
}
