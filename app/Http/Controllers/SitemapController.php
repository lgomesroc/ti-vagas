<?php

namespace App\Http\Controllers;

use App\Services\Sitemap\SitemapBuilder;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(
        private readonly SitemapBuilder $sitemap
    ) {
    }

    public function index(): Response
    {
        return $this->respond($this->sitemap->root());
    }

    public function page(int $page): Response
    {
        $xml = $this->sitemap->page($page);

        abort_if($xml === null, 404);

        return $this->respond($xml);
    }

    private function respond(string $xml): Response
    {
        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
