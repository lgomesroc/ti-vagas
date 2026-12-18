# Arquitetura e Fluxo de Dados

## Visão técnica

A aplicação utiliza PHP 8.3 e Laravel 13, PostgreSQL como banco relacional, Blade para renderização das páginas e Vite/Tailwind CSS para os recursos de interface. Scripts auxiliares e testes de navegador utilizam Node.js e Playwright.

O código segue a organização convencional do Laravel, separando camada HTTP, modelos, serviços de domínio, comandos, jobs, integrações e adaptadores de fontes externas.

## Camada HTTP

- `routes/web.php`: rotas do portal, aceite de termos e cookies, listagem, detalhes, localização e integrações.
- `routes/applications.php`: rotas de acompanhamento e gerenciamento de candidaturas.
- `app/Http/Controllers`: controladores HTTP do portal, candidaturas e integrações.
- `app/Http/Middleware`: aceite inicial, consentimento, reputação de rede, HTTPS, atribuição UTM e proteção de localização.
- `resources/views`: páginas Blade, layouts, formulários, quadros, páginas de erro e componentes visuais.
- `resources/js` e `resources/css`: recursos de interface compilados pelo Vite.

## Domínio de vagas

- `app/Models/Vacancy.php`: anúncio importado e seu estado de disponibilidade.
- `app/Models/VacancyAvailabilityCheck.php`: histórico de verificações individuais de links.
- `app/Models/LinkedInJobScan.php`: histórico de IDs do LinkedIn Jobs consultados em detalhe.
- `app/Models/LinkedInPostCandidate.php`: candidatos identificados em publicações de recrutamento.
- `app/Services/VacancyImporter.php`: normalização, validação, deduplicação e importação.
- `app/Services/VacancyEditorialFilter.php`: critérios editoriais de área, senioridade e experiência.
- `app/Services/VacancyAvailabilityDetector.php` e `VacancyLinkChecker.php`: sinais de encerramento e histórico de consultas aos links originais.
- `app/Services/VacancyLocationFilter.php`: critérios de localização e modalidade.
- `app/Services/VacancySourceFactory.php`: instancia adaptadores habilitados e coletores globais.
- `app/Sources`: adaptadores de plataformas ATS, páginas de carreira e fontes públicas.
- `app/Jobs`: execução assíncrona de fontes e rotinas específicas.

## Acompanhamento de candidaturas e integrações

O acompanhamento utiliza espaços anônimos vinculados ao cookie funcional `tv_workspace`; não depende de cadastro tradicional com e-mail e senha.

- `app/Models/Workspace.php`: espaço de dados associado ao navegador.
- `app/Models/JobApplication.php`: candidatura acompanhada localmente.
- `app/Models/IntegrationConnection.php`, `IntegrationBoard.php`, `IntegrationItem.php` e `IntegrationLog.php`: conexões e vínculos com serviços externos.
- `app/Integrations/Contracts/TaskBoardProvider.php`: contrato de integração com quadros.
- `app/Integrations/GitHub`: cliente OAuth e provedor GitHub Projects.
- `app/Services/Applications/CurrentWorkspace.php`: resolução do espaço atual.
- `app/Services/Applications/ProviderRegistry.php`: registro de provedores.
- `app/Services/Applications/ApplicationSyncService.php`: sincronização explícita entre candidaturas locais e itens externos.

O GitHub Projects é o provedor implementado. O contrato permite extensões futuras, mas não implica suporte atual a Trello ou Jira. O fluxo de sincronização é iniciado por ação da pessoa usuária.

## Localização e geografia

A localização do visitante é obtida pelo navegador e enviada ao servidor para validação. O servidor resolve coordenadas para município e região, utilizando os serviços em `app/Services/Geo`, o diretório de municípios e as configurações em `config/geo_regions.php` e `config/location_guard.php`.

A sessão começa no modo limitado, que permite somente vagas remotas nacionais. O modo regional só é habilitado após a validação da posição. A região não é liberada por estimativa de IP nem por parâmetros fornecidos livremente na URL ou no corpo da requisição.

A base municipal está em `database/data/municipios.csv`; os dados oficiais da DTB 2025 utilizados na importação estão em `ibge/extraido/`.

## Persistência

As migrations em `database/migrations` definem a estrutura do banco. Entre os domínios persistidos estão vagas, municípios, verificações de disponibilidade, consultas e publicações do LinkedIn, espaços anônimos, candidaturas e conexões com provedores externos.

O PostgreSQL também pode armazenar filas e cache, conforme a configuração do ambiente. Drivers e conexões são definidos em `config/database.php`, `config/queue.php`, `config/cache.php` e nos arquivos de ambiente.

## Fluxo de coleta e importação

1. O scheduler ou um workflow do GitHub Actions inicia um comando de coleta.
2. `VacancySourceFactory` instancia as fontes habilitadas em `config/vacancy_sources.php`.
3. `vacancies:collect` despacha jobs por fonte para a fila `vacancies`; com `--sync`, executa diretamente.
4. Cada adaptador consulta sua plataforma, normaliza os dados disponíveis e retorna anúncios no contrato comum.
5. O importador verifica duplicidade, elegibilidade editorial, janela de publicação e critérios de localização.
6. Os anúncios válidos são inseridos ou atualizados, preservando a data original de publicação quando fornecida.
7. A listagem consulta os registros e aplica os critérios de exibição da região e da modalidade.

### Coletores e fluxos específicos

- **Gupy e InHire:** possuem adaptadores globais e fluxos dedicados.
- **Abler:** possui adaptador e automação de navegador em `scripts/abler/`.
- **LinkedIn Jobs:** fluxo separado com job de fila, scripts Node/Playwright e histórico de consultas.
- **Publicações de recrutamento do LinkedIn:** descoberta, enriquecimento, validação editorial e processamento de candidatos.
- **Demais ATS e páginas de carreira:** adaptadores registrados na fábrica e configurados em `config/vacancy_sources.php`.

A existência de uma integração no código não garante que a fonte externa esteja acessível em todas as execuções nem que todos os anúncios sejam encontrados.

## Verificação de disponibilidade

A rotina `vacancies:check-links` consulta em lotes os links originais de candidatura. O resultado atual é armazenado na vaga e cada tentativa é registrada em `vacancy_availability_checks`. Respostas inconclusivas são tratadas como suspeitas, não como encerramento definitivo.

## Configuração

- `config/vacancy_sources.php`: configuração ativa das fontes e parâmetros de integração.
- `config/vacancy_source_fragments/`: fragmentos organizados por plataforma; não são a configuração ativa enquanto não forem explicitamente carregados pela aplicação.
- `legacy/vacancy_sources.legacy.php`: referência histórica, não utilizada como configuração ativa.
- `config/integrations.php`: provedores e parâmetros de integrações externas.
- `config/linkedin.php`: comportamento dos coletores LinkedIn.
- `config/geo_regions.php` e `config/location_guard.php`: regionalização e proteção da localização.
- `config/network_security.php`: política de reputação de rede.
- `.env.example`: referência das variáveis de ambiente.
