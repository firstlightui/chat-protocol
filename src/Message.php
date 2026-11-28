<?php

namespace FirstlightUI\ChatProtocol;

use FirstlightUI\ChatProtocol\Support\Field;

final readonly class Message
{
    /** @param  list<Attachment>  $attachments */
    public function __construct(
        public string $id,
        public string $conversation,
        public int $seq,
        public string $author,
        public ?string $body,
        public array $attachments,
        public \DateTimeImmutable $sentAt,
        public \DateTimeImmutable $storedAt,
    ) {}

    public static function fromArray(array $data): self
    {
        $body = Field::nullableString($data, 'body');
        $attachments = array_map(
            fn ($a) => Attachment::fromArray(is_array($a) ? $a : throw InvalidPayload::field('attachments', 'a list of objects')),
            Field::list($data, 'attachments'),
        );
        if (($body === null || $body === '') && $attachments === []) {
            throw InvalidPayload::field('body', 'non-empty when there are no attachments');
        }
        if (count($attachments) > Protocol::ATTACHMENTS_PER_MESSAGE_MAX) {
            throw InvalidPayload::field('attachments', 'at most '.Protocol::ATTACHMENTS_PER_MESSAGE_MAX.' items');
        }

        return new self(
            Field::uuid($data, 'id'),
            Field::ulid($data, 'conversation'),
            Field::int($data, 'seq', 1),
            Field::string($data, 'author'),
            $body,
            $attachments,
            Field::time($data, 'sent_at'),
            Field::time($data, 'stored_at'),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'conversation' => $this->conversation,
            'seq' => $this->seq,
            'author' => $this->author,
            'body' => $this->body,
            'attachments' => array_map(fn (Attachment $a) => $a->toArray(), $this->attachments),
            'sent_at' => Field::formatTime($this->sentAt),
            'stored_at' => Field::formatTime($this->storedAt),
        ];
    }
}
