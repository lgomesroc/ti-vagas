<?php

namespace App\Sources;

use App\Services\VacancyLocationFilter;

/**
 * Company registration for the public LG lugar de gente Portal do Candidato.
 * Uses the shared structured career-page parser; portal-specific extraction
 * must be validated against live vacancies before claiming collection works.
 */
class LgPortalCandidatoSource extends OwnCareerPageSource
{
    public function __construct(
        private readonly string $companyKey,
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
        return 'lg-portal-candidato:' . $this->companyKey;
    }
}
