<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Protocol;
use FirstlightUI\ChatProtocol\Support\Field;
use FirstlightUI\ChatProtocol\Support\Ids;

/** `POST /conversations/{conversation}/messages` request */
final readonly class SendMessage
{
    /** @param  list<string>  $attachments */
    public function __construct(
        public string $id,
        public ?string $body,
        public array $attachments,
        public \DateTimeImmutable $sentAt,
    ) {
        if (($body === null || $body === '') && $attachments === []) {
            throw InvalidPayload::field('body', 'non-empty when there are no attachments');
        }
        if (count($attachments) > Protocol::ATTACHMENTS_PER_MESSAGE_MAX) {
            throw InvalidPayload::field('attachments', 'at most '.Protocol::ATTACHMENTS_PER_MESSAGE_MAX.' items');
        }
    }

    public static function fromArray(array $data): self
    {
        $attachments = Field::list($data, 'attachments');
        foreach ($attachments as $id) {
            (is_string($id) && Ids::isUlid($id)) || throw InvalidPayload::field('attachments', 'a list of attachment ULIDs');
        }

        return new self(
            Field::uuid($data, 'id'),
            Field::nullableString($data, 'body'),
            $attachments,
            Field::time($data, 'sent_at'),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'attachments' => $this->attachments,
            'sent_at' => Field::formatTime($this->sentAt),
        ];
    }
}
