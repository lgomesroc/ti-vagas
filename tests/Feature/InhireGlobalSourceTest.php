<?php

namespace Tests\Feature;

use App\Sources\InhireGlobalSource;
use Tests\TestCase;

class InhireGlobalSourceTest extends TestCase
{
    public function test_grupo_gcb_is_registered_in_inhire_configuration_and_global_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.grupogcb');

        $this->assertContains('grupogcb', $tenants);
        $this->assertSame('Grupo GCB', $company['name']);
        $this->assertSame('grupogcb', $company['tenant']);
        $this->assertSame('https://grupogcb.inhire.app/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['grupogcb']);
    }

    public function test_sidia_is_registered_in_inhire_configuration_and_global_tenants(): void
    {
        $tenants = (new \\ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.sidia');

        $this->assertContains('sidia', $tenants);
        $this->assertSame('SIDIA Instituto de Ciência e Tecnologia', $company['name']);
        $this->assertSame('sidia', $company['tenant']);
        $this->assertSame('https://sidia.inhire.app/sidia/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['sidia']);
    }

    public function test_it_includes_gabriel_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('gabriel', $tenants);
    }

    public function test_paipe_is_registered_in_inhire_fragment_and_default_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('paipe', $tenants);

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.paipe');

        $this->assertSame('Paipe', $company['name']);
        $this->assertSame('paipe', $company['tenant']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras/paipe/', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['paipe']);
    }

    public function test_it_includes_luby_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('luby', $tenants);
    }

