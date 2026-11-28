<?php

namespace FirstlightUI\ChatProtocol\Http;

use FirstlightUI\ChatProtocol\Enums\ErrorCode;
use FirstlightUI\ChatProtocol\Support\Field;

final readonly class ErrorResponse
{
    /** @param  array<string, list<string>>|null  $errors  Laravel's validation errors, for `validation_failed` */
    public function __construct(public ErrorCode $error, public string $message, public ?array $errors = null) {}

    public static function fromArray(array $data): self
    {
        return new self(
            Field::enum($data, 'error', ErrorCode::class),
            Field::string($data, 'message'),
            Field::nullableObject($data, 'errors'),
        );
    }

    public function status(): int
    {
        return $this->error->status();
    }

    public function toArray(): array
    {
        return array_filter(
            ['error' => $this->error->value, 'message' => $this->message, 'errors' => $this->errors],
            fn ($v) => $v !== null,
        );
    }
}
