<?php

namespace App\Services\Push;

use App\Models\PushSubscription;
use App\Models\Vacancy;
use App\Services\Geo\MunicipalityDirectory;
use App\Services\Geo\RegionScope;
use App\Services\VacancyListing;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Avisa cada aparelho, em uma única mensagem agrupada, sobre as vagas novas
 * que ele pode ver no portal.
 */
class NewVacancyNotifier
{
    /** @var array<string, array<int, array{created_at: Carbon, title: string, remote: bool}>> */
    private array $eligibleByScope = [];

    public function __construct(
        private readonly VacancyListing $listing,
        private readonly MunicipalityDirectory $directory,
        private readonly WebPushClient $client
    ) {
    }

    /**
     * @return array{sent: int, expired: int, failed: int, vacancies: int}
     */
    public function run(): array
    {
        $totals = ['sent' => 0, 'expired' => 0, 'failed' => 0, 'vacancies' => 0];
        $this->eligibleByScope = [];

        $totals['expired'] += PushSubscription::query()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->delete();

        $createdAt = $this->newVacancyCreationDates();

        if ($createdAt === []) {
            return $totals;
        }

        PushSubscription::query()->chunkById(100, function ($subscriptions) use (&$totals, $createdAt): void {
            foreach ($subscriptions as $subscription) {
                $this->notify($subscription, $createdAt, $totals);
            }
        });

        return $totals;
    }

    /**
     * Vagas que entraram no portal há pouco E foram publicadas há pouco: a
     * segunda condição impede avisar sobre anúncios antigos recém-importados.
     *
     * @return array<int, Carbon>
     */
    private function newVacancyCreationDates(): array
    {
        return Vacancy::query()
            ->where('availability_status', 'active')
            ->where('created_at', '>=', now()->subHours((int) config('webpush.import_window_hours')))
            ->where('original_published_at', '>=', now()->subDays((int) config('webpush.max_publication_age_days'))->startOfDay())
            ->where('original_published_at', '<=', now())
            ->get(['id', 'created_at'])
            ->mapWithKeys(fn (Vacancy $vacancy): array => [$vacancy->id => $vacancy->created_at])
            ->all();
    }

    /**
     * @param array<int, Carbon> $createdAt
     * @param array{sent: int, expired: int, failed: int, vacancies: int} $totals
     */
    private function notify(PushSubscription $subscription, array $createdAt, array &$totals): void
    {
        if ($this->isCoolingDown($subscription)) {
            // As vagas continuam pendentes e entram no próximo resumo.
            return;
        }

        $eligible = array_filter(
            $this->eligibleFor($this->scopeOf($subscription), array_keys($createdAt)),
            // Só o que surgiu depois de a pessoa ativar os avisos.
            fn (array $vacancy, int $id): bool => $createdAt[$id]->gte($subscription->created_at),
            ARRAY_FILTER_USE_BOTH
        );

        if ($eligible === []) {
            return;
        }

        [$claimed, $previousNotifiedAt] = $this->claim($subscription, array_keys($eligible));

        if ($claimed === []) {
            return;
        }

        $result = $this->client->send($subscription, $this->payload(array_intersect_key($eligible, array_flip($claimed))));

        if ($result === PushResult::Sent) {
            $subscription->newQuery()->whereKey($subscription->getKey())->update(['failure_count' => 0]);
            $totals['sent']++;
            $totals['vacancies'] += count($claimed);

            return;
        }

        if ($result === PushResult::Gone) {
            $subscription->delete();
            $totals['expired']++;

            return;
        }

        $totals['failed']++;
        $this->release($subscription, $claimed, $previousNotifiedAt, $result === PushResult::Rejected);
    }

    private function isCoolingDown(PushSubscription $subscription): bool
    {
        return $subscription->last_notified_at !== null
            && $subscription->last_notified_at->gt(now()->subHours((int) config('webpush.min_interval_hours')));
    }

