<?php

namespace FirstlightUI\ChatProtocol\Broadcasts;

use FirstlightUI\ChatProtocol\Support\Field;

/** `chat.cursor` on the user channel. */
final readonly class CursorMoved
{
    public const EVENT = 'chat.cursor';

    public function __construct(public string $conversation, public string $user, public int $deliveredSeq, public int $readSeq) {}

    public static function fromArray(array $data): self
    {
        return new self(Field::ulid($data, 'conversation'), Field::string($data, 'user'), Field::int($data, 'delivered_seq'), Field::int($data, 'read_seq'));
    }

    public function toArray(): array
    {
        return ['conversation' => $this->conversation, 'user' => $this->user, 'delivered_seq' => $this->deliveredSeq, 'read_seq' => $this->readSeq];
    }
}
