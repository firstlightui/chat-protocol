<?php

namespace FirstlightUI\ChatProtocol\Push;

use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Protocol;
use FirstlightUI\ChatProtocol\Support\Field;

/**
 * The `firstlight_chat` object in a push. APNs carries it as an object;
 * FCM data values are strings, so FCM carries it JSON-encoded.
 */
final readonly class ChatPush
{
    public function __construct(public string $conversation, public int $seq, public string $id) {}

    public static function fromArray(array $data): self
    {
        if (($data['v'] ?? null) !== Protocol::VERSION) {
            throw InvalidPayload::field('v', (string) Protocol::VERSION);
        }

        return new self(Field::ulid($data, 'conversation'), Field::int($data, 'seq', 1), Field::uuid($data, 'id'));
    }

    /**
     * Reads the chat object from a notification's custom data, whichever
     * transport delivered it. Returns null for a push that isn't chat.
     */
    public static function fromNotificationData(array $data): ?self
    {
        $value = $data[Protocol::PUSH_KEY] ?? $data['data'][Protocol::PUSH_KEY] ?? null;
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        return is_array($value) ? self::fromArray($value) : null;
    }

    public function toArray(): array
    {
        return ['v' => Protocol::VERSION, 'conversation' => $this->conversation, 'seq' => $this->seq, 'id' => $this->id];
    }

    /** The APNs payload's keys this protocol fixes; the app adds `alert`, `sound` and the rest. */
    public function apns(int $totalUnread): array
    {
        return [
            'aps' => [
                'badge' => $totalUnread,
                'thread-id' => $this->conversation,
                'category' => Protocol::NOTIFICATION_CATEGORY,
                'mutable-content' => 1,
            ],
            Protocol::PUSH_KEY => $this->toArray(),
        ];
    }

    /** The FCM message's keys this protocol fixes; the app adds `notification`, `token` and the rest. */
    public function fcm(): array
    {
        return [
            'android' => ['notification' => ['tag' => $this->conversation]],
            'data' => [Protocol::PUSH_KEY => json_encode($this->toArray(), JSON_UNESCAPED_SLASHES)],
        ];
    }
}
