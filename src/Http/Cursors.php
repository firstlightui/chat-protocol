<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Support\Field;

/** `POST /conversations/{conversation}/cursors` response */
final readonly class Cursors
{
    public function __construct(
        public int $deliveredSeq,
        public int $readSeq,
        public int $unread,
        public int $totalUnread,
    ) {
        if ($readSeq > $deliveredSeq) {
            throw InvalidPayload::field('read_seq', 'no greater than delivered_seq');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            Field::int($data, 'delivered_seq'),
            Field::int($data, 'read_seq'),
            Field::int($data, 'unread'),
            Field::int($data, 'total_unread'),
        );
    }

    public function toArray(): array
    {
        return [
            'delivered_seq' => $this->deliveredSeq,
            'read_seq' => $this->readSeq,
            'unread' => $this->unread,
            'total_unread' => $this->totalUnread,
        ];
    }
}
