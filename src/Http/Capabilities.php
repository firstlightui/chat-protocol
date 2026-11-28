<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Protocol;
use FirstlightUI\ChatProtocol\Support\Field;

final readonly class Capabilities
{
    /** @param  list<int>  $versions */
    public function __construct(
        public array $versions,
        public int $bodyMaxLength,
        public int $attachmentsPerMessageMax,
        public int $attachmentBytesMax,
        public int $messagesPageMax,
    ) {
        if ($attachmentsPerMessageMax > Protocol::ATTACHMENTS_PER_MESSAGE_MAX) {
            throw InvalidPayload::field('attachments_per_message_max', 'at most '.Protocol::ATTACHMENTS_PER_MESSAGE_MAX);
        }
        if ($messagesPageMax > Protocol::MESSAGES_PAGE_MAX) {
            throw InvalidPayload::field('messages_page_max', 'at most '.Protocol::MESSAGES_PAGE_MAX);
        }
    }

    public static function fromArray(array $data): self
    {
        $versions = Field::list($data, 'versions');
        foreach ($versions as $v) {
            is_int($v) || throw InvalidPayload::field('versions', 'a list of integers');
        }

        return new self(
            $versions,
            Field::int($data, 'body_max_length', 1),
            Field::int($data, 'attachments_per_message_max', 1),
            Field::int($data, 'attachment_bytes_max', 1),
            Field::int($data, 'messages_page_max', 1),
        );
    }

    public function supports(int $version = Protocol::VERSION): bool
    {
        return in_array($version, $this->versions, true);
    }

    public function toArray(): array
    {
        return [
            'versions' => $this->versions,
            'body_max_length' => $this->bodyMaxLength,
            'attachments_per_message_max' => $this->attachmentsPerMessageMax,
            'attachment_bytes_max' => $this->attachmentBytesMax,
            'messages_page_max' => $this->messagesPageMax,
        ];
    }
}
