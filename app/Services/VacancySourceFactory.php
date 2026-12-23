<?php

namespace App\Services;

use App\Sources\AblerSource;
use App\Sources\AvatureSource;
use App\Sources\EmpregareSource;
use App\Sources\EtalentosSource;
use App\Sources\AshbySource;
use App\Sources\CompleoSource;
use App\Sources\ConveniaSource;
use App\Sources\CwiSource;
use App\Sources\BradescoCsodSource;
use App\Sources\DerevoSource;
use App\Sources\DigitroSource;
use App\Sources\GeekHunterSource;
use App\Sources\GreenhouseSource;
use App\Sources\GoogleCareersSource;
use App\Sources\GupyGlobalSource;
use App\Sources\InhireGlobalSource;
use App\Sources\InfoJobsSource;
use App\Sources\IziRhSource;
use App\Sources\IbmSource;
use App\Sources\MicrosoftSource;
use App\Sources\EightfoldSource;
use App\Sources\EmpregosComBrSource;
use App\Sources\EluminiEnterSource;
use App\Sources\NortJobsSource;
use App\Sources\NerdinSource;
use App\Sources\NetVagasSource;
use App\Sources\JobConvoSource;
use App\Sources\JobiiSource;
use App\Sources\JournySource;
use App\Sources\JobylonSource;
use App\Sources\LeverSource;
use App\Sources\LgPortalCandidatoSource;
use App\Sources\LevtySource;
use App\Sources\MindsightSource;
use App\Sources\OracleHcmSource;
use App\Sources\OzySource;
use App\Sources\NovadataSource;
use App\Sources\OwnCareerPageSource;
use App\Sources\RadancySource;
use App\Sources\PandapeSource;
use App\Sources\ProgramathorSource;
use App\Sources\PlooralSource;
use App\Sources\RadarTecSource;
use App\Sources\RecrutAiSource;
use App\Sources\RecruiteeSource;
use App\Sources\SensediaSource;
use App\Sources\SeniorHcmSource;
use App\Sources\QuickinSource;
use App\Sources\RjEmpregosSource;
use App\Sources\RioVagasSource;
use App\Sources\BneSource;
use App\Sources\BambooHrGlobalSource;
use App\Sources\BreezyHrGlobalSource;
use App\Sources\SuccessFactorsSource;
use App\Sources\TalentbrandSource;
use App\Sources\TagguiRhSource;
use App\Sources\TeamtailorSource;
use App\Sources\TrakstarHireGlobalSource;
use App\Sources\PersonioGlobalSource;
use App\Sources\RipplingGlobalSource;
use App\Sources\BizneoSource;
use App\Sources\BtgPactualSource;
use App\Sources\SolidesSource;
use App\Sources\FactorialSource;
use App\Sources\SmartRecruitersSource;
use App\Sources\TotvsAtsSource;
use App\Sources\WorkableSource;
use App\Sources\WorkdaySource;
use App\Sources\VagasSource;
use App\Sources\ZohoRecruitSource;
use InvalidArgumentException;

class VacancySourceFactory
{
    public function __construct(
        private readonly VacancyLocationFilter $locationFilter
    ) {
    }

