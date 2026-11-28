<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Support\Field;

/** `POST /conversations/{conversation}/cursors` request. Either cursor may be absent. */
final readonly class MoveCursors
{
    public function __construct(public ?int $deliveredSeq, public ?int $readSeq)
    {
        if ($deliveredSeq === null && $readSeq === null) {
            throw InvalidPayload::field('delivered_seq', 'present, or read_seq present');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(Field::nullableInt($data, 'delivered_seq'), Field::nullableInt($data, 'read_seq'));
    }

    public function toArray(): array
    {
        return array_filter(
            ['delivered_seq' => $this->deliveredSeq, 'read_seq' => $this->readSeq],
            fn ($v) => $v !== null,
        );
    }
}
