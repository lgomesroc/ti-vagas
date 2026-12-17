<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\EluminiEnterSource;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EluminiEnterSourceTest extends TestCase
{
    private const API_BASE_URL = 'https://enter-backend-elumini.herokuapp.com/api';

    private const PORTAL_BASE_URL = 'https://enter.elumini-it.com';

    public function test_it_collects_recent_brazilian_opportunities_from_the_public_enter_api(): void
    {
        $publishedTimestamp = now('UTC')->subDays(15)->timestamp;
        $id = $this->mongoObjectId($publishedTimestamp);
        $listing = $this->brazilianListing($id);

        Http::fake(function ($request) use ($id, $listing) {
            if (str_contains($request->url(), '/opportunity/search/opp?keywords=')) {
                return Http::response([$listing], 200);
            }

            if (str_ends_with($request->url(), '/opportunity/' . $id)) {
                return Http::response($this->opportunityDetails(), 200);
            }

            return Http::response([], 404);
        });

        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('elumini-enter', $sources);
        $this->assertInstanceOf(EluminiEnterSource::class, $sources['elumini-enter']);

        $vacancies = collect($sources['elumini-enter']->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor Backend PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('Elumini', $vacancies[0]['company']);
        $this->assertSame('elumini-enter:' . $id, $vacancies[0]['external_id']);
        $this->assertSame('Rio de Janeiro, RJ, Brasil', $vacancies[0]['location']);
        $this->assertSame('Rio de Janeiro', $vacancies[0]['city']);
        $this->assertSame('RJ', $vacancies[0]['state']);
        $this->assertSame('Presencial', $vacancies[0]['work_model']);
        $this->assertSame('CLT', $vacancies[0]['employment_type']);
        $this->assertSame(
            self::PORTAL_BASE_URL . '/opportunity/' . $id,
            $vacancies[0]['application_url']
        );
        $this->assertSame(
            CarbonImmutable::parse('@' . $publishedTimestamp)->utc()->toIso8601String(),
            $vacancies[0]['original_published_at']
        );
        $this->assertStringContainsString('Laravel', $vacancies[0]['description']);
        $this->assertStringNotContainsString('<p>', $vacancies[0]['description']);

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) => $request->method() === 'GET'
            && $request->url() === self::API_BASE_URL . '/opportunity/' . $id);
    }

    public function test_it_does_not_request_details_for_old_or_foreign_opportunities(): void
    {
        $oldId = $this->mongoObjectId(now('UTC')->subDays(75)->timestamp);
        $foreignId = $this->mongoObjectId(now('UTC')->subDays(8)->timestamp);

        Http::fake([
            self::API_BASE_URL . '/opportunity/search/opp?keywords=' => Http::response([
                $this->brazilianListing($oldId),
                [
                    'id' => $foreignId,
                    'title' => 'Junior Backend Developer',
                    'geolocation' => [[
                        'city' => 'Lisboa',
                        'state' => 'Lisboa',
                        'country' => 'Portugal',
                        'formatted_address' => 'Lisboa, Portugal',
                    ]],
                    'homeOffice' => false,
                    'hybrid' => true,
                ],
            ], 200),
        ]);

        $source = app(VacancySourceFactory::class)->all()['elumini-enter'];

        $this->assertSame([], collect($source->fetch())->all());

        Http::assertSentCount(1);
        Http::assertNotSent(fn ($request) => str_contains(
            $request->url(),
            '/opportunity/' . $oldId
        ));
        Http::assertNotSent(fn ($request) => str_contains(
            $request->url(),
            '/opportunity/' . $foreignId
        ));
    }

    public function test_it_does_not_import_a_remote_opportunity_without_brazil_scope(): void
    {
        $id = $this->mongoObjectId(now('UTC')->subDays(5)->timestamp);
        $listing = [
            'id' => $id,
            'title' => 'Remote Backend Developer',
            'geolocation' => [],
            'homeOffice' => true,
            'hybrid' => false,
        ];
        $details = [
            '_id' => $id,
            'titulo' => 'Remote Backend Developer',
            'detalhes' => '<p>Modelo de trabalho: Remoto</p><p>Join our global engineering team.</p>',
            'mosaico' => [
                'escolhidas' => [[
                    'detalhe' => ['nome' => 'Remoto', 'classif' => 'criterios'],
                ]],
            ],
        ];

        Http::fake(function ($request) use ($id, $listing, $details) {
            if (str_contains($request->url(), '/opportunity/search/opp?keywords=')) {
                return Http::response([$listing], 200);
            }

            if (str_ends_with($request->url(), '/opportunity/' . $id)) {
                return Http::response($details, 200);
            }

            return Http::response([], 404);
        });

        $source = app(VacancySourceFactory::class)->all()['elumini-enter'];

        $this->assertSame([], collect($source->fetch())->all());
        Http::assertSentCount(2);
    }

    private function brazilianListing(string $id): array
    {
        return [
            'id' => $id,
            'title' => 'Desenvolvedor Backend PHP Júnior',
            'geolocation' => [[
                'city' => 'Rio de Janeiro',
                'state' => 'RJ',
                'country' => 'Brasil',
                'formatted_address' => 'Rio de Janeiro - RJ Brasil',
            ]],
            'homeOffice' => false,
            'hybrid' => false,
        ];
    }

    private function opportunityDetails(): array
    {
        return [
            '_id' => 'fixture',
            'titulo' => 'Desenvolvedor Backend PHP Júnior',
            'detalhes' => <<<'HTML'
                <p><strong>Localidade:</strong> Rio de Janeiro – RJ<br>
                <strong>Modelo de trabalho:</strong> Presencial</p>
                <p>Atuação no desenvolvimento e manutenção de aplicações web com PHP e Laravel.</p>
                <p><strong>Requisitos:</strong></p>
                <ul>
                    <li>Conhecimento de PHP e Laravel.</li>
                    <li>Experiência com APIs REST e bancos relacionais.</li>
                </ul>
                <p>Contratação CLT.</p>
                HTML,
            'mosaico' => [
                'escolhidas' => [
                    ['detalhe' => ['nome' => 'Desenvolvedor Backend PHP Júnior', 'classif' => 'titulo']],
                    ['detalhe' => ['nome' => 'Presencial', 'classif' => 'criterios']],
                ],
            ],
            'idOpportunity' => 'PT00000000',
        ];
    }

    private function mongoObjectId(int $timestamp): string
    {
        return sprintf('%08x', $timestamp) . '0000000000000000';
    }
}
