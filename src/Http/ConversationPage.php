<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\Conversation;
use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Support\Field;
use FirstlightUI\ChatProtocol\Support\Ids;

/** `GET /conversations` */
final readonly class ConversationPage
{
    /**
     * @param  list<Conversation>  $conversations
     * @param  list<string>  $removed
     */
    public function __construct(
        public array $conversations,
        public array $removed,
        public string $cursor,
        public bool $hasMore,
        public int $totalUnread,
    ) {}

    public static function fromArray(array $data): self
    {
        $removed = Field::list($data, 'removed');
        foreach ($removed as $id) {
            (is_string($id) && Ids::isUlid($id)) || throw InvalidPayload::field('removed', 'a list of ULIDs');
        }

        return new self(
            array_map(fn ($c) => Conversation::fromArray((array) $c), Field::list($data, 'conversations')),
            $removed,
            Field::string($data, 'cursor'),
            Field::bool($data, 'has_more'),
            Field::int($data, 'total_unread'),
        );
    }

    public function toArray(): array
    {
        return [
            'conversations' => array_map(fn (Conversation $c) => $c->toArray(), $this->conversations),
            'removed' => $this->removed,
            'cursor' => $this->cursor,
            'has_more' => $this->hasMore,
            'total_unread' => $this->totalUnread,
        ];
    }
}
