<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PruneVacancyQueueTest extends TestCase
{
    use RefreshDatabase;

    private function job(string $queue, int $createdAt, int $attempts = 0, string $source = 'gupy-global'): int
    {
        $command = 'O:29:"App\\Jobs\\FetchVacancySourceJob":1:{s:10:"sourceName";s:' . strlen($source) . ':"' . $source . '";}';

        return DB::table('jobs')->insertGetId([
            'queue' => $queue,
            'payload' => json_encode(['displayName' => 'App\\Jobs\\FetchVacancySourceJob', 'data' => ['command' => $command]]),
            'attempts' => $attempts, 'reserved_at' => null,
            'available_at' => $createdAt, 'created_at' => $createdAt,
        ]);
    }

    public function test_removes_old_and_exhausted_jobs_and_keeps_fresh_ones(): void
    {
        $queue = (string) config('queue.connections.database.queue', 'vacancies');
        $old = $this->job($queue, now()->subHours(5)->getTimestamp(), 0, 'abler-global');
        $exhausted = $this->job($queue, time(), 3);
        $fresh = $this->job($queue, time());
        $otherQueue = $this->job('linkedin', now()->subDays(2)->getTimestamp());

        $this->assertSame(0, Artisan::call('vacancies:queue-prune', ['--minutes' => 60]));
        $output = Artisan::output();

        $this->assertStringContainsString('Jobs removidos: 2', $output);
        $this->assertStringContainsString('abler-global', $output);
        $this->assertDatabaseMissing('jobs', ['id' => $old]);
        $this->assertDatabaseMissing('jobs', ['id' => $exhausted]);
        $this->assertDatabaseHas('jobs', ['id' => $fresh]);
        $this->assertDatabaseHas('jobs', ['id' => $otherQueue]);
    }

    public function test_dry_run_does_not_delete(): void
    {
        $queue = (string) config('queue.connections.database.queue', 'vacancies');
        $old = $this->job($queue, now()->subHours(5)->getTimestamp());

        $this->assertSame(0, Artisan::call('vacancies:queue-prune', ['--dry-run' => true]));

        $this->assertStringContainsString('acumulados ou travados: 1', Artisan::output());
        $this->assertDatabaseHas('jobs', ['id' => $old]);
    }
}
