<?php

namespace App\Console\Commands;

use App\Services\Push\Base64Url;
use App\Services\Push\EcKeys;
use Illuminate\Console\Command;

class GenerateVapidKeys extends Command
{
    protected $signature = 'push:vapid-keys';

    protected $description = 'Gera um par de chaves VAPID (exibido apenas na tela, nada é gravado).';

    public function handle(): int
    {
        $keys = EcKeys::generate();

        $this->line('VAPID_PUBLIC_KEY='.Base64Url::encode($keys['public']));
        $this->line('VAPID_PRIVATE_KEY='.Base64Url::encode($keys['private']));

        return self::SUCCESS;
    }
}
