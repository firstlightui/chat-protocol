<?php

namespace FirstlightUI\ChatProtocol\Broadcasts;

use FirstlightUI\ChatProtocol\Support\Field;

/** `chat.message` on the user channel: a hint to sync. */
final readonly class MessageStored
{
    public const EVENT = 'chat.message';

    public function __construct(public string $conversation, public int $seq, public string $id, public string $author) {}

    public static function fromArray(array $data): self
    {
        return new self(Field::ulid($data, 'conversation'), Field::int($data, 'seq', 1), Field::uuid($data, 'id'), Field::string($data, 'author'));
    }

    public function toArray(): array
    {
        return ['conversation' => $this->conversation, 'seq' => $this->seq, 'id' => $this->id, 'author' => $this->author];
    }
}
