<?php

namespace FirstlightUI\ChatProtocol\Enums;

enum ConversationChange: string
{
    case Created = 'created';
    case Updated = 'updated';
    case Removed = 'removed';
}
