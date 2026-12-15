<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WorkspaceMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_that_ran_the_user_based_schema_is_converted(): void
    {
        foreach (['integration_logs', 'integration_items', 'integration_boards', 'integration_connections', 'job_applications'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::create('job_applications', function ($table): void {
            $table->id();
            $table->foreignId('user_id');
        });

        (require database_path('migrations/2026_12_15_000001_convert_application_tables_to_workspaces.php'))->up();

        foreach (['job_applications', 'integration_connections', 'integration_logs'] as $table) {
            $this->assertTrue(Schema::hasColumn($table, 'workspace_id'), $table);
            $this->assertFalse(Schema::hasColumn($table, 'user_id'), $table);
        }
        $this->assertTrue(Schema::hasTable('integration_items'));
    }

    public function test_it_does_nothing_on_a_current_schema(): void
    {
        (require database_path('migrations/2026_12_15_000001_convert_application_tables_to_workspaces.php'))->up();

        $this->assertTrue(Schema::hasColumn('job_applications', 'workspace_id'));
    }
}
