<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class VacancySourceConfigFragmentsTest extends TestCase
{
    private function fragmentPaths(): array
    {
        $paths = glob(dirname(__DIR__, 2) . '/config/vacancy_source_fragments/*.php');

        $this->assertIsArray($paths);
        $this->assertNotEmpty($paths, 'Deve existir ao menos um fragmento de fonte.');

        sort($paths);

        return $paths;
    }

    public function test_each_fragment_defines_exactly_one_source_named_after_its_file(): void
    {
        $seen = [];

        foreach ($this->fragmentPaths() as $path) {
            $fragment = require $path;

            $this->assertIsArray($fragment, basename($path) . ' deve retornar um array.');
            $this->assertCount(1, $fragment, basename($path) . ' deve conter exatamente uma chave de primeiro nível.');

            $key = array_key_first($fragment);

            $this->assertIsString($key, basename($path) . ' deve usar o nome da fonte como chave.');
            $this->assertSame(
                $key . '.php',
                basename($path),
                'O arquivo "' . basename($path) . '" deve se chamar "' . $key . '.php".'
            );
            $this->assertArrayNotHasKey($key, $seen, 'Chave duplicada entre os fragmentos: ' . $key . '.');
            $this->assertIsArray($fragment[$key], 'A configuração da fonte "' . $key . '" deve ser um array.');

            $seen[$key] = true;
        }
    }

    public function test_vacancy_sources_loader_composes_every_fragment_without_changes(): void
    {
        $expected = [];

        foreach ($this->fragmentPaths() as $path) {
            $fragment = require $path;
            $key = array_key_first($fragment);
            $expected[$key] = $fragment[$key];
        }

        $composed = require dirname(__DIR__, 2) . '/config/vacancy_sources.php';

        $this->assertIsArray($composed);

        $expectedKeys = array_keys($expected);
        $composedKeys = array_keys($composed);
        sort($expectedKeys);
        sort($composedKeys);

        $this->assertSame($expectedKeys, $composedKeys, 'O carregador deve expor exatamente as fontes dos fragmentos.');

        foreach ($expected as $key => $configuration) {
            $this->assertSame(
                $configuration,
                $composed[$key],
                'A fonte "' . $key . '" carregada por config/vacancy_sources.php diverge do fragmento.'
            );
        }
    }
}
