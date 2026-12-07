# Configurações modulares de fontes — preparação

Este diretório contém uma separação preparatória dos blocos que hoje existem em `config/vacancy_sources.php`.

## Situação atual

- O arquivo original `config/vacancy_sources.php` foi mantido integralmente e continua sendo a única fonte de configuração carregada pela aplicação.
- Os arquivos deste diretório ainda **não são carregados pelo Laravel nem pela `VacancySourceFactory`**.
- Cada arquivo PHP retorna um array associativo com uma única chave de primeiro nível, preservando o nome e os valores do bloco correspondente no arquivo original.
- Nenhuma fonte foi habilitada, desabilitada ou alterada nesta etapa.

## Próximas etapas da transição

1. Comparar os fragmentos com o arquivo original usando `tests/Unit/VacancySourceConfigFragmentsTest.php`.
2. Em uma etapa futura e separada, alterar o carregamento da configuração para compor os fragmentos.
3. Executar a suíte completa e conferir a coleta de fontes antes de considerar a transição concluída.
4. Só remover o arquivo original depois de uma decisão explícita e de uma migração validada.

Não mantenha os fragmentos e o arquivo original com alterações independentes: enquanto a transição não ocorrer, o arquivo original é a referência oficial.
