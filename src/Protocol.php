<?php

namespace FirstlightUI\ChatProtocol;

final class Protocol
{
    public const VERSION = 1;

    public const VERSION_HEADER = 'Firstlight-Chat-Version';

    public const PUSH_KEY = 'firstlight_chat';

    public const NOTIFICATION_CATEGORY = 'firstlight.chat.message';

    public const REPLY_ACTION = 'firstlight.chat.reply';

    public const READ_ACTION = 'firstlight.chat.read';

    public const TYPING_EVENT = 'client-typing';

    public const TYPING_INTERVAL_SECONDS = 3;

    public const TYPING_EXPIRY_SECONDS = 6;

    public const ATTACHMENTS_PER_MESSAGE_MAX = 10;

    public const MESSAGES_PAGE_MAX = 500;

    public static function userChannel(string $user): string
    {
        return "private-chat.user.{$user}";
    }

    public static function conversationChannel(string $conversation): string
    {
        return "private-chat.conversation.{$conversation}";
    }
}
