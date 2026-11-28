<?php

namespace FirstlightUI\ChatProtocol;

use FirstlightUI\ChatProtocol\Enums\ConversationKind;
use FirstlightUI\ChatProtocol\Support\Field;

final readonly class Conversation
{
    /** @param  list<Member>  $members */
    public function __construct(
        public string $id,
        public ConversationKind $kind,
        public ?string $title,
        public ?string $avatarUrl,
        public array $members,
        public int $lastSeq,
        public ?Message $lastMessage,
        public int $unread,
        public ?\DateTimeImmutable $mutedUntil,
        public \DateTimeImmutable $updatedAt,
    ) {}

    public static function fromArray(array $data): self
    {
        $id = Field::ulid($data, 'id');
        $kind = Field::enum($data, 'kind', ConversationKind::class);
        $members = array_map(
            fn ($m) => Member::fromArray(is_array($m) ? $m : throw InvalidPayload::field('members', 'a list of objects')),
            Field::list($data, 'members'),
        );
        if ($kind === ConversationKind::Direct && count($members) !== 2) {
            throw InvalidPayload::field('members', 'exactly two members in a direct conversation');
        }
        $lastSeq = Field::int($data, 'last_seq');
        foreach ($members as $member) {
            if ($member->deliveredSeq > $lastSeq) {
                throw InvalidPayload::field('delivered_seq', 'no greater than the conversation\'s last_seq');
            }
        }
        $last = Field::nullableObject($data, 'last_message');
        $lastMessage = $last === null ? null : Message::fromArray($last);
        if ($lastMessage !== null && ($lastMessage->seq !== $lastSeq || $lastMessage->conversation !== $id)) {
            throw InvalidPayload::field('last_message', 'the message with seq = last_seq in this conversation');
        }
        if ($lastMessage === null && $lastSeq !== 0) {
            throw InvalidPayload::field('last_message', 'present when last_seq is above 0');
        }

        return new self(
            $id,
            $kind,
            Field::nullableString($data, 'title'),
            Field::nullableString($data, 'avatar_url'),
            $members,
            $lastSeq,
            $lastMessage,
            Field::int($data, 'unread'),
            Field::nullableTime($data, 'muted_until'),
            Field::time($data, 'updated_at'),
        );
    }

    public function member(string $user): ?Member
    {
        foreach ($this->members as $member) {
            if ($member->user === $user) {
                return $member;
            }
        }

        return null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'kind' => $this->kind->value,
            'title' => $this->title,
            'avatar_url' => $this->avatarUrl,
            'members' => array_map(fn (Member $m) => $m->toArray(), $this->members),
            'last_seq' => $this->lastSeq,
            'last_message' => $this->lastMessage?->toArray(),
            'unread' => $this->unread,
            'muted_until' => Field::formatTime($this->mutedUntil),
            'updated_at' => Field::formatTime($this->updatedAt),
        ];
    }
}
