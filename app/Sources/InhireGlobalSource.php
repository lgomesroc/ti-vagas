<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Models\LinkedInPostCandidate;
use App\Models\Vacancy;
use App\Services\IgnoredJobRegistry;
use App\Services\VacancyLocationFilter;
use Illuminate\Support\Facades\Log;
use Throwable;

class InhireGlobalSource implements VacancySource
{
    private int $lastTenantCount = 0;

    public function tenantCount(): int
    {
        return $this->lastTenantCount;
    }

    private const DEFAULT_TENANTS = [
        'tqi', 'atlastechnol', 'clinicaexperts', 'objective', 'sympla', 'cobli',
        'db1', 'zappts', 'lyncas', 'bixtecnologia', 'programmers',
        'jump', 'orizon', 'dock', 'rentbrella', 'edge', 'ninecon', 'mambape',
        // Empresas InHire identificadas e selecionadas para o TI Vagas.
        'monest', 'contabilizei', 'tempest', 'cappta',
        'brivia', 'ccmtecnologia', 'numbers', 'lwsa', 'lighthouseit', 'idwall', 'rposolutions', 'aarin', 'uhuu', 'amaro', 'bionexo', 'cerc', 'enjoei', 'alelo',
        'mjv', 'instacarro', 'bancopine', 'riachuelo', 'fiap', 'alura',
        'pm3', 'avenue', 'dtidigital', 'trinca', 'brq', 'mottu',
        // Empresas adicionais com portais públicos InHire identificados.
        'livelo', 'webmotors', 'nibo', 'icatu', 'brasoftware', 'radix', 'olist',
        'skopiadigital', 'deloitte', 'venturus', 'deal',
        // Grupo Daycoval: portal público InHire (grupodaycoval.inhire.app).
        'grupodaycoval',
        // CTC Tech: portal oficial de carreiras (ctctech.inhire.app).
        'ctctech',
        // Outros portais oficiais de carreiras InHire.
        'amigotech', 'ecommit', 'vintasoftware', 'listo',
        // Novos portais oficiais InHire confirmados.
        'liggatelecom', 'imagemtecnologia', 'mazzatech', 'atlantico', 'dotgroup',
        // Betha Sistemas: portal oficial de vagas (betha.inhire.app).
        'betha',
        // Conta Azul: portal oficial de carreiras na InHire (contaazul.inhire.app).
        'contaazul',
        // Matera: portal oficial de carreiras na InHire (carreira.inhire.com.br/carreiras/matera).
        'matera',
        // Luby: portal oficial de carreiras (luby.inhire.app).
        'luby',
        // Gabriel: portal oficial de carreiras (carreira.inhire.com.br/carreiras/gabriel).
        'gabriel',
        // Pitang: portal oficial de carreiras na InHire (carreira.inhire.com.br/pitang).
        'paipe',
        'pitang',
        // Zallpy: portal oficial de carreiras (zallpy.inhire.app).
        'zallpy',
        // Iteris: portal oficial de carreiras (carreira.inhire.com.br/iteris).
        'iteris',
        // Framework Digital: portal oficial de carreiras na InHire (frameworkdigital.inhire.app).
        'frameworkdigital',
        // Premiersoft: portal oficial de carreiras (premiersoft.inhire.app).
        'premiersoft',
        // Falconi: portal oficial de carreiras (falconicarreiras.inhire.app).
        'falconicarreiras',
        // Raro Labs: portal oficial de carreiras na InHire.
        'raro-labs',
        // NTConsult: portal oficial de carreiras (ntconsult.inhire.app).
        'ntconsult',
        // Magazine Luiza / Magalu Cloud: portal público InHire (magazineluiza.inhire.app).
        'magazineluiza',
        // Estapar: portal oficial de carreiras na InHire.
        'estapar',
        // Portais oficiais adicionais confirmados na InHire.
        'celcoin', 'gx2', 'csu',
        // Novos portais oficiais de carreiras InHire.
        'klavi', 'digix', 'openlabs',
        // Unitech e Movecta: portais oficiais de carreiras na InHire.
        'unitech', 'movecta',
        // Insider Store, CSP Tech e Quero Passagem: portais oficiais InHire.
        'insiderstore', 'csptech', 'queropassagem',
        // Essence IT: portal oficial de carreiras na InHire.
        'essenceit',
        // Novos portais oficiais confirmados para AMcom, OSBR, weme e Orangefox.
        'amcom', 'osbr', 'weme', 'orangefox',
        // Novos portais oficiais confirmados para Dati, Lampp-it, Rock Encantech, Certta e Hubla.
        'dati', 'lampp-it', 'rockencantech', 'certta', 'hubla',
        // Novos portais oficiais confirmados para SEK, Elevor, Méliuz, Supercomm e Vericode.
        'sek', 'elevor', 'meliuz', 'supercomm', 'vericode',
        // Equanimus: portal oficial de carreiras na InHire.
        'equanimus',
        // Portais oficiais de byx, Nomad, SOW IT Talent e PX.Center.
        'byx', 'nomad', 'sowittalent', 'pxcenter',
        // Involves e Mercado Bitcoin: portais oficiais de carreiras na InHire.
        'involves', 'mb',
        // Novos portais oficiais de carreiras confirmados na InHire.
        '2future', 'aiko', 'alloyal', 'appmax',
        // Grupo GCB e Grupo Protege: portais oficiais confirmados na InHire.
        'grupogcb', 'neoway', 'grupoprotege',
        // EloGroup: portal oficial de vagas vinculado no site institucional.
        'elogroup',
        // Mesha e Ponce Tech: portais oficiais de carreiras na InHire.
        'mesha', 'poncetech',
        // Opentech: portal oficial de carreiras vinculado na página institucional.
        'opentech',
        // SIDIA Instituto de Ciência e Tecnologia: portal oficial InHire.
        'sidia',
    ];

