<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioService
{
    protected Client $client;
    protected string $from;

    public function __construct()
    {
        $this->client = new Client(
            config('twilio.sid'),
            config('twilio.auth_token')
        );
        $this->from = config('twilio.from');
    }

    /**
     * Send an SMS message.
     *
     * @return array{success: bool, sid: string|null, error: string|null}
     */
    public function sendSms(string $to, string $body): array
    {
        try {
            $message = $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $body,
            ]);

            return [
                'success' => true,
                'sid' => $message->sid,
                'error' => null,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'sid' => null,
                'error' => $e->getMessage(),
            ];
        }
    }
}
