<?php

namespace App\Sources;

use App\Contracts\VacancySource;
use App\Services\VacancyLocationFilter;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class EluminiEnterSource implements VacancySource
{
    private const DEFAULT_API_BASE_URL = 'https://enter-backend-elumini.herokuapp.com/api';

    private const DEFAULT_PORTAL_BASE_URL = 'https://enter.elumini-it.com';

    private readonly VacancyLocationFilter $locationFilter;

    public function __construct(
        private readonly string $apiBaseUrl = self::DEFAULT_API_BASE_URL,
        private readonly string $portalBaseUrl = self::DEFAULT_PORTAL_BASE_URL,
        private readonly ?string $caBundle = null,
        private readonly int $maxJobs = 200,
        ?VacancyLocationFilter $locationFilter = null,
    ) {
        $this->locationFilter = $locationFilter ?? new VacancyLocationFilter();
    }

    public function name(): string
    {
        return 'elumini-enter';
    }

    public function fetch(): iterable
    {
        $response = $this->http()->get(
            rtrim($this->apiBaseUrl, '/') . '/opportunity/search/opp',
            ['keywords' => '']
        );

        $response->throw();
        $records = $response->json();

        if (!is_array($records) || !array_is_list($records)) {
            throw new RuntimeException(
                'Resposta inválida recebida da API pública do Enter da Elumini.'
            );
        }

        $vacancies = [];
        $detailRequests = 0;
        $seen = [];

        foreach ($records as $record) {
            if (!is_array($record)) {
                continue;
            }

            $id = trim((string) ($record['id'] ?? $record['_id'] ?? ''));

            if ($id === '' || isset($seen[$id])) {
                continue;
            }

            $seen[$id] = true;

            // O Enter não expõe a data de publicação nos endpoints públicos.
            // Os IDs são ObjectIds MongoDB de 24 caracteres; os primeiros 4 bytes
            // registram o timestamp UTC de criação do registro, usado como proxy
            // conservador para aplicar a janela de 60 dias do TI Vagas.
            $publishedAt = $this->publicationDateFromObjectId($id);

            if ($publishedAt === null) {
                continue;
            }

            $brazilLocation = $this->extractBrazilLocation($record);
            $hasGeolocation = !empty($record['geolocation']);

            // Vagas presenciais/híbridas precisam ter uma localidade brasileira
            // explícita. Para vagas home office sem geolocalização, a descrição
            // completa ainda será validada antes da importação.
            if (
                $brazilLocation === null
                && ($hasGeolocation || ($record['homeOffice'] ?? false) !== true)
            ) {
                continue;
            }

            if ($detailRequests >= $this->maxJobs) {
                break;
            }

            $detailRequests++;

            $detailResponse = $this->http()->get(
                rtrim($this->apiBaseUrl, '/') . '/opportunity/' . rawurlencode($id)
            );

            if (!$detailResponse->successful()) {
                continue;
            }

            $details = $detailResponse->json();

            if (!is_array($details)) {
                continue;
            }

            $vacancy = $this->normalizeOpportunity(
                $record,
                $details,
                $publishedAt,
                $brazilLocation
            );

            if ($vacancy !== null) {
                $vacancies[] = $vacancy;
            }
        }

        return $vacancies;
    }

    private function normalizeOpportunity(
        array $record,
        array $details,
        CarbonImmutable $publishedAt,
        ?array $brazilLocation
    ): ?array {
        $id = trim((string) ($record['id'] ?? $record['_id'] ?? ''));
        $title = trim((string) ($details['titulo'] ?? $record['title'] ?? ''));

        if ($id === '' || $title === '') {
            return null;
        }

        $htmlDescription = trim((string) ($details['detalhes'] ?? ''));

        if ($htmlDescription === '') {
            return null;
        }

        $description = $this->cleanDescription($htmlDescription);

        if ($description === '') {
            return null;
        }

        $location = $brazilLocation !== null
            ? $this->formatBrazilLocation($brazilLocation)
            : null;

        $workModel = $this->normalizeWorkModel(
            $record,
            $details,
            $title,
            $location,
            $description
        );

        if (
            $brazilLocation === null
            && (
                $workModel !== 'Remoto'
                || !$this->mentionsBrazil($description)
            )
        ) {
            return null;
        }

        if ($workModel === 'Remoto') {
            $location = 'Brasil (remoto)';
        }

        if (!$this->locationFilter->isEligibleForCollection(
            $location,
            $title,
            $description,
            $workModel
        )) {
            return null;
        }

        $url = rtrim($this->portalBaseUrl, '/') . '/opportunity/' . rawurlencode($id);

        return [
            'title' => $title,
            'company' => 'Elumini',
            'description' => $description,
            'location' => $location,
            'city' => $workModel === 'Remoto' ? null : ($brazilLocation['city'] ?? null),
            'state' => $workModel === 'Remoto' ? null : ($brazilLocation['state'] ?? null),
            'country' => 'BR',
            'work_model' => $workModel,
            'employment_type' => $this->normalizeEmploymentType($description),
            'salary' => null,
            'application_url' => $url,
            'source_url' => $url,
            'external_id' => 'elumini-enter:' . $id,
            'original_published_at' => $publishedAt->toIso8601String(),
        ];
    }

    private function normalizeWorkModel(
        array $record,
        array $details,
        string $title,
        ?string $location,
        string $description
    ): ?string {
        $labels = [];

        foreach ($details['mosaico']['escolhidas'] ?? [] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $label = trim((string) ($item['detalhe']['nome'] ?? ''));

            if ($label !== '') {
                $labels[] = Str::ascii(mb_strtolower($label));
            }
        }

        foreach ($labels as $label) {
            if (in_array($label, ['presencial', 'on-site', 'onsite'], true)) {
                return 'Presencial';
            }

            if (in_array($label, ['hibrido', 'hybrid'], true)) {
                return 'Híbrido';
            }

            if (in_array($label, ['remoto', 'remote', 'home office', 'homeoffice'], true)) {
                return 'Remoto';
            }
        }

        $plainText = Str::ascii(mb_strtolower($description));

        if (preg_match('/modelo de trabalho\s*:\s*([^\r\n]+)/u', $plainText, $matches)) {
            $model = trim($matches[1]);

            if (str_contains($model, 'hibrid')) {
                return 'Híbrido';
            }

            if (str_contains($model, 'presencial') || str_contains($model, 'on-site')) {
                return 'Presencial';
            }

            if (str_contains($model, 'remoto') || str_contains($model, 'remote') || str_contains($model, 'home office')) {
                return 'Remoto';
            }
        }

        if (($record['hybrid'] ?? false) === true) {
            return 'Híbrido';
        }

        if (($record['homeOffice'] ?? false) === true) {
            return 'Remoto';
        }

        return $this->locationFilter->classifyWorkModel(
            $title,
            $location,
            $description
        );
    }

    private function extractBrazilLocation(array $record): ?array
    {
        foreach ($record['geolocation'] ?? [] as $place) {
            if (!is_array($place)) {
                continue;
            }

            $country = trim((string) ($place['country'] ?? ''));
            $countryCode = '';
            $city = trim((string) ($place['city'] ?? ''));
            $state = trim((string) ($place['state'] ?? ''));

            foreach ($place['address_components'] ?? [] as $component) {
                if (!is_array($component)) {
                    continue;
                }

                $types = $component['types'] ?? [];

                if (in_array('country', $types, true)) {
                    $country = trim((string) ($component['long_name'] ?? $country));
                    $countryCode = strtoupper(trim((string) ($component['short_name'] ?? '')));
                }

                if (in_array('locality', $types, true) && $city === '') {
                    $city = trim((string) ($component['long_name'] ?? ''));
                }

                if (
                    in_array('administrative_area_level_1', $types, true)
                    && $state === ''
                ) {
                    $state = trim((string) ($component['short_name'] ?? $component['long_name'] ?? ''));
                }
            }

            $normalizedCountry = Str::ascii(mb_strtolower($country));

            if (
                $countryCode !== 'BR'
                && !in_array($normalizedCountry, ['brasil', 'brazil'], true)
            ) {
                continue;
            }

            return [
                'city' => $city !== '' ? $city : null,
                'state' => $state !== '' ? $state : null,
            ];
        }

        return null;
    }

    private function formatBrazilLocation(array $location): string
    {
        $parts = array_filter([
            $location['city'] ?? null,
            $location['state'] ?? null,
            'Brasil',
        ], fn ($part) => is_string($part) && trim($part) !== '');

        return implode(', ', $parts);
    }

    private function mentionsBrazil(string $description): bool
    {
        $normalized = Str::ascii(mb_strtolower($description));

        return str_contains($normalized, 'brasil')
            || str_contains($normalized, 'brazil');
    }

    private function normalizeEmploymentType(string $description): ?string
    {
        if (preg_match('/\bCLT\b/i', $description)) {
            return 'CLT';
        }

        if (preg_match('/\bPJ\b/i', $description)) {
            return 'PJ';
        }

        return null;
    }

    private function publicationDateFromObjectId(string $id): ?CarbonImmutable
    {
        if (!preg_match('/^[a-f0-9]{24}$/i', $id)) {
            return null;
        }

        $timestamp = (int) hexdec(substr($id, 0, 8));

        if ($timestamp <= 0) {
            return null;
        }

        $publishedAt = CarbonImmutable::parse('@' . $timestamp)->utc();
        $now = CarbonImmutable::now('UTC');

        if (
            $publishedAt->lt($now->subDays(60))
            || $publishedAt->gt($now->addMinutes(5))
        ) {
            return null;
        }

        return $publishedAt;
    }

    private function cleanDescription(string $html): string
    {
        $html = preg_replace(
            '/<\s*(script|style)\b[^>]*>.*?<\/\s*\1\s*>/is',
            '',
            $html
        ) ?? $html;

        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = preg_replace(
            '/<\s*br\s*\/?>|<\/\s*p\s*>|<\/\s*div\s*>|<\/\s*h[1-6]\s*>/i',
            "\n",
            $html
        ) ?? $html;
        $html = preg_replace('/<\s*li\b[^>]*>/i', "\n- ", $html) ?? $html;

        $text = strip_tags($html);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/ *\n */', "\n", $text) ?? $text;
        $text = preg_replace('/\n{3,}/', "\n\n", $text) ?? $text;

        return trim($text);
    }

    private function http()
    {
        return Http::acceptJson()
            ->timeout(60)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)',
                'Referer' => rtrim($this->portalBaseUrl, '/') . '/',
                'Origin' => rtrim($this->portalBaseUrl, '/'),
            ])
            ->withOptions([
                'verify' => $this->caBundle ?: true,
            ]);
    }
}
