<?php

namespace FirstlightUI\ChatProtocol\Broadcasts;

use FirstlightUI\ChatProtocol\Enums\ConversationChange;
use FirstlightUI\ChatProtocol\Support\Field;

/** `chat.conversation` on the user channel. */
final readonly class ConversationChanged
{
    public const EVENT = 'chat.conversation';

    public function __construct(public string $conversation, public ConversationChange $change) {}

    public static function fromArray(array $data): self
    {
        return new self(Field::ulid($data, 'conversation'), Field::enum($data, 'change', ConversationChange::class));
    }

    public function toArray(): array
    {
        return ['conversation' => $this->conversation, 'change' => $this->change->value];
    }
}
