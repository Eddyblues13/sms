<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TermiiService
{
    protected string $apiKey;
    protected string $senderId;
    protected string $baseUrl;
    protected string $channel;

    public function __construct()
    {
        $this->apiKey = config('termii.api_key');
        $this->senderId = config('termii.sender_id');
        $this->baseUrl = config('termii.base_url');
        $this->channel = config('termii.channel');
    }

    /**
     * Send an SMS message via Termii.
     * Falls back to the Number API if no sender ID is available.
     *
     * @return array{success: bool, message_id: string|null, error: string|null}
     */
    public function sendSms(string $to, string $message, ?string $senderId = null): array
    {
        $from = $senderId ?? $this->senderId;

        // If no sender ID is configured, use the Number API instead
        if (empty($from)) {
            return $this->sendViaNumber($to, $message);
        }

        try {
            $response = Http::post("{$this->baseUrl}/api/sms/send", [
                'api_key' => $this->apiKey,
                'to' => $to,
                'from' => $from,
                'sms' => $message,
                'type' => 'plain',
                'channel' => $this->channel,
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['code']) && $data['code'] === 'ok') {
                return [
                    'success' => true,
                    'message_id' => $data['message_id_str'] ?? $data['message_id'] ?? null,
                    'error' => null,
                ];
            }

            $errorMessage = $data['message'] ?? 'Unknown Termii error';
            Log::error('Termii SMS failed', ['response' => $data]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $errorMessage,
            ];
        } catch (\Exception $e) {
            Log::error('Termii SMS exception', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send an SMS via Termii's Number API (auto-generated number, no Sender ID needed).
     *
     * @return array{success: bool, message_id: string|null, error: string|null}
     */
    public function sendViaNumber(string $to, string $message): array
    {
        try {
            $response = Http::post("{$this->baseUrl}/api/sms/number/send", [
                'api_key' => $this->apiKey,
                'to' => $to,
                'sms' => $message,
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['code']) && $data['code'] === 'ok') {
                return [
                    'success' => true,
                    'message_id' => $data['message_id'] ?? null,
                    'error' => null,
                ];
            }

            $errorMessage = $data['message'] ?? $data['error'] ?? 'Unknown Termii error (HTTP ' . $response->status() . ')';
            Log::error('Termii Number API failed', ['response' => $data, 'status' => $response->status()]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $errorMessage,
            ];
        } catch (\Exception $e) {
            Log::error('Termii Number API exception', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send a bulk SMS message via Termii.
     *
     * @param  array<string>  $recipients
     * @return array{success: bool, message_id: string|null, error: string|null}
     */
    public function sendBulkSms(array $recipients, string $message, ?string $senderId = null): array
    {
        try {
            $response = Http::post("{$this->baseUrl}/api/sms/send/bulk", [
                'api_key' => $this->apiKey,
                'to' => $recipients,
                'from' => $senderId ?? $this->senderId,
                'sms' => $message,
                'type' => 'plain',
                'channel' => $this->channel,
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['code']) && $data['code'] === 'ok') {
                return [
                    'success' => true,
                    'message_id' => $data['message_id_str'] ?? $data['message_id'] ?? null,
                    'error' => null,
                ];
            }

            $errorMessage = $data['message'] ?? 'Unknown Termii error';
            Log::error('Termii bulk SMS failed', ['response' => $data]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $errorMessage,
            ];
        } catch (\Exception $e) {
            Log::error('Termii bulk SMS exception', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Fetch all registered Sender IDs from Termii.
     *
     * @return array{success: bool, data: array|null, error: string|null}
     */
    public function fetchSenderIds(): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/api/sender-id", [
                'api_key' => $this->apiKey,
            ]);

            $data = $response->json();

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $data['content'] ?? [],
                    'error' => null,
                ];
            }

            return [
                'success' => false,
                'data' => null,
                'error' => $data['message'] ?? 'Failed to fetch sender IDs',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'data' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Request a new Sender ID for registration.
     *
     * @param string $senderId The Sender ID to request (3-11 alphanumeric characters)
     * @param string $useCase A sample of the type of message sent
     * @param string $company The name of the company
     * @return array{success: bool, message: string|null, error: string|null}
     */
    public function requestSenderId(string $senderId, string $useCase, string $company): array
    {
        try {
            $response = Http::post("{$this->baseUrl}/api/sender-id/request", [
                'api_key' => $this->apiKey,
                'sender_id' => $senderId,
                'use_case' => $useCase,
                'company' => $company,
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['code']) && $data['code'] === 'ok') {
                return [
                    'success' => true,
                    'message' => $data['message'] ?? 'Sender ID requested successfully.',
                    'error' => null,
                ];
            }

            return [
                'success' => false,
                'message' => null,
                'error' => $data['message'] ?? 'Failed to request Sender ID',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => null,
                'error' => $e->getMessage(),
            ];
        }
    }
}
