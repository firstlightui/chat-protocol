<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Message;
use FirstlightUI\ChatProtocol\Support\Field;

/** `GET /conversations/{conversation}/messages` */
final readonly class MessagePage
{
    /** @param  list<Message>  $messages */
    public function __construct(public array $messages, public bool $hasMore)
    {
        $previous = 0;
        foreach ($messages as $message) {
            if ($message->seq <= $previous) {
                throw InvalidPayload::field('messages', 'oldest first, in increasing seq');
            }
            $previous = $message->seq;
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            array_map(fn ($m) => Message::fromArray((array) $m), Field::list($data, 'messages')),
            Field::bool($data, 'has_more'),
        );
    }

    public function toArray(): array
    {
        return [
            'messages' => array_map(fn (Message $m) => $m->toArray(), $this->messages),
            'has_more' => $this->hasMore,
        ];
    }
}
