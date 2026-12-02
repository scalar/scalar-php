<?php

declare(strict_types=1);

namespace ScalarSdk\Core;

use ScalarSdk\Core\Conversion\CoerceState;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;
use ScalarSdk\Core\Conversion\DumpState;
use ScalarSdk\Core\Conversion\EnumOf;

/**
 * @internal
 */
final class Conversion
{
    /**
     * `dateTimeSettings.fallbackFormats`, one anchored pattern per spelling, with named `year`,
     * `month`, `day`, `hour`, `minute`, `second`, `fraction` and `offset` groups.
     *
     * @var list<string>
     */
    private const DATE_TIME_FALLBACK_FORMATS = [];

    public static function dump_unknown(mixed $value, DumpState $state): mixed
    {
        if (is_array($value)) {
            return array_map(static fn($v) => self::dump_unknown(
                $v,
                state: $state,
            ), array: $value);
        }

        if (is_object($value)) {
            if ($value instanceof FileParam) {
                return $value;
            }

            if (is_a($value, class: ConverterSource::class)) {
                return $value::converter()->dump($value, state: $state);
            }

            if (is_a($value, class: \BackedEnum::class)) {
                return $value->value;
            }

            if (is_a($value, class: \DateTimeInterface::class)) {
                return date_format($value, format: \DateTimeInterface::RFC3339);
            }

            if (is_a($value, class: \JsonSerializable::class)) {
                return $value->jsonSerialize();
            }

            $acc = get_object_vars($value);

            return empty($acc)
                ? (object) $acc
                : self::dump_unknown($acc, state: $state);
        }

        return $value;
    }

    public static function coerce(
        Converter|ConverterSource|string $target,
        mixed $value,
        CoerceState $state = new CoerceState(),
    ): mixed {
        if ($value instanceof $target) {
            ++$state->yes;

            return $value;
        }

        if (is_a($target, class: ConverterSource::class, allow_string: true)) {
            $target = $target::converter();
        }

        if ($target instanceof Converter) {
            return $target->coerce($value, state: $state);
        }

        // BackedEnum class-name targets: wrap in EnumOf so enum values are scored
        // against the enum's cases. Without this, tryConvert's default case scores
        // any class-name target as `no`, even when the value is a valid enum member.
        if (is_a($target, class: \BackedEnum::class, allow_string: true)) {
            return EnumOf::fromBackedEnum($target)->coerce(
                $value,
                state: $state,
            );
        }

        return self::tryConvert($target, value: $value, state: $state);
    }

    public static function dump(
        Converter|ConverterSource|string $target,
        mixed $value,
        DumpState $state = new DumpState(),
    ): mixed {
        if ($target instanceof Converter) {
            return $target->dump($value, state: $state);
        }

        if (is_a($target, class: ConverterSource::class, allow_string: true)) {
            return $target::converter()->dump($value, state: $state);
        }

        // BackedEnum class-name targets: wrap in EnumOf so enum values are scored
        // against the enum's cases. Without this, tryConvert's default case scores
        // any class-name target as `no`, even when the value is a valid enum member.
        if (is_a($target, class: \BackedEnum::class, allow_string: true)) {
            return EnumOf::fromBackedEnum($target)->dump($value, state: $state);
        }

        self::tryConvert($target, value: $value, state: $state);

        return self::dump_unknown($value, state: $state);
    }

