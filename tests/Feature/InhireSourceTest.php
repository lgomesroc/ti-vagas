<?php

namespace Tests\Feature;

use App\Sources\InhireSource;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InhireSourceTest extends TestCase
{
    public function test_it_extracts_geographic_fields_from_structured_data(): void
    {
        $this->mockInhire([
            'location' => [
                'city' => 'Florianópolis',
                'state' => 'Santa Catarina',
                'stateCode' => 'SC',
                'country' => 'Brasil',
                'countryCode' => 'BR',
                'latitude' => -27.5954,
                'longitude' => -48.5480,
            ],
        ]);

        $vacancies = iterator_to_array($this->makeSource()->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('empresa-teste:12345', $vacancies[0]['external_id']);

        $vacancy = $vacancies[0];

        $this->assertSame('Florianópolis', $vacancy['city']);
        $this->assertSame('Santa Catarina', $vacancy['state']);
        $this->assertSame('SC', $vacancy['state_code']);
        $this->assertSame('Brasil', $vacancy['country']);
        $this->assertSame('BR', $vacancy['country_code']);
        $this->assertEquals(-27.5954, $vacancy['latitude']);
        $this->assertEquals(-48.5480, $vacancy['longitude']);
    }

    public function test_it_does_not_infer_city_or_state_from_location_text(): void
    {
        $this->mockInhire([
            'location' => 'Niterói, RJ, Brasil',
        ]);

        $vacancies = iterator_to_array($this->makeSource()->fetch());

        $this->assertCount(1, $vacancies);

        $vacancy = $vacancies[0];

        $this->assertNull($vacancy['city']);
        $this->assertNull($vacancy['state']);
        $this->assertNull($vacancy['state_code']);
        $this->assertNull($vacancy['country']);
        $this->assertNull($vacancy['country_code']);
        $this->assertNull($vacancy['latitude']);
        $this->assertNull($vacancy['longitude']);

        $this->assertSame(
            'Niterói, RJ, Brasil',
            $vacancy['location']
        );
    }

    public function test_it_preserves_brazil_wide_remote_vacancies(): void
    {
        $this->mockInhire([
            'location' => 'BR',
            'workplaceType' => 'remote',
        ]);

        $vacancies = iterator_to_array($this->makeSource()->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Brasil', $vacancies[0]['location']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
    }

    public function test_it_excludes_data_and_bi_roles(): void
    {
        $this->mockInhire([
            'displayName' => 'Analista de Dados Júnior',
            'description' => 'Atuação com BI, relatórios e indicadores.',
        ]);

        $vacancies = iterator_to_array($this->makeSource()->fetch());

        $this->assertSame([], $vacancies);
    }

    public function test_it_sends_the_configured_tenant_header_to_both_public_endpoints(): void
    {
        $this->mockInhire();

        iterator_to_array($this->makeSource()->fetch());

        Http::assertSent(fn (Request $request) =>
            $request->url() === 'https://api.inhire.app/job-posts/public/pages'
            && $request->hasHeader('X-Tenant', 'empresa-teste')
            && $request->hasHeader('X-Inhire-Client', 'web-inhire')
        );

        Http::assertSent(fn (Request $request) =>
            $request->url() === 'https://api.inhire.app/job-posts/public/pages/12345'
            && $request->hasHeader('X-Tenant', 'empresa-teste')
            && $request->hasHeader('X-Inhire-Client', 'web-inhire')
        );
    }

    public function test_it_does_not_fetch_details_for_already_known_job_ids(): void
    {
        Http::fake([
            'api.inhire.app/job-posts/public/pages' => Http::response([
                'jobsPage' => [[
                    'jobId' => '12345',
                    'status' => 'published',
                    'displayName' => 'Desenvolvedor de Software Junior',
                ]],
            ], 200),
        ]);

        $source = new InhireSource(
            tenant: 'empresa-teste',
            companyName: 'Empresa Teste',
            maxJobs: 10,
            knownJobIds: ['12345'],
        );

        $this->assertSame([], iterator_to_array($source->fetch()));

        Http::assertSentCount(1);
    }

    public function test_it_registers_skopia_digital_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Skopia Digital',
            'tenant' => 'skopia-digital',
            'url' => 'https://carreira.inhire.com.br/carreiras/skopia-digital/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['skopia-digital']);
        $this->assertSame($expected, $fragment['inhire']['companies']['skopia-digital']);
    }

    public function test_it_registers_mjv_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'MJV Technology & Innovation',
            'tenant' => 'mjv',
            'url' => 'https://mjv.inhire.app/vagas',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['mjv']);
        $this->assertSame($expected, $fragment['inhire']['companies']['mjv']);
    }

    public function test_it_registers_prime_control_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Prime Control',
            'tenant' => 'primecontrol',
            'url' => 'https://carreira.inhire.com.br/carreiras/primecontrol',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['primecontrol']);
        $this->assertSame($expected, $fragment['inhire']['companies']['primecontrol']);
    }

    public function test_it_registers_tqi_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'TQI',
            'tenant' => 'tqi',
            'url' => 'https://tqi.inhire.app/vagas',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['tqi']);
        $this->assertSame($expected, $fragment['inhire']['companies']['tqi']);
    }

    public function test_it_registers_zallpy_digital_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Zallpy Digital',
            'tenant' => 'zallpy',
            'url' => 'https://carreira.inhire.com.br/carreiras-zallpy/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['zallpy']);
        $this->assertSame($expected, $fragment['inhire']['companies']['zallpy']);
    }

    public function test_it_registers_db1_group_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'DB1 Group',
            'tenant' => 'db1',
            'url' => 'https://carreira.inhire.com.br/carreiras/db1/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['db1']);
        $this->assertSame($expected, $fragment['inhire']['companies']['db1']);
    }

    public function test_it_registers_brasoftware_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Brasoftware',
            'tenant' => 'brasoftware',
            'url' => 'https://carreira.inhire.com.br/carreiras/brasoftware/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['brasoftware']);
        $this->assertSame($expected, $fragment['inhire']['companies']['brasoftware']);
    }

    public function test_it_registers_azos_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Azos',
            'tenant' => 'azos',
            'url' => 'https://carreira.inhire.com.br/carreiras-azos/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['azos']);
        $this->assertSame($expected, $fragment['inhire']['companies']['azos']);
    }

    public function test_it_registers_outsera_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Outsera',
            'tenant' => 'outsera',
            'url' => 'https://carreira.inhire.com.br/carreiras/outsera/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['outsera']);
        $this->assertSame($expected, $fragment['inhire']['companies']['outsera']);
    }

    public function test_it_registers_venturus_ccm_numbers_lwsa_and_lighthouse_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'venturus' => [
                'name' => 'Venturus',
                'tenant' => 'venturus',
                'url' => 'https://carreira.inhire.com.br/carreira-venturus/',
            ],
            'ccmtecnologia' => [
                'name' => 'CCM Tecnologia',
                'tenant' => 'ccmtecnologia',
                'url' => 'https://carreira.inhire.com.br/carreiras/ccmtecnologia/',
            ],
            'numbers' => [
                'name' => '[N]umbers',
                'tenant' => 'numbers',
                'url' => 'https://carreira.inhire.com.br/carreiras/carreiras-numbers/',
            ],
            'lwsa' => [
                'name' => 'LWSA',
                'tenant' => 'lwsa',
                'url' => 'https://carreira.inhire.com.br/carreiras/lwsa/',
            ],
            'lighthouseit' => [
                'name' => 'Lighthouse IT',
                'tenant' => 'lighthouseit',
                'url' => 'https://carreira.inhire.com.br/carreiras-lighthouseit/',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }

    public function test_it_registers_the_five_requested_companies_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'monest' => [
                'name' => 'Monest',
                'tenant' => 'monest',
                'url' => 'https://carreira.inhire.com.br/carreiras/monest/',
            ],
            'contabilizei' => [
                'name' => 'Contabilizei',
                'tenant' => 'contabilizei',
                'url' => 'https://carreira.inhire.com.br/carreiras/contabilizei/',
            ],
            'tempest' => [
                'name' => 'Tempest Security Intelligence',
                'tenant' => 'tempest',
                'url' => 'https://carreira.inhire.com.br/carreiras/tempest/',
            ],
            'cappta' => [
                'name' => 'Cappta',
                'tenant' => 'cappta',
                'url' => 'https://carreira.inhire.com.br/carreiras/cappta/',
            ],
            'brivia' => [
                'name' => 'Brivia',
                'tenant' => 'brivia',
                'url' => 'https://carreira.inhire.com.br/carreiras/brivia/',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }

    private function makeSource(): InhireSource
    {
        return new InhireSource(
            tenant: 'empresa-teste',
            companyName: 'Empresa Teste',
            maxJobs: 10,
        );
    }

    private function mockInhire(array $overrides = []): void
    {
        $job = [
            'jobId' => '12345',
            'status' => 'published',
            'displayName' => 'Desenvolvedor de Software Junior',
            'location' => 'Brasil',
            'workplaceType' => 'remote',
            'publishedAt' => '2026-11-01T10:00:00Z',
        ];

        $details = array_replace([
            'jobId' => '12345',
            'displayName' => 'Desenvolvedor de Software Junior',
            'description' => 'Desenvolvimento de aplicações e sistemas.',
            'location' => 'Brasil',
            'workplaceType' => 'remote',
            'publishedAt' => '2026-11-01T10:00:00Z',
            'contractType' => 'CLT',
        ], $overrides);

        Http::fake([
            'api.inhire.app/job-posts/public/pages' => Http::response([
                'jobsPage' => [$job],
            ], 200),

            'api.inhire.app/job-posts/public/pages/12345' => Http::response(
                $details,
                200
            ),
        ]);
    }

    public function test_it_registers_amigo_ctc_ecommit_vinta_and_listo_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'amigotech' => [
                'name' => 'Amigo Tech',
                'tenant' => 'amigotech',
                'url' => 'https://carreira.inhire.com.br/carreiras/amigotech/',
            ],
            'ctctech' => [
                'name' => 'CTC Tech',
                'tenant' => 'ctctech',
                'url' => 'https://carreira.inhire.com.br/carreiras/ctctech/',
            ],
            'ecommit' => [
                'name' => 'EcommIT',
                'tenant' => 'ecommit',
                'url' => 'https://carreira.inhire.com.br/carreiras/ecommit/',
            ],
            'vintasoftware' => [
                'name' => 'Vinta Software',
                'tenant' => 'vintasoftware',
                'url' => 'https://carreira.inhire.com.br/carreiras-vintasoftware/',
            ],
            'listo' => [
                'name' => 'Listo',
                'tenant' => 'listo',
                'url' => 'https://carreira.inhire.com.br/carreiras-listo/',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }


    public function test_it_registers_ligga_imagem_mazzatech_atlantico_and_dot_group_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'liggatelecom' => [
                'name' => 'Ligga Telecom',
                'tenant' => 'liggatelecom',
                'url' => 'https://carreira.inhire.com.br/carreiras/liggatelecom',
            ],
            'imagemtecnologia' => [
                'name' => 'Imagem Tecnologia',
                'tenant' => 'imagemtecnologia',
                'url' => 'https://carreira.inhire.com.br/carreiras/imagemtecnologia/',
            ],
            'mazzatech' => [
                'name' => 'Mazzatech',
                'tenant' => 'mazzatech',
                'url' => 'https://carreira.inhire.com.br/carreiras-mazzatech/',
            ],
            'atlantico' => [
                'name' => 'Instituto Atlântico',
                'tenant' => 'atlantico',
                'url' => 'https://carreira.inhire.com.br/carreiras/atlantico/',
            ],
            'dotgroup' => [
                'name' => 'DOT Group',
                'tenant' => 'dotgroup',
                'url' => 'https://dotgroup.inhire.app/vagas',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }


    public function test_it_registers_autopass_auvo_tecnologia_and_bankme_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'autopass' => [
                'name' => 'Autopass',
                'tenant' => 'autopass',
                'url' => 'https://carreira.inhire.com.br/carreiras/autopass/',
            ],
            'auvo-tecnologia' => [
                'name' => 'Auvo Tecnologia',
                'tenant' => 'auvo-tecnologia',
                'url' => 'https://carreira.inhire.com.br/carreiras-auvo-tecnologia/',
            ],
            'bankme' => [
                'name' => 'Bankme',
                'tenant' => 'bankme',
                'url' => 'https://bankme.inhire.app/vagas/',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }


    public function test_it_registers_carbigdata_cielo_cinga_and_cactus_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'carbigdata' => [
                'name' => 'Carbigdata',
                'tenant' => 'carbigdata',
                'url' => 'https://carbigdata.inhire.app/vagas',
            ],
            'cielo' => [
                'name' => 'Cielo',
                'tenant' => 'cielo',
                'url' => 'https://cielo.inhire.app/vagas',
            ],
            'cinga' => [
                'name' => 'Cinga Tech',
                'tenant' => 'cinga',
                'url' => 'https://cinga.inhire.app/vagas',
            ],
            'cactus' => [
                'name' => 'Cactus Gaming',
                'tenant' => 'cactus',
                'url' => 'https://cactus.inhire.app/vagas',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }

    public function test_it_registers_ecore_eclipseworks_eveo_and_exati_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'ecore' => [
                'name' => 'e-Core',
                'tenant' => 'ecore',
                'url' => 'https://ecore.inhire.app/vagas',
            ],
            'eclipseworks' => [
                'name' => 'Eclipseworks',
                'tenant' => 'eclipseworks',
                'url' => 'https://eclipseworks.inhire.app/vagas',
            ],
            'eveo' => [
                'name' => 'EVEO',
                'tenant' => 'eveo',
                'url' => 'https://eveo.inhire.app/vagas',
            ],
            'exati' => [
                'name' => 'Exati',
                'tenant' => 'exati',
                'url' => 'https://exati.inhire.app/vagas',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }


    public function test_it_registers_facilitapay_farmtech_fintalk_foxbit_and_genyo_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'facilitapay' => [
                'name' => 'FacilitaPay',
                'tenant' => 'facilitapay',
                'url' => 'https://facilitapay.inhire.app/vagas',
            ],
            'farmtech' => [
                'name' => 'Farmtech',
                'tenant' => 'farmtech',
                'url' => 'https://farmtech.inhire.app/vagas',
            ],
            'fintalk' => [
                'name' => 'Fintalk',
                'tenant' => 'fintalk',
                'url' => 'https://fintalk.inhire.app/vagas',
            ],
            'foxbit' => [
                'name' => 'Foxbit',
                'tenant' => 'foxbit',
                'url' => 'https://foxbit.inhire.app/vagas',
            ],
            'genyo' => [
                'name' => 'Genyo',
                'tenant' => 'genyo',
                'url' => 'https://genyo.inhire.app/vagas',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }

    public function test_it_registers_icon_solutions_ipnet_isystems_and_iventis_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'icon-solutions' => [
                'name' => 'ICON Solutions',
                'tenant' => 'iconit',
                'url' => 'https://carreira.inhire.com.br/carreiras-iconsolutions/',
            ],
            'ipnet' => [
                'name' => 'IPNET by Vivo',
                'tenant' => 'ipnet',
                'url' => 'https://carreira.inhire.com.br/carreiras-ipnet/',
            ],
            'isystems' => [
                'name' => 'iSystems',
                'tenant' => 'isystems',
                'url' => 'https://isystems.inhire.app/vagas',
            ],
            'iventis' => [
                'name' => 'IVENTIS',
                'tenant' => 'iventis',
                'url' => 'https://iventis.inhire.app/vagas',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }

    public function test_it_registers_jeitto_kamino_kanastra_kiwify_and_kstack_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'jeitto' => [
                'name' => 'Jeitto',
                'tenant' => 'jeitto',
                'url' => 'https://jeitto.inhire.app/vagas',
            ],
            'kamino' => [
                'name' => 'Kamino',
                'tenant' => 'kamino',
                'url' => 'https://kamino.inhire.app/vagas',
            ],
            'kanastra' => [
                'name' => 'Kanastra',
                'tenant' => 'kanastra',
                'url' => 'https://kanastra.inhire.app/vagas',
            ],
            'kiwify' => [
                'name' => 'Kiwify',
                'tenant' => 'kiwify',
                'url' => 'https://kiwify.inhire.app/vagas',
            ],
            'kstack' => [
                'name' => 'Kstack',
                'tenant' => 'kstack',
                'url' => 'https://kstack.inhire.app/vagas',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }


    public function test_it_registers_labware_lastlink_lemon_magazord_medway_mk_solutions_and_nuvemshop_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expectedCompanies = [
            'labware' => [
                'name' => 'LabWare',
                'tenant' => 'labware',
                'url' => 'https://carreira.inhire.com.br/carreiras/labware/',
            ],
            'lastlink' => [
                'name' => 'Lastlink',
                'tenant' => 'lastlink',
                'url' => 'https://carreira.inhire.com.br/carreiras/lastlink/',
            ],
            'lemon-energia' => [
                'name' => 'Lemon Energia',
                'tenant' => 'lemon',
                'url' => 'https://carreira.inhire.com.br/carreiras-lemon/',
            ],
            'magazord' => [
                'name' => 'Magazord',
                'tenant' => 'magazord',
                'url' => 'https://carreira.inhire.com.br/carreiras-magazord/',
            ],
            'medway' => [
                'name' => 'Medway',
                'tenant' => 'medway',
                'url' => 'https://carreira.inhire.com.br/carreiras/medway/',
            ],
            'mksolutions' => [
                'name' => 'MK Solutions',
                'tenant' => 'mksolutions',
                'url' => 'https://mksolutions.inhire.app/vagas',
            ],
            'nuvemshop' => [
                'name' => 'Nuvemshop',
                'tenant' => 'nuvemshop-tiendanube',
                'url' => 'https://nuvemshop-tiendanube.inhire.app/vagas',
            ],
        ];

        foreach ($expectedCompanies as $key => $expected) {
            $this->assertSame($expected, $legacy['inhire']['companies'][$key]);
            $this->assertSame($expected, $fragment['inhire']['companies'][$key]);
        }
    }

    public function test_it_registers_reclame_aqui_in_the_legacy_and_modular_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Reclame AQUI',
            'tenant' => 'reclameaqui',
            'url' => 'https://carreira.inhire.com.br/carreiras/reclameaqui/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['reclameaqui']);
        $this->assertSame($expected, $fragment['inhire']['companies']['reclameaqui']);
    }



    public function test_it_registers_skyone_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'Skyone',
            'tenant' => 'skyone',
            'url' => 'https://skyone.inhire.app/vagas',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['skyone']);
        $this->assertSame($expected, $fragment['inhire']['companies']['skyone']);
    }


    public function test_it_registers_kpmg_in_both_inhire_configurations(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragment = require $root . '/config/vacancy_source_fragments/inhire.php';

        $expected = [
            'name' => 'KPMG',
            'tenant' => 'kpmg',
            'url' => 'https://carreira.inhire.com.br/carreiras/kpmg/',
        ];

        $this->assertSame($expected, $legacy['inhire']['companies']['kpmg']);
        $this->assertSame($expected, $fragment['inhire']['companies']['kpmg']);
    }

}
