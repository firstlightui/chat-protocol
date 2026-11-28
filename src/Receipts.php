<?php

namespace FirstlightUI\ChatProtocol;

use FirstlightUI\ChatProtocol\Enums\DeliveryStatus;

/**
 * The protocol's Delivery status rule: an outgoing message's status and
 * read-by names, worked out from the other members' cursors.
 */
final class Receipts
{
    /**
     * Status of a stored message. Local-only states, `sending` and `failed`,
     * belong to the outbox and are never derived from cursors.
     */
    public static function status(Message $message, Conversation $conversation): DeliveryStatus
    {
        $others = self::others($message, $conversation);
        if ($others === []) {
            return DeliveryStatus::Sent;
        }
        if (self::all($others, fn (Member $m) => $m->readSeq >= $message->seq)) {
            return DeliveryStatus::Read;
        }
        if (self::all($others, fn (Member $m) => $m->deliveredSeq >= $message->seq)) {
            return DeliveryStatus::Delivered;
        }

        return DeliveryStatus::Sent;
    }

    /**
     * Names of the other members who have read the message, in member
     * order. Empty for a direct conversation, where `status` says it all.
     *
     * @return list<string>
     */
    public static function readBy(Message $message, Conversation $conversation): array
    {
        if ($conversation->kind === Enums\ConversationKind::Direct) {
            return [];
        }

        return array_values(array_map(
            fn (Member $m) => $m->name,
            array_filter(self::others($message, $conversation), fn (Member $m) => $m->readSeq >= $message->seq),
        ));
    }

    /** @return list<Member> */
    private static function others(Message $message, Conversation $conversation): array
    {
        return array_values(array_filter($conversation->members, fn (Member $m) => $m->user !== $message->author));
    }

    private static function all(array $members, \Closure $test): bool
    {
        foreach ($members as $member) {
            if (! $test($member)) {
                return false;
            }
        }

        return true;
    }
}