    /**
     * Parses an RFC 3339 / ISO 8601 date-time — a calendar date, a time of day, and an optional `Z` or
     * numeric offset — or returns null for anything else.
     *
     * Stricter than the `\DateTime` constructors on purpose: those also accept strings that name no
     * date-time at all (`""`, `"now"`, `"tomorrow"`) and read a bare number such as `"2024"` as a time
     * of day, so a union arm scored on them would claim plain strings. A value without an offset is
     * read as UTC rather than in PHP's configured default timezone, so the instant it decodes to does
     * not depend on the host's `date.timezone`.
     */
    public static function parseTimestamp(string $value): ?\DateTimeImmutable
    {
        if (
            1 !== preg_match(
                '/^(\d{4})-(\d{2})-(\d{2})[Tt ](\d{2}):(\d{2})(?::(\d{2})(?:[.,](\d+))?)?([Zz]|([+-])(\d{2})(?::?(\d{2}))?)?$/D',
                $value,
                $parts,
            )
        ) {
            return null;
        }

        [, $year, $month, $day, $hour, $minute] = $parts;
        $second = $parts[6] ?? '';
        $second = '' === $second ? '00' : $second;
        $fraction = substr(
            str_pad($parts[7] ?? '', length: 6, pad_string: '0'),
            offset: 0,
            length: 6,
        );
        $sign = $parts[9] ?? '';
        $offsetHours = '' === $sign ? '00' : $parts[10];
        $offsetMinutes = $parts[11] ?? '';
        $offsetMinutes = '' === $offsetMinutes ? '00' : $offsetMinutes;

        // The pattern only checks digit counts; a date like 2024-02-30 or an hour of 25 would
        // otherwise roll over into a different instant instead of being rejected.
        if (
            !checkdate((int) $month, (int) $day, (int) $year)
            || (int) $hour > 23
            || (int) $minute > 59
            || (int) $second > 59
            || (int) $offsetHours > 23
            || (int) $offsetMinutes > 59
        ) {
            return null;
        }

        $canonical = sprintf(
            '%s-%s-%sT%s:%s:%s.%s%s%s:%s',
            $year,
            $month,
            $day,
            $hour,
            $minute,
            $second,
            $fraction,
            '-' === $sign ? '-' : '+',
            $offsetHours,
            $offsetMinutes,
        );
        $parsed = \DateTimeImmutable::createFromFormat(
            '!Y-m-d\\TH:i:s.uP',
            $canonical,
        );

        return false === $parsed ? null : $parsed;
    }

    /**
     * A value spelled in one of the configured `dateTimeSettings.fallbackFormats`, as the instant it
     * names; false when the only patterns it matched give an impossible date or time, and null when
     * none matched.
     *
     * A match is rewritten into the RFC 3339 spelling and read by {@see parseTimestamp}, so a value
     * without an offset is read in UTC. PHP rolls an impossible date or time over (`31/02` to March 3)
     * rather than refusing it, so such a match is skipped for the next pattern, as the other targets'
     * parsers fall through.
     */
    private static function parseFallbackFormat(string $value): \DateTimeImmutable|false|null
    {
        $impossible = false;
        foreach (self::DATE_TIME_FALLBACK_FORMATS as $pattern) {
            if (1 !== preg_match($pattern, $value, $m)) {
                continue;
            }
            // A fraction past microseconds is cut, not rounded: PHP's date-times hold six digits.
            $fraction = substr(str_pad($m['fraction'] ?? '', 6, '0'), 0, 6);
            $datetime = self::parseTimestamp(sprintf(
                '%s-%s-%sT%s:%s:%s.%s%s',
                $m['year'],
                $m['month'],
                $m['day'],
                $m['hour'] ?? '00',
                $m['minute'] ?? '00',
                $m['second'] ?? '00',
                $fraction,
                $m['offset'] ?? '',
            ));
            if (!is_null($datetime)) {
                return $datetime;
            }
            $impossible = true;
        }

        return $impossible ? false : null;
    }

