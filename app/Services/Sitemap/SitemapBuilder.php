<?php

namespace App\Services\Sitemap;

use App\Services\VacancyListing;
use XMLWriter;

/**
 * Monta o sitemap público (https://www.sitemaps.org/protocol.html).
 *
 * As URLs vêm de uma lista explícita de rotas: nenhuma rota nova entra no
 * sitemap por acidente. As vagas seguem VacancyListing::eligible() sem região,
 * ou seja, exatamente o que um visitante anônimo pode abrir.
 *
 * Não há <lastmod>: a tabela de vagas não registra quando o conteúdo mudou
 * (updated_at também muda nas verificações automáticas de link).
 */
class SitemapBuilder
{
    private const NAMESPACE = 'http://www.sitemaps.org/schemas/sitemap/0.9';

    private const PROTOCOL_MAX_URLS = 50000;

    /** Rotas públicas sem parâmetros que entram no sitemap. */
    private const PAGE_ROUTES = ['vacancies.index', 'welcome'];

    public function __construct(
        private readonly VacancyListing $listing
    ) {
    }

    /**
     * Conteúdo de /sitemap.xml: a lista de URLs ou, quando ela não cabe em um
     * arquivo só, o índice dos arquivos.
     */
    public function root(): string
    {
        $pages = array_chunk($this->paths(), $this->maxUrlsPerFile());

        if (count($pages) === 1) {
            return $this->xml('urlset', 'url', $pages[0]);
        }

        return $this->xml('sitemapindex', 'sitemap', array_map(
            static fn (int $page): string => route('sitemap.page', $page, false),
            range(1, count($pages))
        ));
    }

    /**
     * Um dos arquivos do índice, ou null quando ele não existe.
     */
    public function page(int $page): ?string
    {
        $pages = array_chunk($this->paths(), $this->maxUrlsPerFile());

        if (count($pages) === 1 || ! isset($pages[$page - 1])) {
            return null;
        }

        return $this->xml('urlset', 'url', $pages[$page - 1]);
    }

    /**
     * @return list<string>
     */
    private function paths(): array
    {
        $paths = array_map(
            static fn (string $name): string => route($name, [], false),
            self::PAGE_ROUTES
        );

        foreach ($this->listing->eligible() as $vacancy) {
            $paths[] = route('vacancies.show', $vacancy->getKey(), false);
        }

        return $paths;
    }

    private function maxUrlsPerFile(): int
    {
        return max(1, min(
            self::PROTOCOL_MAX_URLS,
            (int) config('sitemap.max_urls_per_file', self::PROTOCOL_MAX_URLS)
        ));
    }

    /**
     * O domínio vem de APP_URL, nunca do cabeçalho Host da requisição, e
     * sempre com https.
     *
     * @param list<string> $paths
     */
    private function xml(string $root, string $element, array $paths): string
    {
        $base = preg_replace('#^http://#i', 'https://', rtrim((string) config('app.url'), '/'));

        $writer = new XMLWriter();
        $writer->openMemory();
        $writer->startDocument('1.0', 'UTF-8');
        $writer->startElement($root);
        $writer->writeAttribute('xmlns', self::NAMESPACE);

        foreach ($paths as $path) {
            $writer->startElement($element);
            $writer->writeElement('loc', $base . $path);
            $writer->endElement();
        }

        $writer->endElement();
        $writer->endDocument();

        return $writer->outputMemory();
    }
}
