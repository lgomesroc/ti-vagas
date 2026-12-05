<?php

namespace App\Services\Push;

use RuntimeException;

/**
 * Criptografia do conteúdo da notificação: RFC 8291 sobre aes128gcm (RFC 8188).
 */
class PayloadEncryptor
{
    private const RECORD_SIZE = 4096;

    public function encrypt(string $payload, string $userPublicKey, string $authSecret): string
    {
        // 4096 - 16 (tag) - 1 (delimitador) - 86 (cabeçalho)
        if (strlen($payload) > 3993) {
            throw new RuntimeException('Notificação grande demais.');
        }

        $local = EcKeys::generate();
        $shared = openssl_pkey_derive(
            EcKeys::publicKey($userPublicKey),
            EcKeys::privateKey($local['private'], $local['public']),
            32
        );

        if ($shared === false) {
            throw new RuntimeException('Falha no acordo de chaves.');
        }

        $shared = str_pad($shared, 32, "\0", STR_PAD_LEFT);
        $ikm = hash_hkdf('sha256', $shared, 32, "WebPush: info\0".$userPublicKey.$local['public'], $authSecret);
        $salt = random_bytes(16);
        $key = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $salt);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $salt);

        $tag = '';
        $cipher = openssl_encrypt($payload."\x02", 'aes-128-gcm', $key, OPENSSL_RAW_DATA, $nonce, $tag);

        if ($cipher === false) {
            throw new RuntimeException('Falha ao criptografar a notificação.');
        }

        return $salt.pack('N', self::RECORD_SIZE).chr(65).$local['public'].$cipher.$tag;
    }
}
