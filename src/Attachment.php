<?php

namespace FirstlightUI\ChatProtocol;

use FirstlightUI\ChatProtocol\Enums\AttachmentKind;
use FirstlightUI\ChatProtocol\Support\Field;

final readonly class Attachment
{
    public function __construct(
        public string $id,
        public AttachmentKind $kind,
        public ?string $name,
        public string $mime,
        public int $size,
        public ?int $width = null,
        public ?int $height = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $kind = Field::enum($data, 'kind', AttachmentKind::class);
        $width = Field::nullableInt($data, 'width');
        $height = Field::nullableInt($data, 'height');
        if ($kind === AttachmentKind::File && ($width !== null || $height !== null)) {
            throw InvalidPayload::field('width', 'null for a file');
        }

        return new self(
            Field::ulid($data, 'id'),
            $kind,
            Field::nullableString($data, 'name'),
            Field::string($data, 'mime'),
            Field::int($data, 'size'),
            $width,
            $height,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'kind' => $this->kind->value,
            'name' => $this->name,
            'mime' => $this->mime,
            'size' => $this->size,
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
