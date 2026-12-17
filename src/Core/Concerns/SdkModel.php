<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Concerns;

use ScalarSdk\Core\Contracts\BaseModel;
use ScalarSdk\Core\Conversion;
use ScalarSdk\Core\Conversion\CoerceState;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\ModelOf;
use ScalarSdk\Core\Util;

/**
 * @internal
 *
 * @template-covariant Shape of array<string, mixed>
 */
trait SdkModel
{
    private static ModelOf $converter;

    /**
     * @var array<string, mixed> keeps track of undocumented data
     */
    private array $_data = [];

    /**
     * @internal
     *
     * @return array<string, mixed>
     */
    public function __serialize(): array
    {
        $properties = $this->toProperties();

        return array_map(static fn($v) => self::serialize(
            $v,
        ), array: $properties);
    }

    /**
     * @internal
     *
     * @param array<string, mixed> $data
     */
    public function __unserialize(array $data): void
    {
        foreach ($data as $key => $value) {
            // @phpstan-ignore-next-line argument.type
            $this->offsetSet($key, value: $value);
        }
    }

    /**
     * Like {@link __unserialize()}, but for a raw API payload, whose keys are the API's property names
     * rather than the PHP property names.
     *
     * The payload is decoded the way a response body is, so a key is renamed to its property's name
     * at every depth: in this model and in every nested model, list and union it holds. A key no
     * property is sent under is kept as an undocumented member. The decoded members are then filed
     * the way `__unserialize` files them.
     *
     * @param array<string, mixed> $data
     */
    public function unserializeFromApiPayload(array $data): void
    {
        // Name translation is on by default: this is the state a response decode starts from.
        $decoded = Conversion::coerce(
            static::converter(),
            value: $data,
            state: new CoerceState(),
        );

        // A payload the converter does not read as this model (a list keyed `0`, `1`, … that names no
        // property) comes back as it was, and is filed as given, like `__unserialize` would.
        $this->__unserialize(
            $decoded instanceof BaseModel ? $decoded->toProperties() : $data,
        );
    }

    /**
     * @internal
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return $this->__serialize();
    }

    /**
     * @internal
     */
    public function __toString(): string
    {
        return Util::prettyEncodeJson($this->__debugInfo());
    }

    /**
     * @internal
     *
     * Magic get is intended to occur when we have manually unset
     * a native class property, indicating an omitted value,
     * or a property overridden with an incongruent type
     *
     * @throws \Exception
     */
    public function __get(string $key): mixed
    {
        if (!array_key_exists($key, array: self::$converter->properties)) {
            throw new \RuntimeException(
                "Property '{$key}' does not exist in {$this}::class",
            );
        }

        // The unset property was overridden by a value with an incongruent type.
        // It's forbidden for an optional value to be `null` in the payload.
        if (array_key_exists($key, array: $this->_data)) {
            throw new \Exception(
                "The {$key} property is overridden, use the array access ['{$key}'] syntax to the raw payload property.",
            );
        }

        // A property which was unset because its value was omitted is being accessed.
        // Return null to match user's expectations.
        // @phpstan-ignore-next-line return.type
        return null;
    }

