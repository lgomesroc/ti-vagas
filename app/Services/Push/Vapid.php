<?php

namespace App\Services\Push;

use RuntimeException;

/**
 * Identificação do servidor perante o serviço de push (RFC 8292).
 */
class Vapid
{
    public function isConfigured(): bool
    {
        $public = Base64Url::decode((string) config('webpush.public_key'));
        $private = Base64Url::decode((string) config('webpush.private_key'));
        $subject = (string) config('webpush.subject');

        return $public !== null && strlen($public) === 65
            && $private !== null && strlen($private) === 32
            && (str_starts_with($subject, 'mailto:') || str_starts_with($subject, 'https://'));
    }

    public function authorizationHeader(string $endpoint): string
    {
        $parts = parse_url($endpoint);
        $public = Base64Url::decode((string) config('webpush.public_key'));
        $private = Base64Url::decode((string) config('webpush.private_key'));

        $unsigned = Base64Url::encode(json_encode(['typ' => 'JWT', 'alg' => 'ES256']))
            .'.'.Base64Url::encode(json_encode([
                'aud' => $parts['scheme'].'://'.$parts['host'],
                'exp' => time() + 12 * 3600,
                'sub' => (string) config('webpush.subject'),
            ], JSON_UNESCAPED_SLASHES));

        if (!openssl_sign($unsigned, $der, EcKeys::privateKey($private, $public), OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Falha ao assinar o token VAPID.');
        }

        return 'vapid t='.$unsigned.'.'.Base64Url::encode($this->rawSignature($der))
            .', k='.Base64Url::encode($public);
    }

    /**
     * Converte a assinatura DER do OpenSSL para os 64 bytes (r||s) do JWS.
     */
    private function rawSignature(string $der): string
    {
        $offset = 2;
        $raw = '';

        for ($i = 0; $i < 2; $i++) {
            $length = ord($der[$offset + 1]);
            $integer = ltrim(substr($der, $offset + 2, $length), "\0");
            $raw .= str_pad($integer, 32, "\0", STR_PAD_LEFT);
            $offset += 2 + $length;
        }

        return $raw;
    }
}
