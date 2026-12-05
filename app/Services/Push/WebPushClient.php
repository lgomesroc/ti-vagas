<?php

namespace App\Services\Push;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebPushClient
{
    public function __construct(
        private readonly Vapid $vapid,
        private readonly PayloadEncryptor $encryptor,
        private readonly PushEndpointPolicy $policy
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function send(PushSubscription $subscription, array $payload): PushResult
    {
        try {
            $endpoint = $subscription->endpoint;

            if (!$this->policy->allows($endpoint)) {
                return PushResult::Rejected;
            }

            $body = $this->encryptor->encrypt(
                json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                (string) Base64Url::decode($subscription->public_key),
                (string) Base64Url::decode($subscription->auth_token)
            );
        } catch (Throwable $exception) {
            // Falha de descriptografia indica APP_KEY diferente entre ambientes:
            // não pode apagar inscrições.
            $this->log($subscription, null, $exception::class);

            return PushResult::Retry;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->vapid->authorizationHeader($endpoint),
                'Content-Encoding' => 'aes128gcm',
                'TTL' => '86400',
                'Urgency' => 'normal',
                'Topic' => 'novas-vagas',
            ])
                ->withBody($body, 'application/octet-stream')
                ->withOptions(['allow_redirects' => false])
                ->timeout(10)
                ->post($endpoint);
        } catch (Throwable $exception) {
            $this->log($subscription, null, $exception::class);

            return PushResult::Retry;
        }

        $status = $response->status();

        if ($response->successful()) {
            return PushResult::Sent;
        }

        $this->log($subscription, $status, 'http');

        return match (true) {
            $status === 404, $status === 410 => PushResult::Gone,
            $status === 400, $status === 413 => PushResult::Rejected,
            default => PushResult::Retry,
        };
    }

    private function log(PushSubscription $subscription, ?int $status, string $reason): void
    {
        // O endpoint é um segredo do aparelho: nunca vai para o log.
        Log::warning('push.delivery_failed', [
            'subscription_id' => $subscription->getKey(),
            'status' => $status,
            'reason' => $reason,
        ]);
    }
}