    private const EXCLUDED_TENANTS = [
        'api', 'auth', 'files', 'www', 'app', 'vagas', 'blog', 'help',
    ];

    public function __construct(
        private readonly ?string $caBundle = null,
        private readonly int $maxJobsPerTenant = 200,
        private readonly ?VacancyLocationFilter $locationFilter = null,
        private readonly int $delayMs = 150,
        private readonly ?string $onlyTenant = null,
        private readonly int $maxJobsTotal = 3000,
        private readonly ?IgnoredJobRegistry $ignoredRegistry = null,
    ) {
    }

    public function name(): string
    {
        return 'inhire-global';
    }

    public function fetch(): iterable
    {
        $tenants = $this->discoverTenants();
        $this->lastTenantCount = count($tenants);
        $knownIdsByTenant = $this->knownJobIdsByTenant($tenants);
        $vacancies = [];

        Log::info('InHire: tenants descobertos para coleta global.', [
            'count' => count($tenants),
            'tenants' => $tenants,
        ]);

        foreach ($tenants as $tenant) {
            if (count($vacancies) >= $this->maxJobsTotal) break;
            try {
                $source = new InhireSource(
                    tenant: $tenant,
                    companyName: $tenant,
                    caBundle: $this->caBundle,
                    maxJobs: $this->maxJobsPerTenant,
                    locationFilter: $this->locationFilter,
                    knownJobIds: $knownIdsByTenant[$tenant] ?? [],
                    onIgnored: fn (string $jobId, string $reason) => $this->ignoredRegistry?->record(
                        $this->name(),
                        $tenant . ':' . $jobId,
                        $reason
                    ),
                );

                foreach ($source->fetch() as $vacancy) {
                    if (count($vacancies) >= $this->maxJobsTotal) break 2;
                    $vacancies[] = $vacancy;
                }
            } catch (Throwable $exception) {
                // Um tenant inválido/indisponível não deve interromper os demais.
                Log::warning('InHire: falha isolada ao consultar tenant.', [
                    'tenant' => $tenant,
                    'error' => $exception->getMessage(),
                ]);
            }

            if ($this->delayMs > 0) {
                usleep($this->delayMs * 1000);
            }
        }

        return $vacancies;
    }

