<?php

/*
|--------------------------------------------------------------------------
| Fontes de vagas — carregador de fragmentos
|--------------------------------------------------------------------------
|
| Este arquivo NÃO contém mais a configuração das fontes. Ele apenas compõe,
| em `config('vacancy_sources')`, todos os arquivos de
| `config/vacancy_source_fragments/*.php`.
|
| Regras dos fragmentos:
| - um arquivo por fonte (gupy.php, inhire.php, greenhouse.php, ...);
| - cada arquivo retorna um array com EXATAMENTE uma chave de primeiro nível,
|   que é o nome da fonte (ex.: `return ['gupy' => [...]];`);
| - a mesma chave não pode aparecer em dois arquivos.
|
| Para ADICIONAR uma fonte: crie um novo arquivo em `vacancy_source_fragments/`.
| Para ALTERAR uma fonte: edite o fragmento dela. Não é preciso editar este arquivo.
|
| Se um fragmento estiver inválido ou duplicado, a aplicação falha de forma
| explícita na carga da configuração, em vez de ignorar a fonte em silêncio.
|
| O arquivo monolítico antigo foi preservado, sem uso, em
| `legacy/vacancy_sources.legacy.php` (plano B / rollback — veja o cabeçalho dele).
|
*/

// A função anônima evita vazar variáveis para o escopo do carregador de
// configuração do Laravel, que executa este arquivo com `require`.
return (static function (): array {
    $files = glob(__DIR__.'/vacancy_source_fragments/*.php') ?: [];
    sort($files);

    $sources = [];

    foreach ($files as $file) {
        $fragment = require $file;

        if (! is_array($fragment) || count($fragment) !== 1) {
            throw new RuntimeException(sprintf(
                'Fragmento de fonte inválido: "%s" deve retornar um array com exatamente uma chave de primeiro nível.',
                basename($file)
            ));
        }

        $name = array_key_first($fragment);

        if (array_key_exists($name, $sources)) {
            throw new RuntimeException(sprintf(
                'Fonte duplicada: a chave "%s" (arquivo "%s") já foi definida por outro fragmento.',
                $name,
                basename($file)
            ));
        }

        $sources[$name] = $fragment[$name];
    }

    return $sources;
})();
