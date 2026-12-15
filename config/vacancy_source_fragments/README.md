# Configurações das fontes de vagas (fragmentos)

Este diretório é a **fonte oficial** da configuração de `config('vacancy_sources')`.
Cada arquivo descreve uma única fonte (`gupy.php`, `inhire.php`, `greenhouse.php`, ...).

## Como funciona

- `config/vacancy_sources.php` é apenas um carregador: ele lê todos os `*.php` desta pasta
  e compõe o array final. O nome da config não mudou, então `config('vacancy_sources.gupy.companies')`
  e a `VacancySourceFactory` continuam funcionando sem alterações.
- Cada fragmento retorna um array associativo com **exatamente uma chave de primeiro nível**
  (o nome da fonte), por exemplo `return ['gupy' => [...]];`.
- A mesma chave não pode existir em dois fragmentos. Fragmento inválido ou duplicado faz a
  carga da configuração falhar com uma mensagem explícita.

## Rotina

- **Alterar uma fonte:** edite o fragmento dela.
- **Adicionar uma fonte:** crie um novo `nome_da_fonte.php` aqui, com uma única chave.
  Não é preciso editar mais nenhum arquivo de configuração.

## Arquivo legado (plano B)

O antigo `config/vacancy_sources.php` monolítico foi preservado, sem uso, em
`legacy/vacancy_sources.legacy.php`. Ele fica fora de `config/` de propósito (o Laravel carrega
tudo que está lá) e o cabeçalho dele explica como fazer rollback.

Nenhum código nem teste lê esse arquivo. Ele é um retrato congelado do momento da migração: não o
mantenha sincronizado com os fragmentos, e só o apague numa decisão explícita, depois de a
transição estar validada em produção.

`tests/Unit/VacancySourceConfigFragmentsTest.php` garante que cada fragmento define uma única fonte
(com nome de arquivo igual à chave) e que o carregador expõe exatamente o que está nos fragmentos.
