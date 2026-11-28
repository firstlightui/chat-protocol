<?php

namespace FirstlightUI\ChatProtocol\Support;

use FirstlightUI\ChatProtocol\InvalidPayload;

/** @internal Reads typed fields from decoded JSON, naming the field when it is wrong. */
final class Field
{
    public static function string(array $data, string $key): string
    {
        $value = $data[$key] ?? null;
        if (! is_string($value) || $value === '') {
            throw InvalidPayload::field($key, 'a non-empty string');
        }

        return $value;
    }

    public static function nullableString(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;
        if ($value !== null && ! is_string($value)) {
            throw InvalidPayload::field($key, 'a string or null');
        }

        return $value;
    }

    public static function int(array $data, string $key, int $min = 0): int
    {
        $value = $data[$key] ?? null;
        if (! is_int($value) || $value < $min) {
            throw InvalidPayload::field($key, "an integer of at least {$min}");
        }

        return $value;
    }

    public static function nullableInt(array $data, string $key): ?int
    {
        if (($data[$key] ?? null) === null) {
            return null;
        }

        return self::int($data, $key);
    }

    public static function bool(array $data, string $key): bool
    {
        $value = $data[$key] ?? null;
        if (! is_bool($value)) {
            throw InvalidPayload::field($key, 'a boolean');
        }

        return $value;
    }

    /** @return list<mixed> */
    public static function list(array $data, string $key): array
    {
        $value = $data[$key] ?? null;
        if (! is_array($value) || ! array_is_list($value)) {
            throw InvalidPayload::field($key, 'a list');
        }

        return $value;
    }

    public static function object(array $data, string $key): array
    {
        $value = $data[$key] ?? null;
        if (! is_array($value) || ($value !== [] && array_is_list($value))) {
            throw InvalidPayload::field($key, 'an object');
        }

        return $value;
    }

    public static function nullableObject(array $data, string $key): ?array
    {
        return ($data[$key] ?? null) === null ? null : self::object($data, $key);
    }

    public static function time(array $data, string $key): \DateTimeImmutable
    {
        $value = self::string($data, $key);
        $time = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i:s.v\Z', $value, new \DateTimeZone('UTC'));
        if ($time === false) {
            throw InvalidPayload::field($key, 'a UTC time such as 2026-11-28T08:06:00.000Z');
        }

        return $time;
    }

    public static function nullableTime(array $data, string $key): ?\DateTimeImmutable
    {
        return ($data[$key] ?? null) === null ? null : self::time($data, $key);
    }

    public static function formatTime(?\DateTimeInterface $time): ?string
    {
        return $time === null
            ? null
            : \DateTimeImmutable::createFromInterface($time)->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z');
    }

    public static function ulid(array $data, string $key): string
    {
        $value = self::string($data, $key);
        if (! Ids::isUlid($value)) {
            throw InvalidPayload::field($key, 'a ULID');
        }

        return $value;
    }

    public static function uuid(array $data, string $key): string
    {
        $value = self::string($data, $key);
        if (! Ids::isUuid($value)) {
            throw InvalidPayload::field($key, 'a lower-case UUID');
        }

        return $value;
    }

    /**
     * @template T of \BackedEnum
     *
     * @param  class-string<T>  $enum
     * @return T
     */
    public static function enum(array $data, string $key, string $enum): \BackedEnum
    {
        $value = $data[$key] ?? null;
        $case = (is_string($value) || is_int($value)) ? $enum::tryFrom($value) : null;
        if ($case === null) {
            $allowed = implode(', ', array_map(fn ($c) => $c->value, $enum::cases()));
            throw InvalidPayload::field($key, "one of {$allowed}");
        }

        return $case;
    }
}
