<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Services\Geo\VisitorLocationResolver;
use App\Services\Push\Base64Url;
use App\Services\Push\EcKeys;
use App\Services\Push\PushEndpointPolicy;
use App\Services\Push\Vapid;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Throwable;

class PushSubscriptionController extends Controller
{
    public function __construct(
        private readonly Vapid $vapid,
        private readonly PushEndpointPolicy $policy,
        private readonly VisitorLocationResolver $visitorLocationResolver
    ) {
    }

    /**
     * Cria ou atualiza a inscrição do aparelho. A região vem somente da
     * localização verificada na sessão, nunca do corpo da requisição.
     */
    public function store(Request $request): JsonResponse
    {
        abort_unless($this->vapid->isConfigured(), 503);

        $data = $request->validate([
            'endpoint' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, Closure $fail): void {
                if (!$this->policy->allows((string) $value)) {
                    $fail('Serviço de notificações não reconhecido.');
                }
            }],
            'keys.p256dh' => ['required', 'string', 'max:200'],
            'keys.auth' => ['required', 'string', 'max:100'],
            'expiration_time' => ['nullable', 'integer', 'min:0'],
            'location_denied' => ['sometimes', 'boolean'],
        ]);

        $this->assertValidKeys($data['keys']['p256dh'], $data['keys']['auth']);

        $subscription = PushSubscription::query()->firstOrNew([
            'endpoint_hash' => PushSubscription::hashEndpoint($data['endpoint']),
        ]);

        $subscription->fill([
            'endpoint' => $data['endpoint'],
            'public_key' => $data['keys']['p256dh'],
            'auth_token' => $data['keys']['auth'],
            'expires_at' => isset($data['expiration_time'])
                ? Carbon::createFromTimestampMs($data['expiration_time'])
                : null,
        ]);

        $scope = $this->visitorLocationResolver->scopeFromSession($request->session());

        if ($data['location_denied'] ?? false) {
            $subscription->fill(['ibge_municipality_code' => null, 'location_confirmed_at' => null]);
        } elseif ($scope !== null) {
            $subscription->fill([
                'ibge_municipality_code' => $request->session()->get('visitor_municipality_ibge'),
                'location_confirmed_at' => now(),
            ]);
        }

        $created = !$subscription->exists;
        $subscription->save();

        return response()->json(
            ['subscribed' => true, 'regional' => $subscription->ibge_municipality_code !== null],
            $created ? 201 : 200
        );
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate(['endpoint' => ['required', 'string', 'max:2048']]);

        PushSubscription::query()
            ->where('endpoint_hash', PushSubscription::hashEndpoint($data['endpoint']))
            ->delete();

        // Resposta igual exista ou não a inscrição.
        return response()->json(['subscribed' => false]);
    }

    private function assertValidKeys(string $publicKey, string $auth): void
    {
        $point = Base64Url::decode($publicKey);
        $secret = Base64Url::decode($auth);

        try {
            if ($point === null || $secret === null || strlen($secret) !== 16) {
                throw new \RuntimeException('formato');
            }

            EcKeys::publicKey($point);
        } catch (Throwable) {
            throw ValidationException::withMessages(['keys' => 'Chaves de inscrição inválidas.']);
        }
    }
}
