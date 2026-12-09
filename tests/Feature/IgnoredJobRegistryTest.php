<?php

namespace Tests\Feature;

use App\Services\IgnoredJobRegistry;
use App\Sources\InhireGlobalSource;
use App\Sources\InhireSource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IgnoredJobRegistryTest extends TestCase
{
    use RefreshDatabase;

    public function test_recorded_ignored_jobs_are_returned_until_they_expire_or_rules_change(): void
    {
        $registry = new IgnoredJobRegistry();
        $registry->record('inhire-global', 'acme:fresh', 'editorial_filter:seniority_in_title');
        $registry->record('inhire-global', 'acme:fresh', 'editorial_filter:seniority_in_title'); // upsert
        $registry->record('other-source', 'acme:other', 'editorial_filter:seniority_in_title');

        DB::table('ignored_source_jobs')->insert([
            ['source' => 'inhire-global', 'external_id' => 'acme:stale', 'reason' => 'editorial_filter:x',
                'rules_version' => $registry->rulesVersion(), 'seen_at' => now()->subDays(8),
                'created_at' => now(), 'updated_at' => now()],
            ['source' => 'inhire-global', 'external_id' => 'acme:old-rules', 'reason' => 'editorial_filter:x',
                'rules_version' => 'outra-versao', 'seen_at' => now(),
                'created_at' => now(), 'updated_at' => now()],
            // Vaga antiga nunca volta a ser elegível, mesmo com regras novas e registro velho.
            ['source' => 'inhire-global', 'external_id' => 'acme:too-old', 'reason' => 'older_than_60_days',
                'rules_version' => 'outra-versao', 'seen_at' => now()->subDays(30),
                'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->assertSame(1, DB::table('ignored_source_jobs')->where('external_id', 'acme:fresh')->count());
        $this->assertEqualsCanonicalizing(
            ['acme:fresh', 'acme:too-old'],
            $registry->ignoredExternalIds('inhire-global')
        );
    }

    public function test_only_content_based_importer_reasons_are_recordable(): void
    {
        $this->assertTrue(IgnoredJobRegistry::isRecordableImporterReason('editorial_filter:seniority_in_title'));
        $this->assertTrue(IgnoredJobRegistry::isRecordableImporterReason('publication_older_than_60_days'));
        $this->assertFalse(IgnoredJobRegistry::isRecordableImporterReason('missing_required_field'));
        $this->assertFalse(IgnoredJobRegistry::isRecordableImporterReason('future_original_published_at'));
    }

    public function test_global_source_treats_ignored_jobs_as_known(): void
    {
        $registry = new IgnoredJobRegistry();
        $registry->record('inhire-global', 'acme:job-ignored', 'editorial_filter:seniority_in_title');

        $method = new \ReflectionMethod(InhireGlobalSource::class, 'knownJobIdsByTenant');
        $method->setAccessible(true);
        $known = $method->invoke(new InhireGlobalSource(ignoredRegistry: $registry), ['acme']);

        $this->assertSame(['job-ignored'], $known['acme']);
    }

    public function test_source_skips_listed_old_jobs_without_fetching_details_and_reports_them(): void
    {
        Http::fake([
            'api.inhire.app/job-posts/public/pages' => Http::response([
                'tenantName' => 'Acme',
                'jobsPage' => [[
                    'jobId' => 'old-job',
                    'status' => 'published',
                    'displayName' => 'Desenvolvedor PHP Junior',
                    'publishedAt' => now()->subDays(90)->toIso8601String(),
                ]],
            ]),
        ]);

        $ignored = [];
        $source = new InhireSource(
            tenant: 'acme',
            companyName: 'Acme',
            onIgnored: function (string $jobId, string $reason) use (&$ignored): void {
                $ignored[] = [$jobId, $reason];
            }
        );

        $this->assertSame([], iterator_to_array($source->fetch(), false));
        $this->assertSame([['old-job', 'older_than_60_days']], $ignored);
        Http::assertSentCount(1);
    }
}
