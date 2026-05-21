<?php

use App\Models\User;
use App\Services\BrevoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('BrevoService sends SMS successfully', function () {
    config(['services.brevo.key' => 'test-key']);
    config(['services.brevo.sender' => 'TestSender']);

    Http::fake([
        'api.brevo.com/v3/transactionalSMS/sms' => Http::response([
            'messageId' => 1511882900176220,
            'reference' => 'ref123',
            'smsCount' => 1,
            'usedCredits' => 0.7,
            'remainingCredits' => 82.85,
        ], 201),
    ]);

    $service = new BrevoService;
    $result = $service->sendSms('+1234567890', 'Hello world');

    expect($result)->toBe([
        'success' => true,
        'message_id' => '1511882900176220',
        'error' => null,
    ]);

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.brevo.com/v3/transactionalSMS/sms' &&
               $request->method() === 'POST' &&
               $request->header('api-key')[0] === 'test-key' &&
               $request->header('content-type')[0] === 'application/json' &&
               $request['recipient'] === '+1234567890' &&
               $request['content'] === 'Hello world' &&
               $request['sender'] === 'TestSender';
    });
});

test('BrevoService handles API failure', function () {
    config(['services.brevo.key' => 'test-key']);

    Http::fake([
        'api.brevo.com/v3/transactionalSMS/sms' => Http::response([
            'code' => 'invalid_parameter',
            'message' => 'Recipient number is invalid',
        ], 400),
    ]);

    $service = new BrevoService;
    $result = $service->sendSms('+123', 'Hello world');

    expect($result)->toBe([
        'success' => false,
        'message_id' => null,
        'error' => 'Recipient number is invalid',
    ]);
});

test('SmsController send route dispatches SMS and stores message', function () {
    $user = User::factory()->create();

    config(['services.brevo.key' => 'test-key']);
    config(['services.brevo.sender' => 'TestSender']);

    Http::fake([
        'api.brevo.com/v3/transactionalSMS/sms' => Http::response([
            'messageId' => 999999,
        ], 201),
    ]);

    $response = $this->actingAs($user)
        ->post(route('sms.send'), [
            'recipient_number' => '+12345678901',
            'message_body' => 'Test message body',
            'sender_name' => 'CustomSend',
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'SMS sent successfully!');

    $this->assertDatabaseHas('messages', [
        'user_id' => $user->id,
        'recipient_number' => '+12345678901',
        'sender_name' => 'CustomSend',
        'message_body' => 'Test message body',
        'status' => 'sent',
        'brevo_message_id' => '999999',
    ]);
});

test('SmsController send route handles service failure gracefully', function () {
    $user = User::factory()->create();

    config(['services.brevo.key' => 'test-key']);

    Http::fake([
        'api.brevo.com/v3/transactionalSMS/sms' => Http::response([
            'message' => 'Out of credits',
        ], 400),
    ]);

    $response = $this->actingAs($user)
        ->from(route('dashboard'))
        ->post(route('sms.send'), [
            'recipient_number' => '+12345678901',
            'message_body' => 'Test message body',
        ]);

    $response->assertRedirect(route('dashboard'));
    $response->assertSessionHas('error', 'Failed to send SMS: Out of credits');

    $this->assertDatabaseHas('messages', [
        'user_id' => $user->id,
        'recipient_number' => '+12345678901',
        'sender_name' => 'SMS', // default fallback
        'message_body' => 'Test message body',
        'status' => 'failed',
        'brevo_message_id' => null,
    ]);
});
