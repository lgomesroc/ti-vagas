<?php

namespace Tests\Unit;

use App\Services\Push\Base64Url;
use App\Services\Push\EcKeys;
use App\Services\Push\PayloadEncryptor;
use App\Services\Push\Vapid;
use Tests\TestCase;

class WebPushCryptoTest extends TestCase
{
    public function test_the_device_can_decrypt_the_payload(): void
    {
        $device = EcKeys::generate();
        $auth = random_bytes(16);

        $body = (new PayloadEncryptor)->encrypt('{"title":"Olá"}', $device['public'], $auth);

        $salt = substr($body, 0, 16);
        $serverKey = substr($body, 21, 65);
        $shared = openssl_pkey_derive(EcKeys::publicKey($serverKey), EcKeys::privateKey($device['private'], $device['public']), 32);
        $ikm = hash_hkdf('sha256', str_pad($shared, 32, "\0", STR_PAD_LEFT), 32, "WebPush: info\0".$device['public'].$serverKey, $auth);
        $plain = openssl_decrypt(
            substr($body, 86, -16),
            'aes-128-gcm',
            hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $salt),
            OPENSSL_RAW_DATA,
            hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $salt),
            substr($body, -16)
        );

        $this->assertSame('{"title":"Olá"}'."\x02", $plain);
        $this->assertSame(4096, unpack('N', substr($body, 16, 4))[1]);
    }

    public function test_vapid_token_is_signed_for_the_push_service(): void
    {
        $keys = EcKeys::generate();
        config([
            'webpush.public_key' => Base64Url::encode($keys['public']),
            'webpush.private_key' => Base64Url::encode($keys['private']),
            'webpush.subject' => 'mailto:teste@example.com',
        ]);

        $header = (new Vapid)->authorizationHeader('https://fcm.googleapis.com/fcm/send/abc');

        $this->assertSame(1, preg_match('/^vapid t=([^.]+)\.([^.]+)\.([^,]+), k=(.+)$/', $header, $m));
        $claims = json_decode(Base64Url::decode($m[2]), true);
        $this->assertSame('https://fcm.googleapis.com', $claims['aud']);

        $signature = Base64Url::decode($m[3]);
        $this->assertSame(64, strlen($signature));
        $integers = '';
        foreach (str_split($signature, 32) as $part) {
            $part = ltrim($part, "\0");
            $part = (ord($part[0]) > 127 ? "\0" : '').$part;
            $integers .= "\x02".chr(strlen($part)).$part;
        }
        $this->assertSame(1, openssl_verify($m[1].'.'.$m[2], "\x30".chr(strlen($integers)).$integers, EcKeys::publicKey($keys['public']), OPENSSL_ALGO_SHA256));
    }
}
