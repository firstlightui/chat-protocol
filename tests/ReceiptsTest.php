<?php

use FirstlightUI\ChatProtocol\Conversation;
use FirstlightUI\ChatProtocol\Enums\DeliveryStatus;
use FirstlightUI\ChatProtocol\Http\ConversationPage;
use FirstlightUI\ChatProtocol\Message;
use FirstlightUI\ChatProtocol\Receipts;

function group(): Conversation
{
    // Jo (12) sent seq 42; Sam (17) has read it; Alex (23) has it but read only to 41.
    return ConversationPage::fromArray(v1Fixture('conversations.json'))->conversations[1];
}

function messageIn(Conversation $conversation, int $seq, string $author): Message
{
    return Message::fromArray([...$conversation->lastMessage->toArray(), 'seq' => $seq, 'author' => $author]);
}

it('is delivered, not read, until every other member has read it, and names who has', function () {
    $message = group()->lastMessage;

    expect(Receipts::status($message, group()))->toBe(DeliveryStatus::Delivered)
        ->and(Receipts::readBy($message, group()))->toBe(['Sam Lee']);
});

it('ignores the author\'s own cursor', function () {
    // Alex wrote 41. Jo and Sam have read 42, so 41 is read, though Alex's own read cursor is only 41.
    expect(Receipts::status(messageIn(group(), 41, '23'), group()))->toBe(DeliveryStatus::Read)
        ->and(Receipts::readBy(messageIn(group(), 41, '23'), group()))->toBe(['Jo Park', 'Sam Lee']);
});

it('is sent until every other member has it delivered', function () {
    $data = group()->toArray();
    $data['members'][2]['delivered_seq'] = 41;
    $conversation = Conversation::fromArray($data);

    expect(Receipts::status($conversation->lastMessage, $conversation))->toBe(DeliveryStatus::Sent)
        ->and(Receipts::readBy($conversation->lastMessage, $conversation))->toBe(['Sam Lee']);
});

it('leaves read-by empty in a direct conversation', function () {
    $direct = ConversationPage::fromArray(v1Fixture('conversations.json'))->conversations[0];

    // Sam wrote 7; Jo has it delivered (7) but read only to 5.
    expect(Receipts::status($direct->lastMessage, $direct))->toBe(DeliveryStatus::Delivered)
        ->and(Receipts::readBy($direct->lastMessage, $direct))->toBe([]);
});
