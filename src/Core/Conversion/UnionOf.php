<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Conversion;

use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Core\Conversion;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;

/**
 * @internal
 */
final class UnionOf implements Converter
{
    /**
     * @param array<string, Converter|ConverterSource|string>|list<Converter|ConverterSource|string> $variants
     */
    public function __construct(
        private readonly array $variants,
        private readonly ?string $discriminator = null,
    ) {}

    public function coerce(mixed $value, CoerceState $state): mixed
    {
        if (!is_null($target = $this->resolveVariant(value: $value))) {
            return Conversion::coerce($target, value: $value, state: $state);
        }

        // Only while decoding: a string the caller set keeps going through the scoring below, where a
        // `string` arm holds it as it did before date-time arms decoded at all. The pick counts as the
        // exact match the `string` arm would have scored, so an enclosing union ranks it as before.
        if (
            !$state->keepsDateTimeStrings
            && !is_null($target = $this->dateTimeVariant(value: $value))
        ) {
            ++$state->yes;

            return Conversion::coerce($target, value: $value);
        }

        $alternatives = [];
        foreach ($this->variants as $_ => $variant) {
            ++$state->branched;
            // A value the caller set is scored as one inside each arm too; the arms read wire names, as
            // they always have.
            $newState =
                new CoerceState(keepsDateTimeStrings: $state->keepsDateTimeStrings);

            $coerced = Conversion::coerce(
                $variant,
                value: $value,
                state: $newState,
            );
            if (($newState->no + $newState->maybe) === 0) {
                $state->yes += $newState->yes;

                return $coerced;
            }
            if ($newState->maybe > 0) {
                $alternatives[] = [
                    [-$newState->yes, -$newState->maybe, $newState->no],
                    $newState,
                    $coerced,
                ];
            }
        }

        usort(
            $alternatives,
            static fn(array $a, array $b): int => (
                $a[0][0] <=> $b[0][0]
                ?: $a[0][1] <=> $b[0][1]
                ?: $a[0][2] <=> $b[0][2]
            ),
        );

        if (empty($alternatives)) {
            ++$state->no;

            return $value;
        }

        [[, $newState, $best]] = $alternatives;
        $state->yes += $newState->yes;
        $state->maybe += $newState->maybe;
        $state->no += $newState->no;

        return $best;
    }

    public function dump(mixed $value, DumpState $state): mixed
    {
        if (!is_null($target = $this->resolveVariant(value: $value))) {
            return Conversion::dump($target, value: $value, state: $state);
        }

        $alternatives = [];
        foreach ($this->variants as $_ => $variant) {
            ++$state->branched;
            if ($value instanceof $variant) {
                return Conversion::dump($variant, value: $value, state: $state);
            }

            $newState = new DumpState();
            $dumped = Conversion::dump(
                $variant,
                value: $value,
                state: $newState,
            );
            if (($newState->no + $newState->maybe) === 0) {
                $state->yes += $newState->yes;

                return $dumped;
            }
            if ($newState->maybe > 0) {
                $alternatives[] = [
                    [-$newState->yes, -$newState->maybe, $newState->no],
                    $newState,
                    $dumped,
                ];
            }
        }

        usort(
            $alternatives,
            static fn(array $a, array $b): int => (
                $a[0][0] <=> $b[0][0]
                ?: $a[0][1] <=> $b[0][1]
                ?: $a[0][2] <=> $b[0][2]
            ),
        );

        if (empty($alternatives)) {
            ++$state->no;

            return Conversion::dump_unknown($value, state: $state);
        }

        [[, $newState, $best]] = $alternatives;
        $state->yes += $newState->yes;
        $state->maybe += $newState->maybe;
        $state->no += $newState->no;

        return $best;
    }

    /**
     * The date-time arm a strict RFC 3339 / ISO 8601 string decodes through, if the union has one.
     *
     * A `string` arm matches the same value exactly, so scoring alone would let whichever arm the
     * spec lists first win; checking the date-time arm up front decodes the value to a
     * `\DateTimeInterface` whatever the arm order. Any other string falls through to the scoring
     * below, where the `string` arm keeps it.
     */
    private function dateTimeVariant(mixed $value): ?string
    {
        if (!is_string($value) || is_null(Conversion::parseTimestamp($value))) {
            return null;
        }

        foreach ($this->variants as $variant) {
            if (Conversion::isDateTimeTarget($variant)) {
                return $variant;
            }
        }

        return null;
    }

    /**
     * The key an array shape spells the discriminator under, or null when it carries none.
     *
     * A decoded response uses the wire name; an array shape a caller builds by hand is keyed by
     * property name, which differs for a discriminator like `movement_kind` (`movementKind`). The
     * property name is the one an arm's model declares for that wire name.
     *
     * @param array<array-key, mixed> $value
     */
    private function discriminatorKey(array $value): ?string
    {
        if (array_key_exists($this->discriminator, array: $value)) {
            return $this->discriminator;
        }

        foreach ($this->variants as $variant) {
            if (
                !is_string($variant)
                || !is_a($variant, class: BaseModel::class, allow_string: true)
            ) {
                continue;
            }

            $converter = $variant::converter();
            if (!$converter instanceof ModelOf) {
                continue;
            }

            foreach ($converter->properties as $name => $info) {
                if (
                    $info->apiName === $this->discriminator
                    && array_key_exists($name, array: $value)
                ) {
                    return $name;
                }
            }
        }

        return null;
    }

    private function resolveVariant(mixed $value): Converter|ConverterSource|string|null
    {
        if ($value instanceof BaseModel) {
            return $value::class;
        }

        if (
            null !== $this->discriminator
            && is_array($value)
            && !is_null($key = $this->discriminatorKey(value: $value))
        ) {
            $discriminator = $value[$key];
            // A caller building the array shape by hand may pass the discriminator as the generated
            // enum's case rather than its wire string; both name the same arm.
            if ($discriminator instanceof \BackedEnum) {
                $discriminator = $discriminator->value;
            }
            if (!is_string($discriminator)) {
                return null;
            }

            return $this->variants[$discriminator] ?? null;
        }

        return null;
    }
}