    /**
     * Decodes a string bound for a date-time target, or returns null when it names no date-time.
     *
     * A strict RFC 3339 / ISO 8601 value and any other dated value the `\DateTime` constructor reads
     * (a bare date, an RFC 2822 date) both count as a maybe, as the constructor's parse always did, so
     * scoring ranks a model arm holding one exactly as before and a `string` arm outranks it. A union
     * with a date-time arm takes a strict value through that arm up front instead, counted as the exact
     * match a `string` arm would have scored (`UnionOf::coerce`). A numeric string is never read as a date, since the constructor
     * would take `"2024"` for 20:24 today.
     */
    private static function parseDateTime(
        string $value,
        CoerceState|DumpState $state,
    ): ?\DateTimeImmutable {
        // A configured fallback format is tried first, since PHP's own parser takes nearly any text
        // and reads `01/02/2026` as January 2, so a format tried after it would never be reached. A
        // value only impossible matches claimed is not handed to that parser, which would roll it
        // over too: it stays the string it was.
        $fallback = self::parseFallbackFormat($value);
        if (false === $fallback) {
            return null;
        }
        if (!is_null($fallback)) {
            ++$state->maybe;

            return $fallback;
        }

        if (!is_null($datetime = self::parseTimestamp($value))) {
            ++$state->maybe;

            return $datetime;
        }

        // The constructor also reads strings that name no calendar date (`"now"`, `"+1 day"`) and
        // silently rolls an impossible one (`2024-02-30`) into the next month; neither is a value the
        // server meant as a date, so only a clean parse that yields a year, month and day is kept.
        $parsed = date_parse($value);
        if (
            is_numeric($value)
            || 0 !== $parsed['error_count']
            || 0 !== $parsed['warning_count']
            || false === $parsed['year']
            || false === $parsed['month']
            || false === $parsed['day']
        ) {
            return null;
        }

        try {
            $datetime = new \DateTimeImmutable(
                $value,
                new \DateTimeZone('UTC'),
            );
        } catch (\Exception) {
            return null;
        }

        // A relative phrase beside the date (`"2024-01-02 +1 day"`, `"… tomorrow"`) or a weekday the
        // date does not fall on (`"Fri, 02 Jan 2024"`) parses cleanly but moves the constructed value
        // off the date and time the string spells out, so a value whose fields changed is not kept.
        $fields = array_map(
            intval(...),
            explode(' ', $datetime->format('Y n j G i s')),
        );
        if (
            $fields !== [
                $parsed['year'],
                $parsed['month'],
                $parsed['day'],
                (int) $parsed['hour'],
                (int) $parsed['minute'],
                (int) $parsed['second'],
            ]
        ) {
            return null;
        }
        ++$state->maybe;

        return $datetime;
    }

    /**
     * Whether a converter target names a date-time class, the spelling `tryConvert` decodes into a
     * `\DateTimeInterface`.
     */
    public static function isDateTimeTarget(Converter|ConverterSource|string $target): bool
    {
        return (
            is_string($target)
            && in_array(
                ltrim($target, characters: '\\'),
                haystack: [
                    'DateTimeInterface',
                    'DateTimeImmutable',
                    'DateTime',
                ],
                strict: true,
            )
        );
    }

    private static function tryConvert(
        Converter|ConverterSource|string $target,
        mixed $value,
        CoerceState|DumpState $state,
    ): mixed {
        switch ($target) {
            case 'mixed':
                ++$state->yes;

                return $value;

            case 'null':
                if (is_null($value)) {
                    ++$state->yes;

                    return null;
                }

                ++$state->maybe;

                return null;

            case 'bool':
                if (is_bool($value)) {
                    ++$state->yes;

                    return $value;
                }

                ++$state->no;

                return $value;

            case 'int':
                if (is_int($value)) {
                    ++$state->yes;

                    return $value;
                }

                if (is_float($value)) {
                    ++$state->maybe;

                    return (int) $value;
                }

                if (is_string($value) && ctype_digit($value)) {
                    ++$state->maybe;

                    return (int) $value;
                }

                ++$state->no;

                return $value;

            case 'float':
                if (is_numeric($value)) {
                    ++$state->yes;

                    return (float) $value;
                }

                if (is_string($value) && is_numeric($value)) {
                    ++$state->maybe;

                    return (float) $value;
                }

                ++$state->no;

                return $value;

            case 'string':
                if (is_string($value)) {
                    ++$state->yes;

                    return $value;
                }

                if (is_numeric($value)) {
                    ++$state->maybe;

                    return (string) $value;
                }

                if ($value instanceof \Generator) {
                    // A response body read as text: capped like a JSON body, since an endless one
                    // would otherwise be held whole (twice, as chunks and joined) until memory ran out.
                    return Util::joinAtMost($value, Util::MAX_BODY_BYTES);
                }

                ++$state->no;

                return $value;

            case 'DateTimeInterface':
            case 'DateTimeImmutable':
                if (
                    is_string($value)
                    && !is_null(
                        $datetime = self::parseDateTime($value, state: $state),
                    )
                ) {
                    return $datetime;
                }

                ++$state->no;

                return $value;

            case 'DateTime':
                if (
                    is_string($value)
                    && !is_null(
                        $datetime = self::parseDateTime($value, state: $state),
                    )
                ) {
                    return \DateTime::createFromImmutable($datetime);
                }

                ++$state->no;

                return $value;

            default:
                ++$state->no;

                return $value;
        }
    }
}
