<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoService
{
    /**
     * Send an SMS message via Brevo.
     *
     * @return array{success: bool, message_id: string|null, error: string|null}
     */
    public function sendSms(string $to, string $message, ?string $senderName = null): array
    {
        $apiKey = config('services.brevo.key', '');
        $defaultSender = config('services.brevo.sender', 'SMS');
        $sender = substr($senderName ?: $defaultSender, 0, 11);

        try {
            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->withOptions([
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                ],
            ])->post('https://api.brevo.com/v3/transactionalSMS/sms', [
                'sender' => $sender,
                'recipient' => $to,
                'content' => $message,
                'type' => 'transactional',
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'success' => true,
                    'message_id' => isset($data['messageId']) ? (string) $data['messageId'] : null,
                    'error' => null,
                ];
            }

            Log::error('Brevo SMS failed', ['response' => $response->body()]);
            $errorData = $response->json();
            $errorMessage = $errorData['message'] ?? 'Unknown error';

            return [
                'success' => false,
                'message_id' => null,
                'error' => $errorMessage,
            ];
        } catch (\Exception $e) {
            Log::error('Brevo SMS exception', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $e->getMessage(),
            ];
        }
    }
}