    public function test_it_includes_zallpy_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('zallpy', $tenants);
    }

    public function test_it_includes_iteris_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('iteris', $tenants);
    }

    public function test_it_includes_framework_digital_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('frameworkdigital', $tenants);
    }

    public function test_it_includes_matera_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('matera', $tenants);
    }

    public function test_it_includes_falconi_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('falconicarreiras', $tenants);
    }


    public function test_it_includes_raro_labs_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('raro-labs', $tenants);
    }

    public function test_it_includes_ntconsult_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('ntconsult', $tenants);
    }

    public function test_it_includes_premiersoft_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('premiersoft', $tenants);
    }

    public function test_it_includes_magazineluiza_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('magazineluiza', $tenants);
    }

    public function test_it_includes_estapar_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('estapar', $tenants);
    }

    public function test_it_includes_venturus_ccm_numbers_lwsa_and_lighthouse_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        foreach (['venturus', 'ccmtecnologia', 'numbers', 'lwsa', 'lighthouseit'] as $tenant) {
            $this->assertContains($tenant, $tenants);
        }
    }

    public function test_it_includes_the_five_requested_companies_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        foreach (['monest', 'contabilizei', 'tempest', 'cappta', 'brivia'] as $tenant) {
            $this->assertContains($tenant, $tenants);
        }
    }


    public function test_it_includes_amigo_ctc_ecommit_vinta_and_listo_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        foreach (['amigotech', 'ctctech', 'ecommit', 'vintasoftware', 'listo'] as $tenant) {
            $this->assertContains($tenant, $tenants);
        }
    }


    public function test_it_includes_ligga_imagem_mazzatech_atlantico_and_dot_group_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        foreach (['liggatelecom', 'imagemtecnologia', 'mazzatech', 'atlantico', 'dotgroup'] as $tenant) {
            $this->assertContains($tenant, $tenants);
        }
    }


    public function test_celcoin_luby_gx2_and_csu_digital_are_registered_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        foreach (['celcoin', 'luby', 'gx2', 'csu'] as $tenant) {
            $this->assertContains($tenant, $tenants);
        }

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        foreach (['celcoin', 'luby', 'gx2', 'csu-digital'] as $company) {
            $this->assertArrayHasKey($company, $companies);
            $this->assertSame($companies[$company], $fragment['inhire']['companies'][$company]);
        }

        $this->assertSame('https://carreira.inhire.com.br/carreiras/celcoin/', $companies['celcoin']['url']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras-luby/', $companies['luby']['url']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras-gx2/', $companies['gx2']['url']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras-csu-digital/', $companies['csu-digital']['url']);
    }

    public function test_klavi_digix_and_open_labs_are_registered_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        foreach (['klavi', 'digix', 'openlabs'] as $tenant) {
            $this->assertContains($tenant, $tenants);
        }

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        foreach (['klavi', 'digix', 'openlabs'] as $company) {
            $this->assertArrayHasKey($company, $companies);
            $this->assertSame($companies[$company], $fragment['inhire']['companies'][$company]);
        }

        $this->assertSame('https://carreira.inhire.com.br/carreiras-klavi/', $companies['klavi']['url']);
        $this->assertSame('https://digix.inhire.app/vagas', $companies['digix']['url']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras/openlabs/', $companies['openlabs']['url']);
    }

    public function test_qive_is_registered_in_the_inhire_tenant_list_and_fragment(): void
    {
        $qive = config('vacancy_sources.inhire.companies.qive');

        $this->assertSame('Qive', $qive['name']);
        $this->assertSame('qive', $qive['tenant']);
        $this->assertSame('https://qive.inhire.app', $qive['url']);

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $this->assertSame($qive, $fragment['inhire']['companies']['qive']);
    }

    public function test_movecta_is_registered_in_inhire_config_fragment_and_default_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('movecta', $tenants);

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $this->assertArrayHasKey('movecta', $companies);
        $this->assertSame('Movecta', $companies['movecta']['name']);
        $this->assertSame('movecta', $companies['movecta']['tenant']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras-movecta/', $companies['movecta']['url']);
        $this->assertSame($companies['movecta'], $fragment['inhire']['companies']['movecta']);
    }

    public function test_insider_store_csp_tech_and_quero_passagem_are_registered_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expected = [
            'insiderstore' => [
                'name' => 'Insider Store',
                'url' => 'https://carreira.inhire.com.br/carreiras-insider-store/',
            ],
            'csptech' => [
                'name' => 'CSP Tech',
                'url' => 'https://csptech.inhire.app/vagas',
            ],
            'queropassagem' => [
                'name' => 'Quero Passagem',
                'url' => 'https://carreira.inhire.com.br/carreiras/queropassagem/',
            ],
        ];

        foreach ($expected as $tenant => $company) {
            $this->assertContains($tenant, $tenants);
            $this->assertArrayHasKey($tenant, $companies);
            $this->assertSame($company['name'], $companies[$tenant]['name']);
            $this->assertSame($tenant, $companies[$tenant]['tenant']);
            $this->assertSame($company['url'], $companies[$tenant]['url']);
            $this->assertSame($companies[$tenant], $fragment['inhire']['companies'][$tenant]);
        }
    }

    public function test_pm3_and_unitech_are_registered_in_inhire_config_and_fragment(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('pm3', $tenants);
        $this->assertContains('unitech', $tenants);

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        foreach (['pm3', 'unitech'] as $company) {
            $this->assertArrayHasKey($company, $companies);
            $this->assertSame($companies[$company], $fragment['inhire']['companies'][$company]);
        }

        $this->assertSame('https://carreira.inhire.com.br/carreiras/pm3/', $companies['pm3']['url']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras/unitech/', $companies['unitech']['url']);
    }

 
    public function test_amcom_osbr_weme_and_orangefox_are_registered_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expectedUrls = [
            'amcom' => 'https://carreira.inhire.com.br/carreiras-amcom/',
            'osbr' => 'https://carreira.inhire.com.br/carreiras/osbr/',
            'weme' => 'https://carreira.inhire.com.br/carreiras-weme/',
            'orangefox' => 'https://carreira.inhire.com.br/carreiras/orangefox/',
        ];

        foreach ($expectedUrls as $company => $url) {
            $this->assertContains($company, $tenants);
            $this->assertArrayHasKey($company, $companies);
            $this->assertSame($url, $companies[$company]['url']);
            $this->assertSame($companies[$company], $fragment['inhire']['companies'][$company]);
            $this->assertSame($company, $companies[$company]['tenant']);
        }
    }

    public function test_dati_lampp_it_rock_encantech_certta_and_hubla_are_registered_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expectedUrls = [
            'dati' => 'https://carreira.inhire.com.br/carreiras/dati/',
            'lampp-it' => 'https://carreira.inhire.com.br/carreiras-lampp-it/',
            'rockencantech' => 'https://carreira.inhire.com.br/carreiras/rockencantech/',
            'certta' => 'https://carreira.inhire.com.br/carreiras/certta/',
            'hubla' => 'https://carreira.inhire.com.br/carreiras/hubla/',
        ];

        foreach ($expectedUrls as $company => $url) {
            $this->assertContains($company, $tenants);
            $this->assertArrayHasKey($company, $companies);
            $this->assertSame($url, $companies[$company]['url']);
            $this->assertSame($companies[$company], $fragment['inhire']['companies'][$company]);
            $this->assertSame($company, $companies[$company]['tenant']);
        }
    }


    public function test_sek_elevor_meliuz_supercomm_and_vericode_are_registered_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expectedUrls = [
            'sek' => 'https://carreira.inhire.com.br/carreiras/sek/',
            'elevor' => 'https://carreira.inhire.com.br/carreiras/elevor/',
            'meliuz' => 'https://carreira.inhire.com.br/carreiras/meliuz/',
            'supercomm' => 'https://carreira.inhire.com.br/carreiras/supercomm/',
            'vericode' => 'https://carreira.inhire.com.br/carreiras/vericode/',
        ];

        foreach ($expectedUrls as $company => $url) {
            $this->assertContains($company, $tenants);
            $this->assertArrayHasKey($company, $companies);
            $this->assertSame($url, $companies[$company]['url']);
            $this->assertSame($companies[$company], $fragment['inhire']['companies'][$company]);
            $this->assertSame($company, $companies[$company]['tenant']);
        }
    }


    public function test_equanimus_is_registered_in_inhire_configuration_and_global_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.equanimus');

        $this->assertContains('equanimus', $tenants);
        $this->assertSame('Equanimus', $company['name']);
        $this->assertSame('equanimus', $company['tenant']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras/equanimus/', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['equanimus']);
    }


    public function test_byx_nomad_sow_it_talent_and_px_center_are_registered_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expected = [
            'byx' => [
                'name' => 'byx',
                'url' => 'https://byx.inhire.app',
            ],
            'nomad' => [
                'name' => 'Nomad',
                'url' => 'https://carreira.inhire.com.br/carreiras/nomad/',
            ],
            'sowittalent' => [
                'name' => 'SOW IT Talent',
                'url' => 'https://carreira.inhire.com.br/carreiras/sowittalent/',
            ],
            'pxcenter' => [
                'name' => 'PX.Center',
                'url' => 'https://carreira.inhire.com.br/carreiras/pxcenter/',
            ],
        ];

        foreach ($expected as $tenant => $company) {
            $this->assertContains($tenant, $tenants);
            $this->assertArrayHasKey($tenant, $companies);
            $this->assertSame($company['name'], $companies[$tenant]['name']);
            $this->assertSame($tenant, $companies[$tenant]['tenant']);
            $this->assertSame($company['url'], $companies[$tenant]['url']);
            $this->assertSame($companies[$tenant], $fragment['inhire']['companies'][$tenant]);
        }
    }


    public function test_essence_it_is_registered_in_inhire_config_fragment_and_default_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.essenceit');

        $this->assertContains('essenceit', $tenants);
        $this->assertSame('Essence IT', $company['name']);
        $this->assertSame('essenceit', $company['tenant']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras/essenceit/', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['essenceit']);
    }

    public function test_cobli_is_registered_in_inhire_config_fragment_and_default_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.cobli');

        $this->assertContains('cobli', $tenants);
        $this->assertSame('Cobli', $company['name']);
        $this->assertSame('cobli', $company['tenant']);
        $this->assertSame('https://cobli.inhire.app/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['cobli']);
    }
    
    public function test_involves_and_mercado_bitcoin_are_registered_in_inhire_config_and_global_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expected = [
            'involves' => [
                'name' => 'Involves',
                'url' => 'https://carreira.inhire.com.br/carreiras/involves/',
            ],
            'mb' => [
                'name' => 'Mercado Bitcoin',
                'url' => 'https://carreira.inhire.com.br/carreiras/mercado-bitcoin/',
            ],
        ];

        foreach ($expected as $tenant => $company) {
            $this->assertContains($tenant, $tenants);
            $this->assertArrayHasKey($tenant, $companies);
            $this->assertSame($company['name'], $companies[$tenant]['name']);
            $this->assertSame($tenant, $companies[$tenant]['tenant']);
            $this->assertSame($company['url'], $companies[$tenant]['url']);
            $this->assertSame($companies[$tenant], $fragment['inhire']['companies'][$tenant]);
        }
    }

    public function test_it_registers_2future_aiko_alloyal_and_appmax_in_inhire(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expected = [
            '2future' => [
                'name' => '2Future',
                'url' => 'https://2future.inhire.app/vagas',
            ],
            'aiko' => [
                'name' => 'Aiko',
                'url' => 'https://aiko.inhire.app/vagas',
            ],
            'alloyal' => [
                'name' => 'Alloyal',
                'url' => 'https://alloyal.inhire.app/vagas',
            ],
            'appmax' => [
                'name' => 'Appmax',
                'url' => 'https://appmax.inhire.app/vagas',
            ],
        ];

        foreach ($expected as $tenant => $company) {
            $this->assertContains($tenant, $tenants);
            $this->assertArrayHasKey($tenant, $companies);
            $this->assertSame($company['name'], $companies[$tenant]['name']);
            $this->assertSame($tenant, $companies[$tenant]['tenant']);
            $this->assertSame($company['url'], $companies[$tenant]['url']);
            $this->assertSame($companies[$tenant], $fragment['inhire']['companies'][$tenant]);
        }
    }


    public function test_elogroup_is_registered_in_inhire_config_and_global_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.elogroup');

        $this->assertContains('elogroup', $tenants);
        $this->assertSame('EloGroup', $company['name']);
        $this->assertSame('elogroup', $company['tenant']);
        $this->assertSame('https://elogroup.inhire.app/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['elogroup']);
    }
    public function test_banco_pine_is_registered_in_inhire_config_and_fragment(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.bancopine');

        $this->assertContains('bancopine', $tenants);
        $this->assertSame('Banco Pine', $company['name']);
        $this->assertSame('bancopine', $company['tenant']);
        $this->assertSame('https://carreira.inhire.com.br/carreiras/bancopine/', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['bancopine']);
    }

    public function test_trillia_is_registered_in_inhire_config_and_global_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.trillia');

        $this->assertContains('neoway', $tenants);
        $this->assertSame('Trillia', $company['name']);
        $this->assertSame('neoway', $company['tenant']);
        $this->assertSame('https://neoway.inhire.app/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['trillia']);
    }

    public function test_alelo_is_registered_in_inhire_config_and_default_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();
        $company = config('vacancy_sources.inhire.companies.alelo');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';

        $this->assertContains('alelo', $tenants);
        $this->assertSame('Alelo', $company['name']);
        $this->assertSame('alelo', $company['tenant']);
        $this->assertSame('https://alelo.inhire.app/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['alelo']);
    }


    public function test_opentech_is_registered_in_the_official_inhire_portal(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.opentech');

        $this->assertContains('opentech', $tenants);
        $this->assertSame('Opentech', $company['name']);
        $this->assertSame('opentech', $company['tenant']);
        $this->assertSame('https://nstech.inhire.app/opentech/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['opentech']);
    }

    public function test_grupo_protege_is_registered_in_inhire_configuration_and_global_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $company = config('vacancy_sources.inhire.companies.grupo-protege');

        $this->assertContains('grupoprotege', $tenants);
        $this->assertSame('Grupo Protege', $company['name']);
        $this->assertSame('grupoprotege', $company['tenant']);
        $this->assertSame('https://grupoprotege.inhire.app/vagas', $company['url']);
        $this->assertSame($company, $fragment['inhire']['companies']['grupo-protege']);
    }


    public function test_mesha_and_ponce_tech_are_registered_in_inhire_configuration_and_global_tenants(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/inhire.php';
        $companies = config('vacancy_sources.inhire.companies');

        $expected = [
            'mesha' => [
                'name' => 'Mesha',
                'url' => 'https://carreira.inhire.com.br/carreiras/mesha/',
            ],
            'poncetech' => [
                'name' => 'Ponce Tech',
                'url' => 'https://poncetech.inhire.app/vagas',
            ],
        ];

        foreach ($expected as $tenant => $company) {
            $this->assertContains($tenant, $tenants);
            $this->assertArrayHasKey($tenant, $companies);
            $this->assertSame($company['name'], $companies[$tenant]['name']);
            $this->assertSame($tenant, $companies[$tenant]['tenant']);
            $this->assertSame($company['url'], $companies[$tenant]['url']);
            $this->assertSame($companies[$tenant], $fragment['inhire']['companies'][$tenant]);
        }
    }

}
