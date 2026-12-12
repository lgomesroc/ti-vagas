<?php

namespace Tests\Feature;

use PDO;
use Tests\TestCase;

class DatabasePoolerConfigTest extends TestCase
{
    public function test_pgsql_nao_usa_prepared_statements_nomeados_no_pooler(): void
    {
        if (! extension_loaded('pdo_pgsql')) {
            $this->markTestSkipped('Extensão pdo_pgsql indisponível.');
        }

        $attribute = class_exists(\Pdo\Pgsql::class)
            ? \Pdo\Pgsql::ATTR_DISABLE_PREPARES
            : PDO::PGSQL_ATTR_DISABLE_PREPARES;

        $this->assertTrue(config('database.connections.pgsql.options')[$attribute] ?? false);
    }
}
