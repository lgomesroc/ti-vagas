<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class VacancySourceConfigFragmentsTest extends TestCase
{
    public function test_preparatory_fragments_match_the_legacy_configuration_exactly(): void
    {
        $root = dirname(__DIR__, 2);
        $legacy = require $root . '/config/vacancy_sources.php';
        $fragmentPaths = glob($root . '/config/vacancy_source_fragments/*.php');

        $this->assertIsArray($legacy);
        $this->assertIsArray($fragmentPaths);
        $this->assertCount(count($legacy), $fragmentPaths, 'Deve existir um fragmento para cada chave de primeiro nível.');

        $fragments = [];

        foreach ($fragmentPaths as $path) {
            $fragment = require $path;
            $this->assertIsArray($fragment, basename($path) . ' deve retornar um array.');
            $this->assertCount(1, $fragment, basename($path) . ' deve conter exatamente uma chave de primeiro nível.');

            $key = array_key_first($fragment);
            $this->assertArrayHasKey($key, $legacy, 'Chave inesperada no fragmento ' . basename($path) . '.');
            $this->assertArrayNotHasKey($key, $fragments, 'Chave duplicada entre os fragmentos: ' . $key . '.');

            $fragments[$key] = $fragment[$key];
        }

        $legacyKeys = array_keys($legacy);
        $fragmentKeys = array_keys($fragments);
        sort($legacyKeys);
        sort($fragmentKeys);

        $this->assertSame($legacyKeys, $fragmentKeys, 'Os fragmentos devem representar todas as chaves do arquivo original.');

        foreach ($legacy as $key => $configuration) {
            $this->assertSame(
                $configuration,
                $fragments[$key],
                'O conteúdo do fragmento "' . $key . '" diverge de config/vacancy_sources.php.'
            );
        }
    }
}
