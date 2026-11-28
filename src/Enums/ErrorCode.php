<?php

namespace FirstlightUI\ChatProtocol\Enums;

enum ErrorCode: string
{
    case UnsupportedVersion = 'unsupported_version';
    case Unauthenticated = 'unauthenticated';
    case Forbidden = 'forbidden';
    case ConversationNotFound = 'conversation_not_found';
    case AttachmentNotFound = 'attachment_not_found';
    case MessageConflict = 'message_conflict';
    case AttachmentTooLarge = 'attachment_too_large';
    case ValidationFailed = 'validation_failed';
    case RateLimited = 'rate_limited';

    public function status(): int
    {
        return match ($this) {
            self::UnsupportedVersion => 400,
            self::Unauthenticated => 401,
            self::Forbidden => 403,
            self::ConversationNotFound, self::AttachmentNotFound => 404,
            self::MessageConflict => 409,
            self::AttachmentTooLarge => 413,
            self::ValidationFailed => 422,
            self::RateLimited => 429,
        };
    }

    /** Whether a client should mark the message it was sending as failed rather than retry. */
    public function failsMessage(): bool
    {
        return match ($this) {
            self::Forbidden, self::ConversationNotFound, self::AttachmentNotFound,
            self::MessageConflict, self::AttachmentTooLarge, self::ValidationFailed => true,
            default => false,
        };
    }
}
