<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Conversion;

use ScalarSdk\Core\Attributes\Optional;
use ScalarSdk\Core\Attributes\Required;
use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Core\Conversion;
use ScalarSdk\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class ModelOf implements Converter
{
    /**
     * @var array<string, PropertyInfo>
     */
    public readonly array $properties;

    /**
     * @param \ReflectionClass<BaseModel> $class
     */
    public function __construct(
        public readonly \ReflectionClass $class,
    ) {
        $properties = [];

        foreach ($this->class->getProperties() as $property) {
            $attributes = [
                ...$property->getAttributes(Required::class),
                ...$property->getAttributes(Optional::class),
            ];

            if (!empty($attributes)) {
                $name = $property->getName();
                $properties[$name] = new PropertyInfo($property);
            }
        }
        $this->properties = $properties;
    }

    public function coerce(mixed $value, CoerceState $state): mixed
    {
        if ($value instanceof $this->class->name) {
            ++$state->yes;

            return $value;
        }

        // A non-empty list is not an object, unless every one of its keys is a property's wire name:
        // `json_decode` keys `{"0": …}` as the integer `0`, which makes such an object a list.
        if (
            !is_array($value)
            || !empty($value)
            && array_is_list($value)
            && !$this->namesEveryKey($value)
        ) {
            ++$state->no;

            return $value;
        }

        ++$state->yes;

        // Copied by assignment rather than spread: spreading renumbers integer keys, so a `"42"` member
        // `json_decode` keyed as `42` would arrive as `0` and miss the property it names.
        $val = $value;
        $acc = [];

        foreach ($this->properties as $name => $info) {
            $srcName = $state->translateNames ? $info->apiName : $name;
            if (!array_key_exists($srcName, array: $val)) {
                if ($info->optional) {
                    ++$state->yes;
                } elseif ($info->nullable) {
                    ++$state->maybe;
                } else {
                    ++$state->no;
                }

                continue;
            }

            $item = $val[$srcName];
            unset($val[$srcName]);

            if (is_null($item) && ($info->nullable || $info->optional)) {
                if ($info->nullable) {
                    ++$state->yes;
                } elseif ($info->optional) {
                    ++$state->maybe;
                }
                $acc[$name] = null;
            } else {
                $coerced = Conversion::coerce(
                    $info->type,
                    value: $item,
                    state: $state,
                );
                $acc[$name] = $coerced;
            }
        }

        foreach ($val as $name => $item) {
            $acc[$name] = $item;
        }

        // @phpstan-ignore-next-line return.type
        return $this->from($acc);
    }

    public function dump(mixed $value, DumpState $state): mixed
    {
        $model = $value instanceof BaseModel;
        if ($model) {
            $value = $value->toProperties();
        }

        if (is_array($value)) {
            ++$state->yes;
            $acc = [];

            foreach ($value as $name => $item) {
                if (array_key_exists($name, array: $this->properties)) {
                    ++$state->yes;
                    $info = $this->properties[$name];
                    $acc[$info->apiName] = Conversion::dump(
                        $info->type,
                        value: $item,
                        state: $state,
                    );
                } else {
                    $acc[$name] = Conversion::dump_unknown(
                        $item,
                        state: $state,
                    );
                }
            }

            // A model whose keys happen to run `0`, `1`, … is encoded as an object, not a list: a model
            // instance, or an array shape keyed by property names (`['value0' => …]`) that the wire
            // names turned into a list. Only an input that was already a list stays one, so a raw list
            // dumped through a union's model arm is still sent as a list.
            return empty($acc)
            || ($model || !array_is_list($value)) && array_is_list($acc)
                ? (object) $acc
                : $acc;
        }

        ++$state->no;

        return Conversion::dump_unknown($value, state: $state);
    }

    /**
     * Whether every key of a list-shaped array is the wire name of one of this model's properties.
     *
     * @param list<mixed> $value
     */
    private function namesEveryKey(array $value): bool
    {
        $apiNames = array_map(
            static fn(PropertyInfo $info) => $info->apiName,
            array: $this->properties,
        );

        foreach (array_keys($value) as $key) {
            if (!in_array((string) $key, $apiNames, strict: true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function from(array $data): BaseModel
    {
        $instance = $this->class->newInstanceWithoutConstructor();
        // Skipping the constructor leaves every typed property uninitialized, and reading one throws
        // rather than reaching `__get`. An omitted optional or nullable property is unset instead, as
        // the constructor does, so it reads as null and stays omitted when re-serialized. A required,
        // non-nullable one stays uninitialized: the response broke its contract, and PHP's own error
        // says which property is missing.
        foreach ($this->properties as $name => $info) {
            $property = $info->property;
            if (
                !array_key_exists($name, array: $data)
                && !$property->hasDefaultValue()
                && ($info->optional || $info->nullable)
            ) {
                unset($instance->{$name});
            }
        }
        // @phpstan-ignore-next-line
        $instance->__unserialize($data);

        return $instance;
    }
}