    public function all(): array
    {
        $sources = [];

        $digitro = config('vacancy_sources.digitro', []);
        $digitroSource = new DigitroSource(
            listingUrl: $digitro['listing_url'] ?? 'https://digitro.com/trabalhe-conosco/',
            caBundle: $digitro['ca_bundle'] ?? null,
            maxJobs: (int) ($digitro['max_jobs'] ?? 100),
            locationFilter: $this->locationFilter,
        );
        $sources[$digitroSource->name()] = $digitroSource;

        $googleCareers = config('vacancy_sources.google_careers', []);
        $googleSource = new GoogleCareersSource(
            baseUrl: $googleCareers['base_url'] ?? 'https://www.google.com/about/careers/applications/jobs/results',
            caBundle: $googleCareers['ca_bundle'] ?? null,
            maxPages: (int) ($googleCareers['max_pages'] ?? 5),
            maxJobs: (int) ($googleCareers['max_jobs'] ?? 150),
            locationFilter: $this->locationFilter,
        );
        $sources[$googleSource->name()] = $googleSource;

        $infoJobs = config('vacancy_sources.infojobs', []);
        $infoJobsSource = new InfoJobsSource(
            caBundle: $infoJobs['ca_bundle'] ?? null,
            maxPages: (int) ($infoJobs['max_pages'] ?? 5),
            maxJobs: (int) ($infoJobs['max_jobs'] ?? 150),
            locationFilter: $this->locationFilter,
        );
        $sources[$infoJobsSource->name()] = $infoJobsSource;

        $bradescoCsod = config('vacancy_sources.bradesco_csod', []);

        foreach ($bradescoCsod['companies'] ?? [] as $companyKey => $company) {
            $source = new BradescoCsodSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                careerSiteUrl: $company['url'],
                siteNumber: (int) ($company['site_number'] ?? 1),
                maxJobs: (int) ($bradescoCsod['max_jobs'] ?? 500),
                caBundle: $bradescoCsod['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $smartRecruiters = config('vacancy_sources.smartrecruiters', []);

        foreach ($smartRecruiters['companies'] ?? [] as $identifier => $company) {
            $source = new SmartRecruitersSource(
                companyIdentifier: $identifier,
                companyName: $company['name'] ?? $identifier,
                caBundle: $smartRecruiters['ca_bundle'] ?? null,
                maxJobs: (int) ($smartRecruiters['max_jobs'] ?? 500),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $greenhouse = config('vacancy_sources.greenhouse', []);

        foreach ($greenhouse['companies'] ?? [] as $board => $company) {
            $source = new GreenhouseSource(
                boardToken: $board,
                companyName: is_array($company) ? ($company['name'] ?? $board) : $company,
                caBundle: $greenhouse['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        // O portal próprio do BTG usa o mesmo board público Greenhouse.
        // Mantém o identificador greenhouse-btgpactual para atualizar os
        // registros já importados, sem criar uma segunda cópia das vagas.
        $btg = new BtgPactualSource(
            caBundle: $greenhouse['ca_bundle'] ?? null,
            locationFilter: $this->locationFilter,
        );
        $sources[$btg->name()] = $btg;

        $sensedia = new SensediaSource(
            caBundle: config('vacancy_sources.sensedia.ca_bundle'),
            locationFilter: $this->locationFilter,
        );

        $sources[$sensedia->name()] = $sensedia;

        $workday = config('vacancy_sources.workday', []);

        foreach ($workday['companies'] ?? [] as $tenantKey => $company) {
            $source = new WorkdaySource(
                host: $company['host'],
                tenant: $company['tenant'] ?? $tenantKey,
                site: $company['site'],
                companyName: $company['name'] ?? $tenantKey,
                locale: $company['locale'] ?? 'en-US',
                caBundle: $workday['ca_bundle'] ?? null,
                maxJobs: (int) ($workday['max_jobs'] ?? 200),
                companyFilter: $company['company_filter'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $avature = config('vacancy_sources.avature', []);

        foreach ($avature['companies'] ?? [] as $companyKey => $company) {
            $source = new AvatureSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                baseUrl: $company['base_url'],
                portal: $company['portal'],
                caBundle: $avature['ca_bundle'] ?? null,
                maxPages: (int) ($avature['max_pages'] ?? 50),
                maxJobs: (int) ($avature['max_jobs'] ?? 300),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $empregare = config('vacancy_sources.empregare', []);

        foreach ($empregare['companies'] ?? [] as $companyKey => $company) {
            $source = new EmpregareSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                baseUrl: $company['url'],
                culture: $company['culture'] ?? 'pt-br',
                caBundle: $empregare['ca_bundle'] ?? null,
                maxPages: (int) ($empregare['max_pages'] ?? 20),
                pageSize: (int) ($empregare['page_size'] ?? 50),
                maxJobs: (int) ($empregare['max_jobs'] ?? 500),
                initialLookbackDays: (int) ($empregare['initial_lookback_days'] ?? 60),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $lever = config('vacancy_sources.lever', []);

        foreach ($lever['companies'] ?? [] as $site => $company) {
            $source = new LeverSource(
                site: $site,
                companyName: $company['name'] ?? $site,
                caBundle: $lever['ca_bundle'] ?? null,
                region: $company['region'] ?? 'global',
                maxJobs: (int) ($lever['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $ozy = config('vacancy_sources.ozy', []);

        $source = new OzySource(
            caBundle: $ozy['ca_bundle'] ?? null,
            maxJobs: (int) ($ozy['max_jobs'] ?? 200),
            locationFilter: $this->locationFilter,
        );

        $sources[$source->name()] = $source;

        $novadata = config('vacancy_sources.novadata', []);
        $novadataSource = new NovadataSource(
            listingUrl: $novadata['listing_url'] ?? 'https://conecta.novadata.com.br/',
            baseUrl: $novadata['base_url'] ?? 'https://conecta.novadata.com.br',
            caBundle: $novadata['ca_bundle'] ?? null,
            maxJobs: (int) ($novadata['max_jobs'] ?? 200),
            locationFilter: $this->locationFilter,
        );
        $sources[$novadataSource->name()] = $novadataSource;

        $elumini = config('vacancy_sources.elumini', []);
        $eluminiSource = new EluminiEnterSource(
            apiBaseUrl: $elumini['api_base_url'] ?? 'https://enter-backend-elumini.herokuapp.com/api',
            portalBaseUrl: $elumini['portal_base_url'] ?? 'https://enter.elumini-it.com',
            caBundle: $elumini['ca_bundle'] ?? null,
            maxJobs: (int) ($elumini['max_jobs'] ?? 200),
            locationFilter: $this->locationFilter,
        );
        $sources[$eluminiSource->name()] = $eluminiSource;

        $teamtailor = config('vacancy_sources.teamtailor', []);

        foreach ($teamtailor['companies'] ?? [] as $companyKey => $company) {
            $source = new TeamtailorSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                feedUrl: $company['feed_url'],
                caBundle: $teamtailor['ca_bundle'] ?? null,
                maxJobs: (int) ($teamtailor['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $breezyHr = config('vacancy_sources.breezy_hr', []);

        $breezyHrSource = new BreezyHrGlobalSource(
            companies: $breezyHr['companies'] ?? [],
            caBundle: $breezyHr['ca_bundle'] ?? null,
            maxJobs: (int) ($breezyHr['max_jobs'] ?? 100),
            locationFilter: $this->locationFilter,
        );

        $sources[$breezyHrSource->name()] = $breezyHrSource;

        $trakstarHire = config('vacancy_sources.trakstar_hire', []);

        $trakstarHireSource = new TrakstarHireGlobalSource(
            companies: $trakstarHire['companies'] ?? [],
            caBundle: $trakstarHire['ca_bundle'] ?? null,
            maxJobs: (int) ($trakstarHire['max_jobs'] ?? 3000),
            locationFilter: $this->locationFilter,
        );

        $sources[$trakstarHireSource->name()] = $trakstarHireSource;

        $bambooHr = config('vacancy_sources.bamboohr', []);

        $bambooHrSource = new BambooHrGlobalSource(
            companies: $bambooHr['companies'] ?? [],
            caBundle: $bambooHr['ca_bundle'] ?? null,
            maxJobs: (int) ($bambooHr['max_jobs'] ?? 3000),
            maxJobsPerTenant: (int) ($bambooHr['max_jobs_per_tenant'] ?? 200),
            requestDelayMs: (int) ($bambooHr['request_delay_ms'] ?? 150),
            locationFilter: $this->locationFilter,
        );

        $sources[$bambooHrSource->name()] = $bambooHrSource;

        $personio = config('vacancy_sources.personio', []);

        $personioSource = new PersonioGlobalSource(
            companies: $personio['companies'] ?? [],
            caBundle: $personio['ca_bundle'] ?? null,
            maxJobs: (int) ($personio['max_jobs'] ?? 3000),
            language: $personio['language'] ?? 'pt',
            locationFilter: $this->locationFilter,
        );

        $sources[$personioSource->name()] = $personioSource;

        $rippling = config('vacancy_sources.rippling', []);

        $ripplingSource = new RipplingGlobalSource(
            companies: $rippling['companies'] ?? [],
            caBundle: $rippling['ca_bundle'] ?? null,
            maxJobs: (int) ($rippling['max_jobs'] ?? 3000),
            maxJobsPerTenant: (int) ($rippling['max_jobs_per_tenant'] ?? 200),
            pageSize: (int) ($rippling['page_size'] ?? 100),
            requestDelayMs: (int) ($rippling['request_delay_ms'] ?? 150),
            locationFilter: $this->locationFilter,
        );

        $sources[$ripplingSource->name()] = $ripplingSource;

        $workable = config('vacancy_sources.workable', []);

        foreach ($workable['companies'] ?? [] as $account => $company) {
            $source = new WorkableSource(
                account: $account,
                companyName: $company['name'] ?? $account,
                caBundle: $workable['ca_bundle'] ?? null,
                maxJobs: (int) ($workable['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }


        $mindsight = config('vacancy_sources.mindsight', []);

        foreach ($mindsight['companies'] ?? [] as $tenant => $company) {
            $source = new MindsightSource(
                tenant: $tenant,
                companyName: $company['name'] ?? $tenant,
                baseUrl: $company['url'],
                caBundle: $mindsight['ca_bundle'] ?? null,
                maxJobs: (int) ($mindsight['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        // Gupy global é criada sob demanda em make(), fora da fila das demais fontes.

        $oracle = config('vacancy_sources.oracle_hcm', []);

        foreach ($oracle['companies'] ?? [] as $companyKey => $company) {
            $source = new OracleHcmSource(
                siteNumber: $company['site_number'],
                siteName: $company['site_name'],
                baseUrl: $company['base_url'],
                companyName: $company['name'] ?? $companyKey,
                caBundle: $oracle['ca_bundle'] ?? null,
                maxJobs: (int) ($oracle['max_jobs'] ?? 1000),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        // A Embraer publica vagas no portal IziRH, cuja API pública
        // fornece os cartões de vagas sem exigir autenticação.
        $embraer = config('vacancy_sources.izirh.embraer', []);

        $embraerSource = new IziRhSource(
            companyId: $embraer['company_id'] ?? '3LOuTjakpf9YrBW1iRb9',
            subdomain: $embraer['subdomain'] ?? 'embraer.izirh.io',
            companyName: $embraer['name'] ?? 'Embraer',
            apiUrl: $embraer['api_url'] ?? 'https://izi-api.izirh.io/api/sertec-ms-candidates',
            careerUrl: $embraer['career_url'] ?? 'https://embraer.izirh.io/',
            caBundle: config('vacancy_sources.izirh.ca_bundle'),
            maxJobs: (int) ($embraer['max_jobs'] ?? 1000),
            pageSize: (int) ($embraer['page_size'] ?? 20),
            locationFilter: $this->locationFilter,
        );

        $sources[$embraerSource->name()] = $embraerSource;

        $radartec = config('vacancy_sources.radartec', []);

        $source = new RadarTecSource(
            caBundle: $radartec['ca_bundle'] ?? null,
            maxJobs: (int) ($radartec['max_jobs'] ?? 200),
            locationFilter: $this->locationFilter,
        );

        $sources[$source->name()] = $source;

        $derevo = config('vacancy_sources.derevo', []);

        $source = new DerevoSource(
            caBundle: $derevo['ca_bundle']
                ?? $greenhouse['ca_bundle']
                ?? null,
            locationFilter: $this->locationFilter,
        );

        $sources[$source->name()] = $source;

        $ashby = config('vacancy_sources.ashby', []);

        foreach ($ashby['companies'] ?? [] as $board => $company) {
            $source = new AshbySource(
                board: $board,
                companyName: $company['name'] ?? $board,
                caBundle: $ashby['ca_bundle'] ?? null,
                maxJobs: (int) ($ashby['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $geekhunter = config('vacancy_sources.geekhunter', []);

        $source = new GeekHunterSource(
            caBundle: $geekhunter['ca_bundle'] ?? null,
            maxJobs: (int) ($geekhunter['max_jobs'] ?? 50),
        );

        $sources[$source->name()] = $source;

        $recrutai = config('vacancy_sources.recrutai', []);

        foreach ($recrutai['companies'] ?? [] as $tenant => $company) {
            $source = new RecrutAiSource(
                tenant: $tenant,
                companyName: $company['name'] ?? $tenant,
                domain: $company['domain'],
                maxJobs: (int) ($recrutai['max_jobs'] ?? 200),
                caBundle: $recrutai['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $pandape = config('vacancy_sources.pandape', []);

        foreach ($pandape['companies'] ?? [] as $companyKey => $company) {
            $source = new PandapeSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                baseUrl: $company['url'],
                caBundle: $pandape['ca_bundle'] ?? null,
                maxPages: (int) ($pandape['max_pages'] ?? 100),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $totvsAts = config('vacancy_sources.totvs_ats', []);

        foreach ($totvsAts['companies'] ?? [] as $companyKey => $company) {
            $source = new TotvsAtsSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $totvsAts['ca_bundle'] ?? null,
                maxJobs: (int) ($totvsAts['max_jobs'] ?? 500),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $zohoRecruit = config('vacancy_sources.zoho_recruit', []);

        foreach ($zohoRecruit['companies'] ?? [] as $subdomain => $company) {
            $source = new ZohoRecruitSource(
                subdomain: $subdomain,
                companyName: $company['name'] ?? $subdomain,
                pageName: $company['page_name'] ?? 'Careers',
                caBundle: $zohoRecruit['ca_bundle'] ?? null,
                maxJobs: (int) ($zohoRecruit['max_jobs'] ?? 200),
                remoteCountry: $company['remote_country'] ?? 'BR',
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $compleo = config('vacancy_sources.compleo', []);

        foreach ($compleo['companies'] ?? [] as $companyKey => $company) {
            $source = new CompleoSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                caBundle: $compleo['ca_bundle'] ?? null,
                maxJobs: (int) ($compleo['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $jobconvo = config('vacancy_sources.jobconvo', []);

        foreach ($jobconvo['companies'] ?? [] as $companyKey => $company) {
            $source = new JobConvoSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                baseUrl: $company['url'],
                careerPageId: $company['career_page_id'],
                caBundle: $jobconvo['ca_bundle'] ?? null,
                maxPages: (int) ($jobconvo['max_pages'] ?? 110),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }


        $solides = config('vacancy_sources.solides', []);

        foreach ($solides['companies'] ?? [] as $companyKey => $company) {
            $source = new SolidesSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                slug: $company['slug'] ?? $companyKey,
                careerPageUrl: $company['url'],
                caBundle: $solides['ca_bundle'] ?? null,
                maxPages: (int) ($solides['max_pages'] ?? 20),
                pageSize: (int) ($solides['page_size'] ?? 25),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }


        $factorial = config('vacancy_sources.factorial', []);

        foreach ($factorial['companies'] ?? [] as $companyKey => $company) {
            $source = new FactorialSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                careerPageUrl: $company['url'],
                caBundle: $factorial['ca_bundle'] ?? null,
                maxJobs: (int) ($factorial['max_jobs'] ?? 100),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $quickin = config('vacancy_sources.quickin', []);

        foreach ($quickin['companies'] ?? [] as $companyKey => $company) {
            $source = new QuickinSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $quickin['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $successFactors = config('vacancy_sources.successfactors', []);

        foreach ($successFactors['companies'] ?? [] as $companyKey => $company) {
            $source = new SuccessFactorsSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $successFactors['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $bizneo = config('vacancy_sources.bizneo', []);

        foreach ($bizneo['companies'] ?? [] as $companyKey => $company) {
            $source = new BizneoSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $bizneo['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $talentbrand = config('vacancy_sources.talentbrand', []);

        foreach ($talentbrand['companies'] ?? [] as $companyKey => $company) {
            $source = new TalentbrandSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $talentbrand['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $plooral = config('vacancy_sources.plooral', []);
        foreach ($plooral['companies'] ?? [] as $companyKey => $company) {
            $source = new PlooralSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                subdomain: $company['subdomain'] ?? $companyKey,
                caBundle: $plooral['ca_bundle'] ?? null,
                maxJobs: (int) ($plooral['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );
            $sources[$source->name()] = $source;
        }

        $jobylon = config('vacancy_sources.jobylon', []);

        foreach ($jobylon['companies'] ?? [] as $companyKey => $company) {
            $source = new JobylonSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                companyId: (int) $company['company_id'],
                careerUrl: $company['url'],
                caBundle: $jobylon['ca_bundle'] ?? null,
                maxJobs: (int) ($jobylon['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $radancy = config('vacancy_sources.radancy', []);
        foreach ($radancy['companies'] ?? [] as $companyKey => $company) {
            $source = new RadancySource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $radancy['ca_bundle'] ?? null,
                maxPages: (int) ($radancy['max_pages'] ?? 10),
                maxJobs: (int) ($radancy['max_jobs'] ?? 200),
                countries: $company['countries'] ?? ['Brazil'],
                technologyFacetName: $company['technology_facet_name'] ?? 'Professional Field',
                technologyFacetValue: $company['technology_facet_value'] ?? 'Tech & Data',
                locationFilter: $this->locationFilter,
            );
            $sources[$source->name()] = $source;
        }

        $journy = config('vacancy_sources.journy', []);

        $journySource = new JournySource(
            companies: $journy['companies'] ?? [],
            caBundle: $journy['ca_bundle'] ?? null,
            maxPages: (int) ($journy['max_pages'] ?? 10),
            maxJobs: (int) ($journy['max_jobs'] ?? 300),
            initialLookbackDays: (int) ($journy['initial_lookback_days'] ?? 60),
            requestDelayMs: (int) ($journy['request_delay_ms'] ?? 150),
            locationFilter: $this->locationFilter,
        );

        $sources[$journySource->name()] = $journySource;

        $lgPortalCandidato = config('vacancy_sources.lg_portal_candidato', []);

        foreach ($lgPortalCandidato['companies'] ?? [] as $companyKey => $company) {
            $source = new LgPortalCandidatoSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $lgPortalCandidato['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $seniorHcm = config('vacancy_sources.senior_hcm', []);

        foreach ($seniorHcm['companies'] ?? [] as $companyKey => $company) {
            $source = new SeniorHcmSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $seniorHcm['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $convenia = config('vacancy_sources.convenia', []);

        foreach ($convenia['companies'] ?? [] as $companyKey => $company) {
            $source = new ConveniaSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $convenia['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $jobii = config('vacancy_sources.jobii', []);

        foreach ($jobii['companies'] ?? [] as $companyKey => $company) {
            $source = new JobiiSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                listingUrl: $company['url'],
                caBundle: $jobii['ca_bundle'] ?? null,
                maxJobs: (int) ($jobii['max_jobs'] ?? 300),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $tagguiRh = config('vacancy_sources.tagguirh', []);

        foreach ($tagguiRh['companies'] ?? [] as $companyKey => $company) {
            $source = new TagguiRhSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                listingUrl: $company['url'],
                maxJobs: (int) ($tagguiRh['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $recruitee = config('vacancy_sources.recruitee', []);

        foreach ($recruitee['companies'] ?? [] as $companyKey => $company) {
            $source = new RecruiteeSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                baseUrl: $company['url'],
                caBundle: $recruitee['ca_bundle'] ?? null,
                apiToken: $company['api_token'] ?? null,
                maxJobs: (int) ($recruitee['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $ownCareerPages = config('vacancy_sources.own_career_pages', []);

        foreach ($ownCareerPages['companies'] ?? [] as $companyKey => $company) {
            $source = new OwnCareerPageSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $ownCareerPages['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $etalentos = config('vacancy_sources.etalentos', []);

        foreach ($etalentos['companies'] ?? [] as $companyKey => $company) {
            $source = new EtalentosSource(
                sourceCompanyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $etalentos['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $cwi = config('vacancy_sources.cwi', []);

        $cwiSource = new CwiSource(
            caBundle: $cwi['ca_bundle'] ?? null,
            locationFilter: $this->locationFilter,
        );

        $sources[$cwiSource->name()] = $cwiSource;

        $levty = config('vacancy_sources.levty', []);

        $levtySource = new LevtySource(
            caBundle: $levty['ca_bundle'] ?? null,
            maxJobs: (int) ($levty['max_jobs'] ?? 500),
            locationFilter: $this->locationFilter,
        );
        $sources[$levtySource->name()] = $levtySource;

        $vagas = config('vacancy_sources.vagas', []);

        foreach ($vagas['companies'] ?? [] as $companyKey => $company) {
            $source = new VagasSource(
                companyKey: $companyKey,
                companyName: $company['name'] ?? $companyKey,
                url: $company['url'],
                caBundle: $vagas['ca_bundle'] ?? null,
                maxJobs: (int) ($vagas['max_jobs'] ?? 200),
                locationFilter: $this->locationFilter,
            );

            $sources[$source->name()] = $source;
        }

        $empregos = config('vacancy_sources.empregos_com_br', []);
        $empregosSource = new EmpregosComBrSource(
            caBundle: $empregos['ca_bundle'] ?? null,
            maxPages: (int) ($empregos['max_pages'] ?? 5),
            maxJobs: (int) ($empregos['max_jobs'] ?? 100),
            locationFilter: $this->locationFilter,
        );
        $sources[$empregosSource->name()] = $empregosSource;

        $rjEmpregos = config('vacancy_sources.rjempregos', []);

        $rjEmpregosSource = new RjEmpregosSource(
            baseUrl: $rjEmpregos['base_url'] ?? 'https://rjempregos.net',
            caBundle: $rjEmpregos['ca_bundle'] ?? null,
            maxPages: (int) ($rjEmpregos['max_pages'] ?? 5),
            maxJobs: (int) ($rjEmpregos['max_jobs'] ?? 50),
            locationFilter: $this->locationFilter,
        );

        $sources[$rjEmpregosSource->name()] = $rjEmpregosSource;

        $rioVagas = config('vacancy_sources.riovagas', []);
        $rioVagasSource = new RioVagasSource(
            baseUrl: $rioVagas['base_url'] ?? 'https://riovagas.com.br',
            caBundle: $rioVagas['ca_bundle'] ?? null,
            maxPages: (int) ($rioVagas['max_pages'] ?? 3),
            maxJobs: (int) ($rioVagas['max_jobs'] ?? 80),
            initialLookbackDays: (int) ($rioVagas['initial_lookback_days'] ?? 60),
            locationFilter: $this->locationFilter,
        );
        $sources[$rioVagasSource->name()] = $rioVagasSource;

        $ibm = config('vacancy_sources.ibm', []);
        $ibmSource = new IbmSource(caBundle: $ibm['ca_bundle'] ?? null, maxJobs: (int) ($ibm['max_jobs'] ?? 500), locationFilter: $this->locationFilter);
        $sources[$ibmSource->name()] = $ibmSource;

        $nerdin = config('vacancy_sources.nerdin', []);
        $nerdinSource = new NerdinSource(
            caBundle: $nerdin['ca_bundle'] ?? null,
            maxPages: (int) ($nerdin['max_pages'] ?? 45),
            maxJobs: (int) ($nerdin['max_jobs'] ?? 500),
            locationFilter: $this->locationFilter,
        );
        $sources[$nerdinSource->name()] = $nerdinSource;

        $netvagas = config('vacancy_sources.netvagas', []);
        $netvagasSource = new NetVagasSource(
            terms: $netvagas['terms'] ?? [],
            maxPages: (int) ($netvagas['max_pages'] ?? 2),
            initialLookbackDays: (int) ($netvagas['initial_lookback_days'] ?? 60),
            requestDelayMs: (int) ($netvagas['request_delay_ms'] ?? 150),
            caBundle: $netvagas['ca_bundle'] ?? null,
            locationFilter: $this->locationFilter,
        );
        $sources[$netvagasSource->name()] = $netvagasSource;

        $bne = config('vacancy_sources.bne', []);
        $bneSource = new BneSource(
            terms: $bne['terms'] ?? [],
            maxPages: (int) ($bne['max_pages'] ?? 3),
            maxJobs: (int) ($bne['max_jobs'] ?? 250),
            initialLookbackDays: (int) ($bne['initial_lookback_days'] ?? 60),
            requestDelayMs: (int) ($bne['request_delay_ms'] ?? 200),
            caBundle: $bne['ca_bundle'] ?? null,
            locationFilter: $this->locationFilter,
        );
        $sources[$bneSource->name()] = $bneSource;

        $programathor = config('vacancy_sources.programathor', []);
        $programathorSource = new ProgramathorSource(
            caBundle: $programathor['ca_bundle'] ?? null,
            maxPages: (int) ($programathor['max_pages'] ?? 5),
            maxJobs: (int) ($programathor['max_jobs'] ?? 150),
            initialLookbackDays: (int) ($programathor['initial_lookback_days'] ?? 60),
            requestDelayMs: (int) ($programathor['request_delay_ms'] ?? 200),
            locationFilter: $this->locationFilter,
        );
        $sources[$programathorSource->name()] = $programathorSource;


        $eightfold = config('vacancy_sources.eightfold', []);
        foreach ($eightfold['companies'] ?? [] as $companyKey => $company) {
            $source = new EightfoldSource(
                companyKey: $companyKey,
                tenant: $company['tenant'] ?? $companyKey,
                domain: $company['domain'],
                companyName: $company['name'] ?? $companyKey,
                careerUrl: $company['career_url'] ?? null,
                caBundle: $eightfold['ca_bundle'] ?? null,
                maxJobs: (int) ($eightfold['max_jobs'] ?? 300),
                initialLookbackDays: (int) ($eightfold['initial_lookback_days'] ?? 60),
                requestDelayMs: (int) ($eightfold['request_delay_ms'] ?? 150),
                locationFilter: $this->locationFilter,
            );
            $sources[$source->name()] = $source;
        }

        $microsoft = config('vacancy_sources.microsoft', []);
        $microsoftSource = new MicrosoftSource(caBundle: $microsoft['ca_bundle'] ?? null, maxJobs: (int) ($microsoft['max_jobs'] ?? 300), locationFilter: $this->locationFilter);
        $sources[$microsoftSource->name()] = $microsoftSource;

        // Nort e Vagas Dev compartilham o mesmo parser, mas mantêm origens
        // distintas para rastreabilidade e deduplicação no importador.
        $nort = config('nort', []);
        foreach ($nort['sources'] ?? [] as $sourceName => $sourceConfig) {
            $source = new NortJobsSource(
                sourceName: $sourceName,
                catalogUrl: $sourceConfig['url'],
                maxPages: (int) ($nort['max_pages'] ?? 3),
                maxJobs: (int) ($nort['max_jobs'] ?? 120),
                requestDelayMs: (int) ($nort['request_delay_ms'] ?? 150),
                caBundle: $nort['ca_bundle'] ?? null,
            );
            $sources[$source->name()] = $source;
        }

        return $sources;
    }

    public function make(string $sourceName, ?string $inhireTenant = null)
    {
        if ($sourceName === 'inhire-global') {
            $inhire = config('vacancy_sources.inhire', []);
            return new InhireGlobalSource(
                caBundle: $inhire['ca_bundle'] ?? null,
                maxJobsPerTenant: (int) ($inhire['max_jobs_per_tenant'] ?? 200),
                maxJobsTotal: (int) ($inhire['max_jobs_total'] ?? 3000),
                locationFilter: $this->locationFilter,
                delayMs: (int) ($inhire['request_delay_ms'] ?? 150),
                onlyTenant: $inhireTenant,
                ignoredRegistry: app(\App\Services\IgnoredJobRegistry::class),
            );
        }

        if ($sourceName === 'gupy-global') {
            $gupy = config('vacancy_sources.gupy', []);

            return new GupyGlobalSource(
                terms: $gupy['global']['terms'] ?? [],
                pageSize: (int) ($gupy['global']['page_size'] ?? 50),
                maxPages: (int) ($gupy['global']['max_pages'] ?? 60),
                initialLookbackDays: (int) ($gupy['global']['initial_lookback_days'] ?? 60),
                overlapMinutes: (int) ($gupy['global']['overlap_minutes'] ?? 60),
                requestDelayMs: (int) ($gupy['global']['request_delay_ms'] ?? 250),
                caBundle: $gupy['ca_bundle'] ?? null,
                locationFilter: $this->locationFilter,
                maxJobsTotal: (int) ($gupy['global']['max_jobs'] ?? 3000),
            );
        }

        if ($sourceName === 'abler-global') {
            $abler = config('vacancy_sources.abler', []);
            return new AblerSource(
                caBundle: $abler['ca_bundle'] ?? null,
                maxPages: (int) ($abler['max_pages'] ?? 250),
                pageSize: (int) ($abler['page_size'] ?? 12),
                maxJobs: (int) ($abler['max_jobs'] ?? 3000),
                initialLookbackDays: (int) ($abler['initial_lookback_days'] ?? 60),
                locationFilter: $this->locationFilter,
            );
        }

        $source = $this->all()[$sourceName] ?? null;

        if ($source === null) {
            throw new InvalidArgumentException(
                "Fonte de vagas não encontrada: {$sourceName}"
            );
        }

        return $source;
    }
}
