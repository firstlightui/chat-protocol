<?php

namespace FirstlightUI\ChatProtocol\Enums;

/** The values `<firstlight:chat>` takes as an outgoing message's `status`. */
enum DeliveryStatus: string
{
    case Sending = 'sending';
    case Sent = 'sent';
    case Delivered = 'delivered';
    case Read = 'read';
    case Failed = 'failed';
}
