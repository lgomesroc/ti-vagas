<?php

namespace App\Support;

/**
 * Marca links que saem do portal com `utm_source=<domínio do TI Vagas>`, para que o
 * site de destino identifique de onde veio a visita.
 */
class OutboundLink
{
    private const PARAMETER = 'utm_source';

    public static function tag(string $url): string
    {
        $url = trim($url);
        $source = trim((string) config('app.outbound_utm'));
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        // Só links web externos: mailto:, tel:, âncoras, caminhos relativos e
        // páginas do próprio portal permanecem como estão.
        if ($source === '' || !in_array($scheme, ['http', 'https'], true) || $host === '' || self::isOwnHost($host, $source)) {
            return $url;
        }

        [$withoutFragment, $fragment] = array_pad(explode('#', $url, 2), 2, null);
        [$base, $query] = array_pad(explode('?', $withoutFragment, 2), 2, '');

        // A query é tratada como texto: parse_str() alteraria nomes com ponto
        // e parâmetros repetidos, o que pode quebrar o link da vaga.
        $pairs = array_filter(
            explode('&', $query),
            fn (string $pair): bool => $pair !== '' && explode('=', $pair, 2)[0] !== self::PARAMETER,
        );
        $pairs[] = self::PARAMETER . '=' . rawurlencode($source);

        return $base . '?' . implode('&', $pairs) . ($fragment === null ? '' : '#' . $fragment);
    }

    private static function isOwnHost(string $host, string $source): bool
    {
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        return $host === strtolower($source) || $host === $appHost;
    }
}
