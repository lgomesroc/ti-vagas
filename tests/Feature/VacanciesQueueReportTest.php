<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Sources\OwnCareerPageSource;
use Tests\TestCase;

class VacanciesQueueReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_lists_pending_jobs_and_failed_sources(): void
    {
        $queue = (string) config('queue.connections.database.queue', 'vacancies');

        DB::table('jobs')->insert([
            'queue' => $queue, 'payload' => '{}', 'attempts' => 0,
            'reserved_at' => null, 'available_at' => time(), 'created_at' => time(),
        ]);
        DB::table('failed_jobs')->insert([
            'uuid' => 'abc-123', 'connection' => 'database', 'queue' => $queue,
            'payload' => json_encode(['data' => ['command' => 'O:1:"X":1:{s:10:"sourceName";s:15:"greenhouse-vtex";}']]),
            'exception' => "RuntimeException: boom\n#0 stack",
            'failed_at' => now(),
        ]);

        $this->assertSame(0, Artisan::call('vacancies:queue-report'));
        $output = Artisan::output();

        $this->assertStringContainsString('greenhouse-vtex', $output);
        $this->assertStringContainsString('RuntimeException: boom', $output);
    }

    public function test_own_career_page_reports_why_it_found_nothing(): void
    {
        Http::fake(['https://careers.example/*' => Http::response(
            '<html><head><title>Carreiras Exemplo</title></head><body><a href="/x">x</a></body></html>'
        )]);

        $source = new OwnCareerPageSource('exemplo', 'Exemplo', 'https://careers.example/vagas');

        $this->assertSame([], iterator_to_array($source->fetch(), false));
        $diagnostics = $source->diagnostics();
        $this->assertSame('Carreiras Exemplo', $diagnostics['page_title']);
        $this->assertSame(0, $diagnostics['job_postings_found']);
        $this->assertGreaterThan(0, $diagnostics['html_bytes']);
    }
}
