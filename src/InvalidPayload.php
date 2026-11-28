<?php

namespace FirstlightUI\ChatProtocol;

/** A payload that does not follow the protocol. */
final class InvalidPayload extends \InvalidArgumentException
{
    public static function field(string $key, string $expected): self
    {
        return new self("Chat protocol field `{$key}` must be {$expected}.");
    }
}
