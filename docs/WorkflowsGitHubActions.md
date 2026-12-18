# Workflows do GitHub Actions

Este inventário foi conferido contra os arquivos versionados em `.github/workflows/` na branch `main`. O YAML de cada workflow é a fonte de verdade para gatilhos, agendas, secrets, permissões, concorrência e etapas. Não trate horários ou comportamentos deste resumo como permanentes: atualize este documento quando o YAML mudar.

## Inventário

| Arquivo | Responsabilidade principal |
|---|---|
| `abler.yml` | Coleta dedicada da plataforma Abler. |
| `ci.yml` | CI principal: PHP, PostgreSQL descartável, Node, Playwright/PWA e build. |
| `copy-neon-to-prisma.yml` | Rotina de cópia Neon → Prisma. |
| `copy-prisma-to-neon.yml` | Rotina de cópia Prisma → Neon. |
| `gupy.yml` | Coleta global Gupy, com opção de varredura profunda no disparo manual. |
| `inhire.yml` | Coleta global InHire. |
| `linkedin-jobs-basis.yml` | Busca de LinkedIn Jobs segmentada para BASIS. |
| `linkedin-jobs-cast.yml` | Busca de LinkedIn Jobs segmentada para CAST. |
| `linkedin-jobs-fitec.yml` | Busca de LinkedIn Jobs segmentada para FITec. |
| `linkedin-jobs-mercado-eletronico.yml` | Busca de LinkedIn Jobs segmentada para Mercado Eletrônico. |
| `linkedin-jobs-rafa.yml` | Busca de LinkedIn Jobs segmentada para Rafa. |
| `linkedin-jobs.yml` | Busca geral de LinkedIn Jobs. |
| `linkedin-posts-ci.yml` | Testes automatizados offline dos fluxos de publicações LinkedIn. |
| `linkedin-posts.yml` | Coleta de publicações públicas de recrutamento no LinkedIn. |
| `linkedin-secondary-search.yml` | Pesquisa/validação do fluxo de conta secundária do LinkedIn. |
| `vacancies.yml` | Scheduler Laravel, coleta geral, manutenção/processamento da fila e notificações. |
| `visibility-report.yml` | Geração de relatório de visibilidade das oportunidades. |

## CI principal

O workflow `ci.yml` executa em push e pull request direcionados à branch `main`. Entre as verificações estão:

- Composer e dependências PHP;
- sintaxe de arquivos PHP;
- suíte PHP com PostgreSQL descartável e banco `ti_vagas_test`;
- verificação para impedir que o Scheduler inicie coleta automática do LinkedIn;
- testes Node dos scripts LinkedIn com serviços simulados;
- testes de ponta a ponta do service worker/PWA no Chromium;
- compilação dos recursos frontend.

A execução de CI não comprova que serviços externos estejam disponíveis nem testa autenticação real no LinkedIn.

## Workflows operacionais

`vacancies.yml` chama `php artisan schedule:run`, executa a coleta geral, trata a fila `vacancies`, produz relatório operacional e envia notificações. Também mantém desabilitados no ambiente da coleta geral os fluxos LinkedIn.

`gupy.yml`, `inhire.yml` e `abler.yml` executam os coletores dedicados. Os fluxos usam configuração própria de ambiente e conexão de banco definida nos respectivos YAMLs.

Os workflows `linkedin-jobs-*.yml` são segmentados para buscas gerais ou por empresa. Os workflows de publicações e conta secundária têm objetivos distintos: coleta, testes offline e pesquisa/validação. Consulte os gatilhos diretamente no YAML antes de presumir que uma rotina esteja agendada ou habilitada.

## Banco de dados e concorrência

Os workflows operacionais definem explicitamente as variáveis de conexão e os grupos de concorrência. Verifique sempre o valor atual de `DB_URL`, o secret utilizado e o grupo declarado no YAML. Não presuma que workflows diferentes compartilhem o mesmo banco ou lock apenas por pertencerem ao mesmo repositório.

As rotinas de cópia Neon/Prisma são operações separadas da coleta de vagas. Leia as etapas e os parâmetros do workflow antes de executá-las; uma cópia pode sobrescrever dados no destino.

## Secrets

Os nomes de secrets variam conforme o workflow. Consulte a seção `env` e as referências `secrets.*` do arquivo correspondente. Nunca registre valores de secrets em documentação, commits, saídas de comandos ou logs.

## Diagnóstico

1. Abra a aba **Actions** e selecione o workflow.
2. Verifique se houve disparo, se a execução está aguardando concorrência ou se falhou.
3. Confira o evento que iniciou a execução e a branch/ref utilizada.
4. Abra o job e identifique a etapa exata da falha.
5. Confirme se os secrets necessários estão configurados sem expor seus valores.
6. Compare a execução com o YAML da branch que foi efetivamente utilizada.

Agendamento não equivale a garantia de pontualidade ou sucesso. A conclusão deve ser confirmada no histórico de execuções.
