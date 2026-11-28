<?php

namespace FirstlightUI\ChatProtocol\Support;

/** Identifier formats from the protocol's Identity section. */
final class Ids
{
    public static function isUlid(string $value): bool
    {
        return (bool) preg_match('/^[0-7][0-9A-HJKMNP-TV-Z]{25}$/', $value);
    }

    /** Any lower-case RFC 9562 UUID. Clients should send version 7. */
    public static function isUuid(string $value): bool
    {
        return (bool) preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $value);
    }
}
