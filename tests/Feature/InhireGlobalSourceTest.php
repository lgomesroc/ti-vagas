<?php

namespace Tests\Feature;

use App\Sources\InhireGlobalSource;
use PHPUnit\Framework\TestCase;

class InhireGlobalSourceTest extends TestCase
{
    public function test_it_includes_gabriel_in_the_default_tenant_list(): void
    public function test_it_includes_pitang_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('gabriel', $tenants);
        $this->assertContains('pitang', $tenants);
    }

    public function test_it_includes_luby_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('luby', $tenants);
    }

    public function test_it_includes_matera_in_the_default_tenant_list(): void
    {
        $tenants = (new \ReflectionClass(InhireGlobalSource::class))
            ->getReflectionConstant('DEFAULT_TENANTS')
            ->getValue();

        $this->assertContains('matera', $tenants);
    }
}