    private function discoverTenants(): array
    {
        if ($this->onlyTenant !== null) {
            $tenant = strtolower(trim($this->onlyTenant));
            if (!preg_match('/^[a-z0-9][a-z0-9-]{1,62}$/', $tenant) || in_array($tenant, self::EXCLUDED_TENANTS, true)) {
                throw new \InvalidArgumentException('Tenant InHire inválido.');
            }
            return [$tenant];
        }

        $tenants = self::DEFAULT_TENANTS;

        // Mantém descoberta retrocompatível pelos nomes das fontes antigas
        // (inhire-{tenant}), mesmo quando a URL de candidatura é externa.
        $legacySources = Vacancy::query()
            ->where('source', 'like', 'inhire-%')
            ->pluck('source');

        foreach ($legacySources as $sourceName) {
            $tenants[] = substr((string) $sourceName, strlen('inhire-'));
        }

        // Reaproveita tenants já conhecidos pelos links das vagas importadas.
        $vacancyUrls = Vacancy::query()
            ->where('application_url', 'like', '%.inhire.app%')
            ->pluck('application_url');

        foreach ($vacancyUrls as $url) {
            $tenants = array_merge($tenants, $this->extractTenants((string) $url));
        }

        // Publicações do LinkedIn podem revelar empresas InHire ainda não
        // cadastradas no portal, inclusive links encontrados nos comentários.
        $candidates = LinkedInPostCandidate::query()
            ->where(function ($query) {
                $query->where('post_text', 'like', '%.inhire.app%')
                    ->orWhere('post_url', 'like', '%.inhire.app%')
                    ->orWhereRaw('CAST(embedded_links AS TEXT) LIKE ?', ['%inhire.app%'])
                    ->orWhereRaw('CAST(comments AS TEXT) LIKE ?', ['%inhire.app%']);
            })
            ->get(['post_text', 'post_url', 'embedded_links', 'comments']);

        foreach ($candidates as $candidate) {
            $texts = [
                (string) $candidate->post_text,
                (string) $candidate->post_url,
                json_encode($candidate->embedded_links, JSON_UNESCAPED_SLASHES) ?: '',
                json_encode($candidate->comments, JSON_UNESCAPED_SLASHES) ?: '',
            ];

            foreach ($texts as $text) {
                $tenants = array_merge($tenants, $this->extractTenants($text));
            }
        }

        $tenants = array_map(
            static fn ($tenant) => strtolower(trim((string) $tenant)),
            $tenants
        );

        return array_values(array_unique(array_filter(
            $tenants,
            static fn ($tenant) => preg_match('/^[a-z0-9][a-z0-9-]{1,62}$/', $tenant)
                && !in_array($tenant, self::EXCLUDED_TENANTS, true)
        )));
    }

    private function extractTenants(string $text): array
    {
        preg_match_all(
            '/(?:https?:\/\/)?(?:www\.)?([a-z0-9][a-z0-9-]{1,62})\.inhire\.app\b/i',
            $text,
            $matches
        );

        return array_map('strtolower', $matches[1] ?? []);
    }

    private function notExpired($query): void
    {
        $query->whereNull('availability_status')
            ->orWhere('availability_status', '<>', 'expired');
    }

    private function knownJobIdsByTenant(array $tenants): array
    {
        $known = array_fill_keys($tenants, []);

        // Duas leituras compartilhadas substituem duas consultas por tenant.
        //
        // Vagas `expired` NÃO contam como conhecidas: a InHire só lista vagas
        // ainda publicadas, então uma vaga encerrada aqui que continua na lista
        // da empresa precisa ser baixada de novo para o importador reativá-la.
        // Se ficassem "conhecidas", seriam puladas para sempre e uma expiração
        // indevida seria permanente.
        $legacyRows = Vacancy::query()
            ->whereIn('source', array_map(
                static fn ($tenant) => 'inhire-' . $tenant,
                $tenants
            ))
            ->where(fn ($query) => $this->notExpired($query))
            ->get(['source', 'external_id']);

        foreach ($legacyRows as $row) {
            $tenant = substr((string) $row->source, strlen('inhire-'));
            if (isset($known[$tenant])) {
                $known[$tenant][] = (string) $row->external_id;
            }
        }

        $globalIds = Vacancy::query()
            ->where('source', $this->name())
            ->where(fn ($query) => $this->notExpired($query))
            ->pluck('external_id');

        foreach ($globalIds as $externalId) {
            $externalId = (string) $externalId;
            $separator = strpos($externalId, ':');
            if ($separator === false) {
                continue;
            }

            $tenant = substr($externalId, 0, $separator);
            $jobId = substr($externalId, $separator + 1);

            if (isset($known[$tenant])) {
                $known[$tenant][] = $jobId;
            }
        }

        // Vagas já descartadas (e ainda dentro da validade) também não são baixadas.
        foreach ($this->ignoredRegistry?->ignoredExternalIds($this->name()) ?? [] as $externalId) {
            $separator = strpos($externalId, ':');
            if ($separator === false) {
                continue;
            }

            $tenant = substr($externalId, 0, $separator);
            if (isset($known[$tenant])) {
                $known[$tenant][] = substr($externalId, $separator + 1);
            }
        }

        foreach ($known as $tenant => $ids) {
            $known[$tenant] = array_values(array_unique($ids));
        }

        return $known;
    }
}
