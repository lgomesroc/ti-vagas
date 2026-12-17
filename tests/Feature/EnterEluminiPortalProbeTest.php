<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EnterEluminiPortalProbeTest extends TestCase
{
    public function test_it_reports_public_enter_portal_assets_for_integration_research(): void
    {
        $response = Http::timeout(30)
            ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; TI-Vagas/1.0)'])
            ->get('https://enter.elumini-it.com/');

        fwrite(STDERR, "\nENTER_STATUS=" . $response->status() . "\n");
        fwrite(STDERR, "ENTER_URL=" . (string) $response->effectiveUri() . "\n");
        fwrite(STDERR, "ENTER_BODY=" . substr($response->body(), 0, 16000) . "\n");

        preg_match_all('~<(?:script|link)\\b[^>]*(?:src|href)=[\\"\\']([^\\"\\']+)[\\"\\'][^>]*>~i', $response->body(), $matches);
        foreach (array_unique($matches[1] ?? []) as $asset) {
            fwrite(STDERR, "ENTER_ASSET=" . $asset . "\n");
        }

        $this->assertTrue($response->successful(), 'Portal público Enter não respondeu com sucesso.');
    }
}
