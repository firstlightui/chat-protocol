<?php

use FirstlightUI\ChatProtocol\Broadcasts\ConversationChanged;
use FirstlightUI\ChatProtocol\Broadcasts\CursorMoved;
use FirstlightUI\ChatProtocol\Broadcasts\MessageStored;
use FirstlightUI\ChatProtocol\Broadcasts\Typing;
use FirstlightUI\ChatProtocol\Http\Capabilities;
use FirstlightUI\ChatProtocol\Http\ConversationPage;
use FirstlightUI\ChatProtocol\Http\Cursors;
use FirstlightUI\ChatProtocol\Http\ErrorResponse;
use FirstlightUI\ChatProtocol\Http\MessagePage;
use FirstlightUI\ChatProtocol\Http\MoveCursors;
use FirstlightUI\ChatProtocol\Http\RegisterDevice;
use FirstlightUI\ChatProtocol\Http\SendMessage;
use FirstlightUI\ChatProtocol\Message;
use FirstlightUI\ChatProtocol\Protocol;
use FirstlightUI\ChatProtocol\Push\ChatPush;

it('reads and writes every HTTP fixture unchanged', function (string $file, string $class) {
    expect($class::fromArray(v1Fixture($file))->toArray())->toBe(v1Fixture($file));
})->with([
    ['capabilities.json', Capabilities::class],
    ['conversations.json', ConversationPage::class],
    ['messages.json', MessagePage::class],
    ['send-request.json', SendMessage::class],
    ['send-response.json', Message::class],
    ['cursors-request.json', MoveCursors::class],
    ['cursors-response.json', Cursors::class],
    ['device-request.json', RegisterDevice::class],
    ['error-validation.json', ErrorResponse::class],
]);

it('reads and writes every broadcast fixture on its documented channel', function (string $event, string $class) {
    $broadcast = v1Fixture('broadcasts.json')[$event];

    expect($broadcast['event'])->toBe($class::EVENT)
        ->and($class::fromArray($broadcast['data'])->toArray())->toBe($broadcast['data']);
})->with([
    ['chat.message', MessageStored::class],
    ['chat.cursor', CursorMoved::class],
    ['chat.conversation', ConversationChanged::class],
    ['client-typing', Typing::class],
]);

it('uses the user channel for hints and the conversation channel for typing', function () {
    $broadcasts = v1Fixture('broadcasts.json');

    expect($broadcasts['chat.message']['channel'])->toBe(Protocol::userChannel('17'))
        ->and($broadcasts['client-typing']['channel'])->toBe(Protocol::conversationChannel('01JDZ7Y5W2K8D4F6H1M3N9P0QR'));
});

it('reads the same chat object from an APNs and an FCM push', function () {
    $apns = ChatPush::fromNotificationData(v1Fixture('push-apns.json'));
    $fcm = ChatPush::fromNotificationData(v1Fixture('push-fcm.json')['message']);

    expect($apns)->toEqual($fcm)
        ->and($apns->seq)->toBe(42)
        ->and(ChatPush::fromNotificationData(['aps' => ['alert' => 'Hi']]))->toBeNull();
});

it('builds the protocol keys of each push fixture', function () {
    $push = ChatPush::fromNotificationData(v1Fixture('push-apns.json'));
    $apns = v1Fixture('push-apns.json');
    $fcm = v1Fixture('push-fcm.json')['message'];

    expect(array_intersect_key($apns['aps'], $push->apns(3)['aps']))->toBe($push->apns(3)['aps'])
        ->and($push->apns(3)[Protocol::PUSH_KEY])->toBe($apns[Protocol::PUSH_KEY])
        ->and($push->fcm()['data'])->toBe($fcm['data'])
        ->and($push->fcm()['android']['notification']['tag'])->toBe($fcm['android']['notification']['tag']);
});

it('has a fixture for every one the spec links to, and no others', function () {
    preg_match_all('#\(\.\./fixtures/v1/([a-z-]+\.json)\)#', file_get_contents(__DIR__.'/../spec/v1.md'), $m);
    $linked = array_values(array_unique($m[1]));
    sort($linked);
    $files = array_map('basename', glob(__DIR__.'/../fixtures/v1/*.json'));
    sort($files);

    expect($linked)->toBe($files);
});
