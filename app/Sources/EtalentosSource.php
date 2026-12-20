<?php

namespace App\Sources;

use App\Services\VacancyLocationFilter;

/**
 * Coletor das páginas públicas de carreiras do ATS eTalentos.
 *
 * Reutiliza a extração conservadora de JobPosting (JSON-LD) do coletor
 * genérico: exige datePosted original, descrição e elegibilidade geográfica.
 * Cada empresa é consultada exclusivamente pelo seu subdomínio próprio;
 * o agregador vagas.etalentos.com.br não é utilizado.
 */
class EtalentosSource extends OwnCareerPageSource
{
    public function __construct(
        string $companyKey,
        string $companyName,
        string $url,
        ?string $caBundle = null,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        parent::__construct(
            companyKey: $companyKey,
            companyName: $companyName,
            url: $url,
            caBundle: $caBundle,
            locationFilter: $locationFilter,
        );
    }

    public function name(): string
    {
        return 'etalentos-' . $this->companyKey;
    }
}
