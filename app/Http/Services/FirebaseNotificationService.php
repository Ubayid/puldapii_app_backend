<?php

namespace App\Http\Services;

use Google\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseNotificationService
{
    private function getAccessToken(): string
    {
        $credentialsPath = storage_path('app/' . config('services.firebase.credentials'));

        $client = new Client();
        $client->setAuthConfig($credentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $token = $client->fetchAccessTokenWithAssertion();

        if (isset($token['error'])) {
            throw new \Exception('Gagal mengambil Firebase access token: ' . json_encode($token));
        }

        return $token['access_token'];
    }

    public function sendToTopic(
        string $topic,
        string $title,
        string $body,
        array $data = []
    ): bool {
        $projectId = config('services.firebase.project_id');

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $payload = [
            'message' => [
                'topic' => $topic,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => array_map('strval', $data),
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'sound' => 'default',
                    ],
                ],
            ],
        ];

        $response = Http::withToken($this->getAccessToken())
            ->acceptJson()
            ->post($url, $payload);

        if (!$response->successful()) {
            Log::error('FCM gagal dikirim ke topic', [
                'topic' => $topic,
                'response' => $response->json(),
                'status' => $response->status(),
            ]);

            return false;
        }

        return true;
    }

    public function sendToToken(
        string $token,
        string $title,
        string $body,
        array $data = []
    ): bool {
        $projectId = config('services.firebase.project_id');

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $payload = [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => array_map('strval', $data),
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'sound' => 'default',
                    ],
                ],
            ],
        ];

        $response = Http::withToken($this->getAccessToken())
            ->acceptJson()
            ->post($url, $payload);

        if (!$response->successful()) {
            Log::error('FCM gagal dikirim ke token', [
                'token' => $token,
                'response' => $response->json(),
                'status' => $response->status(),
            ]);

            return false;
        }

        return true;
    }
}