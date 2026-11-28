<?php

use FirstlightUI\ChatProtocol\Conversation;
use FirstlightUI\ChatProtocol\Enums\ErrorCode;
use FirstlightUI\ChatProtocol\Http\MessagePage;
use FirstlightUI\ChatProtocol\Http\MoveCursors;
use FirstlightUI\ChatProtocol\Http\SendMessage;
use FirstlightUI\ChatProtocol\InvalidPayload;
use FirstlightUI\ChatProtocol\Message;
use FirstlightUI\ChatProtocol\Push\ChatPush;

it('rejects payloads the spec forbids, naming the field', function (Closure $parse, string $field) {
    expect($parse)->toThrow(InvalidPayload::class, "`{$field}`");
})->with([
    'a message with neither body nor attachments' => [fn () => Message::fromArray([...v1Fixture('send-response.json'), 'body' => '']), 'body'],
    'an upper-case message id' => [fn () => Message::fromArray([...v1Fixture('send-response.json'), 'id' => strtoupper(v1Fixture('send-response.json')['id'])]), 'id'],
    'seq 0' => [fn () => Message::fromArray([...v1Fixture('send-response.json'), 'seq' => 0]), 'seq'],
    'a time without milliseconds' => [fn () => Message::fromArray([...v1Fixture('send-response.json'), 'sent_at' => '2026-11-28T08:06:00Z']), 'sent_at'],
    'a file with a width' => [fn () => Message::fromArray(['attachments' => [[...v1Fixture('messages.json')['messages'][1]['attachments'][0], 'width' => 10]]] + v1Fixture('messages.json')['messages'][1]), 'width'],
    'eleven attachments' => [fn () => new SendMessage('0193a2b5-31c2-7f08-a6d1-7e8f9a0b1c2d', 'Hi', array_fill(0, 11, '01JDZ8M4Q3S7V2X9K0N5P6R1TB'), new DateTimeImmutable), 'attachments'],
    'read beyond delivered' => [fn () => Conversation::fromArray(withChange(v1Fixture('conversations.json')['conversations'][1], function (&$c) { $c['members'][0]['read_seq'] = 43; $c['members'][0]['delivered_seq'] = 42; })), 'read_seq'],
    'delivered beyond last_seq' => [fn () => Conversation::fromArray(withChange(v1Fixture('conversations.json')['conversations'][1], function (&$c) { $c['members'][0]['delivered_seq'] = 43; $c['members'][0]['read_seq'] = 43; })), 'delivered_seq'],
    'a last message that is not the last' => [fn () => Conversation::fromArray([...v1Fixture('conversations.json')['conversations'][1], 'last_seq' => 43]), 'last_message'],
    'a direct conversation with three members' => [fn () => Conversation::fromArray([...v1Fixture('conversations.json')['conversations'][1], 'kind' => 'direct', 'title' => null]), 'members'],
    'messages out of order' => [fn () => MessagePage::fromArray(['messages' => array_reverse(v1Fixture('messages.json')['messages']), 'has_more' => false]), 'messages'],
    'no cursor to move' => [fn () => MoveCursors::fromArray([]), 'delivered_seq'],
    'a push from another protocol version' => [fn () => ChatPush::fromArray([...v1Fixture('push-apns.json')['firstlight_chat'], 'v' => 2]), 'v'],
]);

function withChange(array $value, Closure $change): array
{
    $change($value);

    return $value;
}

it('maps each error code to the status and client action in the spec', function () {
    expect(ErrorCode::ValidationFailed->status())->toBe(422)
        ->and(ErrorCode::MessageConflict->status())->toBe(409)
        ->and(ErrorCode::ValidationFailed->failsMessage())->toBeTrue()
        ->and(ErrorCode::RateLimited->failsMessage())->toBeFalse()
        ->and(ErrorCode::Unauthenticated->failsMessage())->toBeFalse();

    // Every row of the spec's error table names codes the enum knows, with the same status.
    preg_match_all('/^\| (\d{3}) \| ((?:`[a-z_]+`(?:, )?)+) \|/m', file_get_contents(__DIR__.'/../spec/v1.md'), $rows, PREG_SET_ORDER);
    expect($rows)->not->toBeEmpty();
    foreach ($rows as [, $status, $codes]) {
        preg_match_all('/`([a-z_]+)`/', $codes, $names);
        foreach ($names[1] as $name) {
            expect(ErrorCode::from($name)->status())->toBe((int) $status);
        }
    }
});
