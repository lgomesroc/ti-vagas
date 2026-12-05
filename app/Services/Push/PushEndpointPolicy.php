<?php

namespace App\Services\Push;

use Illuminate\Support\Str;

class PushEndpointPolicy
{
    public function allows(string $endpoint): bool
    {
        $parts = parse_url($endpoint);

        if (
            $parts === false
            || ($parts['scheme'] ?? '') !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['port'])
            || preg_match('/[\s\\\\]/', $endpoint) === 1
        ) {
            return false;
        }

        $host = strtolower($parts['host'] ?? '');

        return preg_match('/^[a-z0-9.-]+$/', $host) === 1
            && Str::is((array) config('webpush.allowed_hosts'), $host);
    }
}
