<?php

namespace App\Console\Commands;

use App\Services\Push\NewVacancyNotifier;
use App\Services\Push\Vapid;
use Illuminate\Console\Command;

class SendPushNotifications extends Command
{
    protected $signature = 'push:send';

    protected $description = 'Envia notificações Web Push agrupadas sobre vagas novas.';

    public function handle(Vapid $vapid, NewVacancyNotifier $notifier): int
    {
        if (!$vapid->isConfigured()) {
            $this->warn('Web Push desativado: configure VAPID_PUBLIC_KEY, VAPID_PRIVATE_KEY e VAPID_SUBJECT.');

            return self::SUCCESS;
        }

        $totals = $notifier->run();

        $this->info(sprintf(
            'Enviadas: %d (%d vagas) | expiradas removidas: %d | falhas: %d',
            $totals['sent'],
            $totals['vacancies'],
            $totals['expired'],
            $totals['failed']
        ));

        return $totals['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
