<?php

namespace Tests\\Feature;

use App\\Sources\\NortJobsSource;
use ReflectionMethod;
use Tests\\TestCase;

class NortJobsSourceTest extends TestCase
{
    public function test_relative_vagas_dev_detail_url_keeps_the_catalog_domain(): void
    {
        $source = new NortJobsSource(
            sourceName: 'vagas-dev-nort',
            catalogUrl: 'https://vagasdev.com/vagas-junior?country=BR',
        );

        $method = new ReflectionMethod($source, 'absoluteUrl');

        $this->assertSame(
            'https://vagasdev.com/vaga/desenvolvimento-java-junior-c5b09a8e62c9e',
            $method->invoke(
                $source,
                '/vaga/desenvolvimento-java-junior-c5b09a8e62c9e',
                'https://vagasdev.com/vagas-junior?country=BR'
            )
        );
    }

    public function test_absolute_application_url_is_preserved(): void
    {
        $source = new NortJobsSource(
            sourceName: 'vagas-dev-nort',
            catalogUrl: 'https://vagasdev.com/vagas-junior?country=BR',
        );

        $method = new ReflectionMethod($source, 'absoluteUrl');

        $this->assertSame(
            'https://careers.example.com/jobs/123',
            $method->invoke(
                $source,
                'https://careers.example.com/jobs/123',
                'https://vagasdev.com/vaga/exemplo'
            )
        );
    }

    public function test_catalog_pagination_only_follows_links_on_the_same_host(): void
    {
        $source = new NortJobsSource(
            sourceName: 'vagas-dev-nort',
            catalogUrl: 'https://vagasdev.com/vagas-junior?country=BR',
            maxPages: 5,
        );

        $method = new ReflectionMethod($source, 'catalogPages');
        $html = <<<'HTML'
<a href="/vagas-junior?country=BR&amp;page=2">Próxima</a>
<a href="https://external.example/jobs">2</a>
<a href="/sobre">Sobre</a>
HTML;

        $this->assertSame(
            ['https://vagasdev.com/vagas-junior?country=BR&page=2'],
            $method->invoke($source, $html, 'https://vagasdev.com/vagas-junior?country=BR')
        );
    }
}