    /**
     * @internal
     *
     * @return Shape
     */
    public function toProperties(): array
    {
        // `array_replace` rather than a spread: spreading renumbers integer keys, so an undocumented
        // `"42"` member would serialize as `0`.
        // @phpstan-ignore-next-line return.type
        return array_replace(Util::get_object_vars($this), $this->_data);
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function offsetExists(mixed $offset): bool
    {
        $offset = self::offsetKey($offset);

        if (array_key_exists($offset, array: $this->_data)) {
            return true;
        }

        if (array_key_exists($offset, array: self::$converter->properties)) {
            if (isset($this->{$offset})) {
                return true;
            }

            $property = self::$converter->properties[$offset]->property;

            return $property->isInitialized($this);
        }

        return false;
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function &offsetGet(mixed $offset): mixed
    {
        $offset = self::offsetKey($offset);

        // @phpstan-ignore-next-line function.alreadyNarrowedType
        if (!$this->offsetExists($offset)) {
            // @phpstan-ignore-next-line return.type
            return null;
        }

        if (array_key_exists($offset, array: $this->_data)) {
            // @phpstan-ignore-next-line return.type
            return $this->_data[$offset];
        }

        // @phpstan-ignore-next-line return.type
        return $this->{$offset};
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
        $offset = self::offsetKey($offset);

        $type = array_key_exists($offset, array: self::$converter->properties)
            ? self::$converter->properties[$offset]->type
            : 'mixed';

        // A value the caller sets: through a builder, array access, `fromArray` or `__unserialize`. A
        // response decode lands here too, as `ModelOf::from` files the members it decoded; coercing
        // them again as caller values leaves each one as the decode left it.
        $coerced = Conversion::coerce(
            $type,
            value: $value,
            state: new CoerceState(
                translateNames: false,
                keepsDateTimeStrings: true,
            ),
        );

        // Keyed on the declared properties, not `property_exists`, which also matches this trait's own
        // `$_data` and `$converter`: a payload member named `_data` would otherwise be assigned over the
        // undocumented-member store, and the store unset when the assignment fails.
        if (array_key_exists($offset, array: self::$converter->properties)) {
            try {
                // @phpstan-ignore-next-line assign.propertyType
                $this->{$offset} = $coerced;
                unset($this->_data[$offset]);

                return;

                // @phpstan-ignore-next-line catch.neverThrown
            } catch (\TypeError) {
                unset($this->{$offset});
            }
        }

        $this->_data[$offset] = $coerced;
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function offsetUnset(mixed $offset): void
    {
        $offset = self::offsetKey($offset);

        // Declared properties only, as in `offsetSet`: unsetting `_data` would drop the member store.
        if (array_key_exists($offset, array: self::$converter->properties)) {
            unset($this->{$offset});
        }

        unset($this->_data[$offset]);
    }

    /**
     * @internal
     *
     * Dumps the instance itself rather than its serialized array, so `ModelOf::dump` sees a model at
     * every depth: a model whose members are keyed `0`, `1`, … is then written as a JSON object, not
     * a list, and an empty one as `{}`.
     *
     * @return array<string, mixed>|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        // @phpstan-ignore-next-line return.type
        return Conversion::dump(self::converter(), value: $this);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        // @phpstan-ignore-next-line argument.type
        return self::converter()->from($data);
    }

    /**
     * @internal
     */
    public static function converter(): Converter
    {
        if (isset(self::$converter)) {
            return self::$converter;
        }

        $class = new \ReflectionClass(static::class);

        return self::$converter = new ModelOf($class);
    }

    /**
     * @internal
     *
     * Normalizes an array-access key to the string the model stores it under.
     *
     * PHP turns a canonical integer string into an integer array key, so a body that `json_decode`
     * built from `{"42": …}` hands `__unserialize` the key `42`, not `"42"`. Such a key is spelled
     * back as the string the wire carried rather than refused, which would fail the whole decode.
     */
    private static function offsetKey(mixed $offset): string
    {
        if (is_int($offset)) {
            return (string) $offset;
        }

        if (!is_string($offset)) {
            throw new \InvalidArgumentException();
        }

        return $offset;
    }

    /**
     * @internal
     */
    private function initialize(): void
    {
        static::converter();

        foreach (self::$converter->properties as $name => $info) {
            if ($info->optional) {
                unset($this->{$name});
            }
        }
    }

    /**
     * @internal
     */
    private static function serialize(mixed $value): mixed
    {
        if ($value instanceof BaseModel) {
            return $value->toProperties();
        }

        if (is_array($value)) {
            return array_map(static fn($v) => self::serialize(
                $v,
            ), array: $value);
        }

        return $value;
    }
}
