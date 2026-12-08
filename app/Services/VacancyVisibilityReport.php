<?php

namespace App\Services;

use App\Models\Vacancy;
use App\Models\VacancyAvailabilityCheck;
use App\Services\Geo\RegionScope;
use Illuminate\Support\Facades\DB;

/**
 * Explica, por fonte, quantas vagas estão ocultas do portal e por quê.
 * Somente leitura: usa a mesma regra de VacancyListing que o site.
 */
class VacancyVisibilityReport
{
    private const CHUNK_SIZE = 400;

    public function __construct(private readonly VacancyListing $listing)
    {
    }

    /**
     * @return array{
     *   prefix: string,
     *   total: int,
     *   by_status: array<string,int>,
     *   outside_window: array{no_date:int, older_than_60_days:int, future:int},
     *   candidates: int,
     *   visible_editorial: int,
     *   hidden_editorial: int,
     *   visible_region: int,
     *   hidden_region: int,
     *   hidden_region_without_municipality: int,
     *   expired_reasons: array<int,array{0:string,1:int}>
     * }
     */
    public function build(string $prefix, ?RegionScope $scope): array
    {
        $base = fn () => Vacancy::query()->where('source', 'like', $prefix . '%');

        $byStatus = $base()
            ->select('availability_status', DB::raw('count(*) as total'))
            ->groupBy('availability_status')
            ->pluck('total', 'availability_status')
            ->map(fn ($total) => (int) $total)
            ->all();
        ksort($byStatus);

        $shown = fn () => $base()->whereIn('availability_status', ['active', 'suspect']);
        $windowStart = now()->subDays(60)->startOfDay();

        $outside = [
            'no_date' => $shown()->whereNull('original_published_at')->count(),
            'older_than_60_days' => $shown()->where('original_published_at', '<', $windowStart)->count(),
            'future' => $shown()->where('original_published_at', '>', now())->count(),
        ];

        $candidateIds = $shown()
            ->whereNotNull('original_published_at')
            ->where('original_published_at', '>=', $windowStart)
            ->where('original_published_at', '<=', now())
            ->pluck('id')
            ->all();

        $visibleEditorial = 0;
        $visibleRegion = 0;
        $hiddenRegionWithoutMunicipality = 0;

        foreach (array_chunk($candidateIds, self::CHUNK_SIZE) as $chunk) {
            $passingEditorial = [];
            foreach ($this->listing->eligible(null, '', '', $chunk, true) as $vacancy) {
                $passingEditorial[$vacancy->id] = $vacancy;
            }
            $visibleEditorial += count($passingEditorial);

            $passingRegion = [];
            foreach ($this->listing->eligible($scope, '', '', $chunk) as $vacancy) {
                $passingRegion[$vacancy->id] = true;
            }
            $visibleRegion += count($passingRegion);

            foreach ($passingEditorial as $id => $vacancy) {
                if (!isset($passingRegion[$id]) && $vacancy->ibge_municipality_code === null) {
                    $hiddenRegionWithoutMunicipality++;
                }
            }
        }

        $candidates = count($candidateIds);

        $expiredReasons = VacancyAvailabilityCheck::query()
            ->join('vacancies', 'vacancies.id', '=', 'vacancy_availability_checks.vacancy_id')
            ->where('vacancies.availability_status', 'expired')
            ->where('vacancy_availability_checks.status', 'expired')
            ->where('vacancies.source', 'like', $prefix . '%')
            ->selectRaw('vacancy_availability_checks.reason as reason, count(distinct vacancies.id) as total')
            ->groupBy('vacancy_availability_checks.reason')
            ->orderByDesc('total')
            ->limit(8)
            ->get()
            ->map(fn ($row) => [(string) ($row->reason ?? '(sem motivo registrado)'), (int) $row->total])
            ->all();

        return [
            'prefix' => $prefix,
            'total' => array_sum($byStatus),
            'by_status' => $byStatus,
            'outside_window' => $outside,
            'candidates' => $candidates,
            'visible_editorial' => $visibleEditorial,
            'hidden_editorial' => $candidates - $visibleEditorial,
            'visible_region' => $visibleRegion,
            'hidden_region' => $visibleEditorial - $visibleRegion,
            'hidden_region_without_municipality' => $hiddenRegionWithoutMunicipality,
            'expired_reasons' => $expiredReasons,
        ];
    }
}
