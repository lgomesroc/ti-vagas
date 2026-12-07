<?php

namespace App\\Sources;

use App\\Services\\VacancyLocationFilter;

/**
 * Adaptador das páginas públicas de vagas hospedadas no Convenia/Convagas.
 *
 * Reutiliza o parser conservador de JobPosting (JSON-LD) da página pública:
 * exige data original de publicação e aplica o filtro geográfico/editorial.
 */
class ConveniaSource extends OwnCareerPageSource
{
    public function __construct(
        private readonly string $companyKey,
        string $companyName,
        string $url,
        ?string $caBundle = null,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        parent::__construct(
            companyKey: 'convenia-' . $companyKey,
            companyName: $companyName,
            url: $url,
            caBundle: $caBundle,
            locationFilter: $locationFilter,
        );
    }

    public function name(): string
    {
        return 'convenia-' . $this->companyKey;
    }
}
