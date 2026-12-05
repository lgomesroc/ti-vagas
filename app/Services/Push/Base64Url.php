<?php

namespace App\Services\Push;

final class Base64Url
{
    public static function encode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }

    public static function decode(string $text): ?string
    {
        if (preg_match('/^[A-Za-z0-9_\-+\/]*={0,2}$/', $text) !== 1) {
            return null;
        }

        $decoded = base64_decode(strtr(rtrim($text, '='), '-_', '+/'), true);

        return $decoded === false ? null : $decoded;
    }
}
