<?php

namespace App\Services\Push;

use OpenSSLAsymmetricKey;
use RuntimeException;

/**
 * Chaves da curva P-256 no formato "cru" usado pelo Web Push.
 */
final class EcKeys
{
    // Cabeçalho DER (SubjectPublicKeyInfo) de uma chave pública P-256.
    private const PUBLIC_DER_PREFIX = '3059301306072a8648ce3d020106082a8648ce3d030107034200';

    /**
     * @return array{public: string, private: string} binários de 65 e 32 bytes
     */
    public static function generate(): array
    {
        $key = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);

        if ($key === false) {
            throw new RuntimeException('OpenSSL não gerou a chave P-256.');
        }

        $ec = openssl_pkey_get_details($key)['ec'];

        return [
            'public' => "\x04".self::pad($ec['x']).self::pad($ec['y']),
            'private' => self::pad($ec['d']),
        ];
    }

    public static function publicKey(string $point): OpenSSLAsymmetricKey
    {
        if (strlen($point) !== 65 || $point[0] !== "\x04") {
            throw new RuntimeException('Chave pública P-256 inválida.');
        }

        $der = hex2bin(self::PUBLIC_DER_PREFIX).$point;
        // Pontos fora da curva são recusados pelo próprio OpenSSL.
        $key = openssl_pkey_get_public(self::pem('PUBLIC KEY', $der));

        if ($key === false) {
            throw new RuntimeException('Chave pública P-256 inválida.');
        }

        return $key;
    }

    public static function privateKey(string $scalar, string $point): OpenSSLAsymmetricKey
    {
        if (strlen($scalar) !== 32 || strlen($point) !== 65) {
            throw new RuntimeException('Chave privada P-256 inválida.');
        }

        // ECPrivateKey (RFC 5915).
        $der = hex2bin('30770201010420').$scalar
            .hex2bin('a00a06082a8648ce3d030107a144034200').$point;
        $key = openssl_pkey_get_private(self::pem('EC PRIVATE KEY', $der));

        if ($key === false) {
            throw new RuntimeException('Chave privada P-256 inválida.');
        }

        return $key;
    }

    private static function pad(string $value): string
    {
        return str_pad($value, 32, "\0", STR_PAD_LEFT);
    }

    private static function pem(string $label, string $der): string
    {
        return "-----BEGIN {$label}-----\n".chunk_split(base64_encode($der), 64, "\n")."-----END {$label}-----\n";
    }
}