    private function scopeOf(PushSubscription $subscription): ?RegionScope
    {
        $confirmedAt = $subscription->location_confirmed_at;

        if (
            $subscription->ibge_municipality_code === null
            || $confirmedAt === null
            || $confirmedAt->lt(now()->subDays((int) config('webpush.location_valid_days')))
        ) {
            return null;
        }

        $municipality = $this->directory->find($subscription->ibge_municipality_code);

        return $municipality !== null ? $this->directory->scopeFor($municipality) : null;
    }

    /**
     * @param list<int> $ids
     * @return array<int, array{title: string, remote: bool}>
     */
    private function eligibleFor(?RegionScope $scope, array $ids): array
    {
        $key = $scope === null ? 'remote' : $scope->type.':'.$scope->key;

        if (!isset($this->eligibleByScope[$key])) {
            $this->eligibleByScope[$key] = [];

            foreach ($this->listing->eligible($scope, onlyIds: $ids) as $vacancy) {
                $this->eligibleByScope[$key][$vacancy->id] = [
                    'title' => $vacancy->title,
                    'remote' => $vacancy->display_work_model === 'Remoto',
                ];
            }
        }

        return $this->eligibleByScope[$key];
    }

    /**
     * Reserva as vagas antes do envio. A trava na linha impede que duas
     * execuções simultâneas (Render e GitHub Actions) avisem em duplicidade.
     *
     * @param list<int> $ids
     * @return array{0: list<int>, 1: ?Carbon}
     */
    private function claim(PushSubscription $subscription, array $ids): array
    {
        return DB::transaction(function () use ($subscription, $ids): array {
            $locked = PushSubscription::query()->lockForUpdate()->find($subscription->getKey());

            if ($locked === null || $this->isCoolingDown($locked)) {
                return [[], null];
            }

            $delivered = DB::table('push_deliveries')
                ->where('push_subscription_id', $locked->getKey())
                ->whereIn('vacancy_id', $ids)
                ->pluck('vacancy_id')
                ->all();

            $pending = array_values(array_diff($ids, $delivered));

            if ($pending === []) {
                return [[], null];
            }

            DB::table('push_deliveries')->insert(array_map(fn (int $id): array => [
                'push_subscription_id' => $locked->getKey(),
                'vacancy_id' => $id,
                'created_at' => now(),
            ], $pending));

            $previous = $locked->last_notified_at;
            $locked->forceFill(['last_notified_at' => now()])->save();

            return [$pending, $previous];
        });
    }

    /**
     * @param list<int> $ids
     */
    private function release(PushSubscription $subscription, array $ids, ?Carbon $previous, bool $countFailure): void
    {
        DB::table('push_deliveries')
            ->where('push_subscription_id', $subscription->getKey())
            ->whereIn('vacancy_id', $ids)
            ->delete();

        $subscription->refresh();
        $failures = $subscription->failure_count + ($countFailure ? 1 : 0);

        if ($failures >= (int) config('webpush.max_failures')) {
            $subscription->delete();

            return;
        }

        $subscription->forceFill(['last_notified_at' => $previous, 'failure_count' => $failures])->save();
    }

    /**
     * @param array<int, array{title: string, remote: bool}> $vacancies
     * @return array{title: string, body: string, url: string, tag: string}
     */
    private function payload(array $vacancies): array
    {
        $count = count($vacancies);
        $url = '/?utm_source=web-push&utm_medium=notification';

        if ($count === 1) {
            $id = array_key_first($vacancies);
            $title = '1 nova vaga de TI disponível no TI Vagas';
            $body = mb_strimwidth($vacancies[$id]['title'], 0, 120, '…');

            // Vaga local depende da região na sessão; a lista é o destino seguro.
            if ($vacancies[$id]['remote']) {
                $url = '/vagas/'.$id.'?utm_source=web-push&utm_medium=notification';
            }
        } else {
            $title = "{$count} novas vagas de TI disponíveis no TI Vagas";
            $body = 'Toque para ver as oportunidades.';
        }

        return ['title' => $title, 'body' => $body, 'url' => $url, 'tag' => 'novas-vagas'];
    }
}
