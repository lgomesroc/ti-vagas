<?php

namespace App\Sources;

use App\Services\VacancyLocationFilter;

/**
 * Source wrapper for public Senior HCM career portals.
 *
 * The current extraction reuses the generic structured JobPosting parser.
 * Portal-specific SPA/API extraction must be validated independently.
 */
class SeniorHcmSource extends OwnCareerPageSource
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
        return 'senior-hcm:' . $this->companyKey;
    }
}
