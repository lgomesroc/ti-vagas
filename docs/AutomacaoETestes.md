# Automação e Testes

A automação combina Laravel Scheduler, filas Laravel e GitHub Actions. Os arquivos versionados em `.github/workflows/` são a referência definitiva para gatilhos, horários, variáveis e secrets; este documento resume as responsabilidades sem substituir a configuração YAML.

## Scheduler Laravel

As tarefas estão declaradas em `routes/console.php`:

| Comando | Frequência | Responsabilidade |
|---|---|---|
| `network:update-lists` | A cada 6 horas | Atualiza listas de reputação de rede. |
| `vacancies:check-links --limit=500` | A cada 6 horas | Verifica links originais de candidatura. |
| `push:send` | A cada hora | Processa notificações de novas vagas; o intervalo por aparelho é controlado pela configuração do comando. |
| `vacancies:prune-expired` | Segunda-feira às 03h, em semanas ISO pares | Remove anúncios expirados conforme a política de retenção. |

As tarefas utilizam o fuso `America/Sao_Paulo` e `withoutOverlapping()`. O agendador só executa quando `php artisan schedule:run` é chamado; o workflow `vacancies.yml` é um dos responsáveis por essa chamada.

## Filas

- A fila `vacancies` processa `FetchVacancySourceJob`, responsável por executar adaptadores de fontes.
- A fila `linkedin` é usada pelo fluxo de LinkedIn Jobs quando disparado.
- `vacancies:queue-prune` remove jobs acumulados ou travados conforme os limites informados.
- `vacancies:queue-report` registra um resumo operacional da fila e das falhas recentes.
- A coleta geral não deve habilitar automaticamente os fluxos LinkedIn; o CI verifica que o Scheduler não agenda esses comandos.

## Workflows versionados

O inventário atual contém workflows de CI, coleta geral, coletores dedicados, LinkedIn, visibilidade e cópia/sincronização de dados:

- `ci.yml`: validação PHP, PostgreSQL de teste, testes Node/PWA e build frontend.
- `vacancies.yml`: executa o Scheduler, coleta geral, manutenção/processamento da fila e notificações.
- `gupy.yml`, `inhire.yml` e `abler.yml`: execuções dedicadas dos respectivos coletores.
- `linkedin-jobs-*.yml`: fluxos gerais ou segmentados por empresa.
- `linkedin-posts.yml`, `linkedin-posts-ci.yml` e `linkedin-secondary-search.yml`: coleta, testes offline e pesquisa com conta secundária.
- `visibility-report.yml`: relatório de visibilidade das oportunidades.
- `copy-neon-to-prisma.yml` e `copy-prisma-to-neon.yml`: rotinas relacionadas à cópia entre bancos.

Os horários e gatilhos podem mudar. Consulte [Workflows do GitHub Actions](WorkflowsGitHubActions.md) e o YAML correspondente antes de executar, alterar ou documentar uma rotina.

## CI e testes

O workflow `ci.yml` é executado em push e pull request para `main`. Ele valida o Composer, verifica sintaxe PHP, executa a suíte PHP com PostgreSQL descartável, executa testes Node e PWA e compila o frontend.

Os testes locais devem usar o banco exclusivo `ti_vagas_test`, configurado em `.env.testing` a partir de `.env.testing.example`. Nunca aponte os testes para o banco operacional.

## Comandos úteis

```bash
php artisan test
php artisan schedule:list
php artisan vacancies:collect
php artisan vacancies:collect --sync
php artisan vacancies:collect-gupy
php artisan vacancies:collect-inhire
php artisan vacancies:collect-source abler-global
php artisan vacancies:check-links --limit=500
php artisan vacancies:prune-expired
php artisan vacancies:queue-prune --minutes=60 --max-attempts=3
php artisan vacancies:queue-report --hours=6
php artisan vacancies:visibility-report
php artisan network:update-lists
php artisan network:check <ip>
php artisan linkedin:collect-jobs
php artisan linkedin:collect-posts
npm run test:linkedin
npm run test:pwa
npm run build
```

Comandos de coleta, limpeza, migração e sincronização podem alterar dados. Confirme o ambiente e o banco selecionado antes de executá-los.

## Limites e segurança operacional

- O banco de testes deve ser isolado do banco de desenvolvimento e de produção.
- Secrets e credenciais devem ser configurados no ambiente seguro do GitHub Actions; nunca devem ser incluídos em arquivos versionados ou logs.
- Os fluxos LinkedIn estão sujeitos a limites externos, incluindo HTTP 429. Respeite backoff e limites; não use rotação de IP, proxy ou troca de identidade para contornar restrições.
- Um workflow agendado não garante início pontual nem sucesso. Confirme o resultado na aba Actions.
