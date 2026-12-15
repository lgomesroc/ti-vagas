<?php

namespace App\Services\Applications;

use App\Integrations\Contracts\TaskBoardProvider;
use InvalidArgumentException;

class ProviderRegistry
{
    public function get(string $key): TaskBoardProvider
    {
        $class = config("integrations.providers.$key");

        if ($class === null) {
            throw new InvalidArgumentException("Integração desconhecida: $key");
        }

        return app($class);
    }
}
