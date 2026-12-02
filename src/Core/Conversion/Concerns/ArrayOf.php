<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Conversion\Concerns;

use ScalarSdk\Core\Conversion;
use ScalarSdk\Core\Conversion\CoerceState;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;
use ScalarSdk\Core\Conversion\DumpState;

/**
 * @internal
 */
trait ArrayOf
{
    private readonly Converter|ConverterSource|string|null $type;

    public function __construct(
        Converter|ConverterSource|string|null $type = null,
        Converter|ConverterSource|string|null $enum = null,
        Converter|ConverterSource|string|null $union = null,
        private readonly bool $nullable = false,
    ) {
        $this->type = $type ?? $enum ?? $union;
        assert(!is_null($this->type));
    }

    public function coerce(mixed $value, CoerceState $state): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        ++$state->yes;

        $acc = [];
        foreach ($value as $k => $v) {
            if ($this->nullable && is_null($v)) {
                ++$state->yes;
                $acc[$k] = null;
            } elseif (
                $state->keepsDateTimeStrings
                && is_string($v)
                && Conversion::isDateTimeTarget($this->type)
            ) {
                // A string the caller put in a list or map of date-times stays that string and is sent
                // as written, scored as before these items decoded at all; only a response decodes it.
                ++$state->no;
                $acc[$k] = $v;
            } else {
                $acc[$k] = Conversion::coerce(
                    $this->type,
                    value: $v,
                    state: $state,
                );
            }
        }

        return $acc;
    }

    public function dump(mixed $value, DumpState $state): mixed
    {
        if (!is_array($value)) {
            return Conversion::dump_unknown($value, state: $state);
        }
        ++$state->yes;

        if (empty($value)) {
            return $this->empty();
        }

        $acc = [];
        foreach ($value as $k => $v) {
            if ($this->nullable && is_null($v)) {
                ++$state->yes;
                $acc[$k] = null;
            } else {
                $acc[$k] = Conversion::dump(
                    $this->type,
                    value: $v,
                    state: $state,
                );
            }
        }

        return $acc;
    }

    // @phpstan-ignore-next-line missingType.iterableValue
    private function empty(): array|object
    {
        return (object) [];
    }
}
