<?php

namespace FirstlightUI\ChatProtocol;

use FirstlightUI\ChatProtocol\Enums\MemberRole;
use FirstlightUI\ChatProtocol\Support\Field;

final readonly class Member
{
    public function __construct(
        public string $user,
        public string $name,
        public ?string $avatarUrl,
        public MemberRole $role,
        public int $deliveredSeq,
        public int $readSeq,
    ) {
        if ($readSeq > $deliveredSeq) {
            throw InvalidPayload::field('read_seq', 'no greater than delivered_seq');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            Field::string($data, 'user'),
            Field::string($data, 'name'),
            Field::nullableString($data, 'avatar_url'),
            Field::enum($data, 'role', MemberRole::class),
            Field::int($data, 'delivered_seq'),
            Field::int($data, 'read_seq'),
        );
    }

    public function toArray(): array
    {
        return [
            'user' => $this->user,
            'name' => $this->name,
            'avatar_url' => $this->avatarUrl,
            'role' => $this->role->value,
            'delivered_seq' => $this->deliveredSeq,
            'read_seq' => $this->readSeq,
        ];
    }
}
