<?php

namespace FirstlightUI\ChatProtocol\Broadcasts;

use FirstlightUI\ChatProtocol\Protocol;
use FirstlightUI\ChatProtocol\Support\Field;

/** The `client-typing` whisper on a conversation channel. */
final readonly class Typing
{
    public const EVENT = Protocol::TYPING_EVENT;

    public function __construct(public string $user, public string $name) {}

    public static function fromArray(array $data): self
    {
        return new self(Field::string($data, 'user'), Field::string($data, 'name'));
    }

    public function toArray(): array
    {
        return ['user' => $this->user, 'name' => $this->name];
    }
}
