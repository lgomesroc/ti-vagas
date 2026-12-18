# Estrutura do Projeto

Árvore gerada a partir dos caminhos versionados pelo Git na branch `main`. A listagem é recursiva e segue a mesma regra em todas as pastas:

1. **Diretórios primeiro**, em ordem alfabética;
2. **Arquivos depois**, em ordem alfabética.

A ordenação ignora diferenças entre maiúsculas e minúsculas. A árvore inclui somente arquivos versionados pelo Git; dependências instaladas, caches, arquivos temporários e conteúdo ignorado não aparecem.

- Branch de referência: `main`
- Commit de referência: `9a73c5f3d3e9afe8bd33adb54f1e4a60cbf7c566`
- Diretórios: **1232**
- Arquivos: **602**

## Convenções importantes

- `config/vacancy_sources.php` permanece como configuração efetivamente consumida pela aplicação.
- `config/vacancy_source_fragments/` contém fragmentos de configuração organizados por plataforma; não presumir que a aplicação os carrega diretamente.
- `legacy/vacancy_sources.legacy.php` é uma cópia histórica de referência, não a fonte ativa de configuração.
- `app/Sources/` concentra adaptadores de plataformas e páginas públicas de carreira.
- `app/Integrations/` contém contratos, objetos de dados e integração com quadros externos.
- `app/Services/Applications/` concentra a coordenação do acompanhamento de candidaturas e sincronização.
- `scripts/linkedin/` reúne automações auxiliares e testes de navegador do fluxo LinkedIn.
- `tests/` contém testes PHPUnit e testes de ponta a ponta do PWA.

## Árvore versionada

```text
├── .github/
│   └── workflows/
│       ├── abler.yml
│       ├── ci.yml
│       ├── copy-neon-to-prisma.yml
│       ├── copy-prisma-to-neon.yml
│       ├── gupy.yml
│       ├── inhire.yml
│       ├── linkedin-jobs-basis.yml
│       ├── linkedin-jobs-cast.yml
│       ├── linkedin-jobs-fitec.yml
│       ├── linkedin-jobs-mercado-eletronico.yml
│       ├── linkedin-jobs-rafa.yml
│       ├── linkedin-jobs.yml
│       ├── linkedin-posts-ci.yml
│       ├── linkedin-posts.yml
│       ├── linkedin-secondary-search.yml
│       ├── vacancies.yml
│       └── visibility-report.yml
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── CheckNetwork.php
│   │       ├── CheckVacancyLinks.php
│   │       ├── CollectGupyCompanyVacancies.php
│   │       ├── CollectGupyVacancies.php
│   │       ├── CollectInhireVacancies.php
│   │       ├── CollectLinkedInJobs.php
│   │       ├── CollectLinkedInPosts.php
│   │       ├── CollectLinkedInSecondary.php
│   │       ├── CollectSingleVacancySource.php
│   │       ├── CollectVacancies.php
│   │       ├── DiagnoseLinkedInSearch.php
│   │       ├── GenerateVapidKeys.php
│   │       ├── ImportIbgeGeography.php
│   │       ├── PruneExpiredVacancies.php
│   │       ├── PruneVacancyQueue.php
│   │       ├── ResolveVacancyMunicipalities.php
│   │       ├── ReviewLinkedInPosts.php
│   │       ├── SendPushNotifications.php
│   │       ├── UpdateLinkedInPostCandidate.php
│   │       ├── UpdateNetworkLists.php
│   │       ├── VacanciesQueueReport.php
│   │       ├── VacanciesVisibilityReport.php
│   │       └── VacancyQueueSize.php
│   ├── Contracts/
│   │   ├── NetworkDetector.php
│   │   └── VacancySource.php
│   ├── Enums/
│   │   └── ApplicationStatus.php
│   ├── Exceptions/
│   │   └── SourceRateLimitedException.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Integrations/
│   │   │   │   ├── GitHubAuthController.php
│   │   │   │   └── IntegrationController.php
│   │   │   ├── Controller.php
│   │   │   ├── JobApplicationController.php
│   │   │   ├── LocationRefreshController.php
│   │   │   ├── PushSubscriptionController.php
│   │   │   ├── VacancyController.php
│   │   │   └── WelcomeController.php
│   │   └── Middleware/
│   │       ├── CaptureUtmParameters.php
│   │       ├── EnsureWelcomeAccepted.php
│   │       ├── EvaluateNetworkReputation.php
│   │       ├── ForceHttps.php
│   │       └── RejectLocationOverrides.php
│   ├── Integrations/
│   │   ├── Contracts/
│   │   │   └── TaskBoardProvider.php
│   │   ├── Data/
│   │   │   ├── ApplicationCard.php
│   │   │   ├── RemoteBoard.php
│   │   │   ├── RemoteItem.php
│   │   │   ├── RemoteOwner.php
│   │   │   └── RemoteStatusField.php
│   │   ├── Exceptions/
│   │   │   ├── IntegrationException.php
│   │   │   ├── PermissionDeniedException.php
│   │   │   ├── RateLimitException.php
│   │   │   ├── ReauthorizationRequiredException.php
│   │   │   └── ResourceNotFoundException.php
│   │   └── GitHub/
│   │       ├── GitHubClient.php
│   │       ├── GitHubOAuth.php
│   │       └── GitHubProjectsProvider.php
│   ├── Jobs/
│   │   ├── FetchLinkedInJobsJob.php
│   │   └── FetchVacancySourceJob.php
│   ├── Models/
│   │   ├── IntegrationBoard.php
│   │   ├── IntegrationConnection.php
│   │   ├── IntegrationItem.php
│   │   ├── IntegrationLog.php
│   │   ├── Job.php
│   │   ├── JobApplication.php
│   │   ├── LinkedInJobScan.php
│   │   ├── LinkedInPostCandidate.php
│   │   ├── Municipality.php
│   │   ├── PushSubscription.php
│   │   ├── User.php
│   │   ├── Vacancy.php
│   │   ├── VacancyAvailabilityCheck.php
│   │   └── Workspace.php
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   ├── Services/
│   │   ├── Applications/
│   │   │   ├── ApplicationSyncService.php
│   │   │   ├── BoardLinker.php
│   │   │   ├── CurrentWorkspace.php
│   │   │   └── ProviderRegistry.php
│   │   ├── Geo/
│   │   │   ├── Security/
│   │   │   │   ├── LocationAssessment.php
│   │   │   │   ├── LocationGuard.php
│   │   │   │   ├── LocationProof.php
│   │   │   │   ├── LocationSample.php
│   │   │   │   └── LocationSpoofingDetector.php
│   │   │   ├── IbgeGeographyImporter.php
│   │   │   ├── IpLocationResolver.php
│   │   │   ├── MunicipalityDirectory.php
│   │   │   ├── RegionScope.php
│   │   │   ├── VacancyLocationResolver.php
│   │   │   └── VisitorLocationResolver.php
│   │   ├── Network/
│   │   │   ├── Detectors/
│   │   │   │   ├── AbuseIpDbDetector.php
│   │   │   │   └── ListDetector.php
│   │   │   ├── AbuseTracker.php
│   │   │   ├── IpFingerprint.php
│   │   │   ├── IpListStore.php
│   │   │   ├── IpRangeSet.php
│   │   │   ├── ListParser.php
│   │   │   ├── NetworkAction.php
│   │   │   ├── NetworkAssessment.php
│   │   │   ├── NetworkCategory.php
│   │   │   ├── NetworkClassifier.php
│   │   │   ├── NetworkPolicy.php
│   │   │   ├── NetworkSignal.php
│   │   │   └── SignalConfidence.php
│   │   ├── Push/
│   │   │   ├── Base64Url.php
│   │   │   ├── EcKeys.php
│   │   │   ├── NewVacancyNotifier.php
│   │   │   ├── PayloadEncryptor.php
│   │   │   ├── PushEndpointPolicy.php
│   │   │   ├── PushResult.php
│   │   │   ├── Vapid.php
│   │   │   └── WebPushClient.php
│   │   ├── GeoLocationNormalizer.php
│   │   ├── IgnoredJobRegistry.php
│   │   ├── LinkedInPostAutoPublisher.php
│   │   ├── LinkedInPostCandidateProcessor.php
│   │   ├── LinkedInPostSearchClient.php
│   │   ├── LinkedInPublicPostFetcher.php
│   │   ├── LinkedInUrlInspector.php
│   │   ├── VacancyAvailabilityDetector.php
│   │   ├── VacancyDuplicateDetector.php
│   │   ├── VacancyEditorialFilter.php
│   │   ├── VacancyImporter.php
│   │   ├── VacancyLinkChecker.php
│   │   ├── VacancyListing.php
│   │   ├── VacancyLocationFilter.php
│   │   ├── VacancySourceFactory.php
│   │   └── VacancyVisibilityReport.php
│   ├── Sources/
│   │   ├── AblerSource.php
│   │   ├── AshbySource.php
│   │   ├── AvatureSource.php
│   │   ├── BambooHrGlobalSource.php
│   │   ├── BizneoSource.php
│   │   ├── BneSource.php
│   │   ├── BradescoCsodSource.php
│   │   ├── BreezyHrGlobalSource.php
│   │   ├── BtgPactualSource.php
│   │   ├── CompleoSource.php
│   │   ├── ConveniaSource.php
│   │   ├── CwiSource.php
│   │   ├── DerevoSource.php
│   │   ├── DigitroSource.php
│   │   ├── EightfoldSource.php
│   │   ├── EluminiEnterSource.php
│   │   ├── EmpregareSource.php
│   │   ├── EmpregosComBrSource.php
│   │   ├── FactorialSource.php
│   │   ├── GeekHunterSource.php
│   │   ├── GoogleCareersSource.php
│   │   ├── GreenhouseSource.php
│   │   ├── GupyCompanySource.php
│   │   ├── GupyGlobalSource.php
│   │   ├── GupySource.php
│   │   ├── IbmSource.php
│   │   ├── InfoJobsSource.php
│   │   ├── InhireGlobalSource.php
│   │   ├── InhireSource.php
│   │   ├── IziRhSource.php
│   │   ├── JobConvoSource.php
│   │   ├── JobiiSource.php
│   │   ├── JobylonSource.php
│   │   ├── JournySource.php
│   │   ├── LeverSource.php
│   │   ├── LevtySource.php
│   │   ├── LgPortalCandidatoSource.php
│   │   ├── LinkedInJobsSource.php
│   │   ├── MicrosoftSource.php
│   │   ├── MindsightSource.php
│   │   ├── NerdinSource.php
│   │   ├── NetVagasSource.php
│   │   ├── NortJobsSource.php
│   │   ├── NovadataSource.php
│   │   ├── OracleHcmSource.php
│   │   ├── OwnCareerPageSource.php
│   │   ├── OzySource.php
│   │   ├── PandapeSource.php
│   │   ├── PersonioGlobalSource.php
│   │   ├── PlooralSource.php
│   │   ├── ProgramathorSource.php
│   │   ├── QuickinSource.php
│   │   ├── RadancySource.php
│   │   ├── RadarTecSource.php
│   │   ├── RecrutAiSource.php
│   │   ├── RioVagasSource.php
│   │   ├── RipplingGlobalSource.php
│   │   ├── RjEmpregosSource.php
│   │   ├── SeniorHcmSource.php
│   │   ├── SensediaSource.php
│   │   ├── SmartRecruitersSource.php
│   │   ├── SolidesSource.php
│   │   ├── SuccessFactorsSource.php
│   │   ├── TagguiRhSource.php
│   │   ├── TalentbrandSource.php
│   │   ├── TeamtailorSource.php
│   │   ├── TotvsAtsSource.php
│   │   ├── TrakstarHireGlobalSource.php
│   │   ├── VagasSource.php
│   │   ├── WorkableSource.php
│   │   ├── WorkdaySource.php
│   │   └── ZohoRecruitSource.php
│   └── Support/
│       ├── OutboundLink.php
│       └── SkipReasonCounter.php
├── bootstrap/
│   ├── cache/
│   │   └── .gitignore
│   ├── app.php
│   └── providers.php
├── config/
│   ├── vacancy_source_fragments/
│   │   ├── abler.php
│   │   ├── ashby.php
│   │   ├── avature.php
│   │   ├── bamboohr.php
│   │   ├── bizneo.php
│   │   ├── bne.php
│   │   ├── bradesco_csod.php
│   │   ├── breezy_hr.php
│   │   ├── compleo.php
│   │   ├── convenia.php
│   │   ├── cwi.php
│   │   ├── derevo.php
│   │   ├── digitro.php
│   │   ├── eightfold.php
│   │   ├── elumini.php
│   │   ├── empregare.php
│   │   ├── empregos_com_br.php
│   │   ├── factorial.php
│   │   ├── geekhunter.php
│   │   ├── google_careers.php
│   │   ├── greenhouse.php
│   │   ├── gupy.php
│   │   ├── ibm.php
│   │   ├── infojobs.php
│   │   ├── inhire.php
│   │   ├── izirh.php
│   │   ├── jobconvo.php
│   │   ├── jobii.php
│   │   ├── jobylon.php
│   │   ├── journy.php
│   │   ├── lever.php
│   │   ├── levty.php
│   │   ├── lg_portal_candidato.php
│   │   ├── microsoft.php
│   │   ├── mindsight.php
│   │   ├── nerdin.php
│   │   ├── netvagas.php
│   │   ├── novadata.php
│   │   ├── oracle_hcm.php
│   │   ├── own_career_pages.php
│   │   ├── ozy.php
│   │   ├── pandape.php
│   │   ├── personio.php
│   │   ├── plooral.php
│   │   ├── programathor.php
│   │   ├── quickin.php
│   │   ├── radancy.php
│   │   ├── radartec.php
│   │   ├── README.md
│   │   ├── recrutai.php
│   │   ├── riovagas.php
│   │   ├── rippling.php
│   │   ├── rjempregos.php
│   │   ├── senior_hcm.php
│   │   ├── sensedia.php
│   │   ├── smartrecruiters.php
│   │   ├── solides.php
│   │   ├── successfactors.php
│   │   ├── tagguirh.php
│   │   ├── talentbrand.php
│   │   ├── teamtailor.php
│   │   ├── totvs_ats.php
│   │   ├── trakstar_hire.php
│   │   ├── vagas.php
│   │   ├── workable.php
│   │   ├── workday.php
│   │   └── zoho_recruit.php
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── geo_regions.php
│   ├── hidden_vacancies.php
│   ├── integrations.php
│   ├── linkedin.php
│   ├── location_guard.php
│   ├── logging.php
│   ├── mail.php
│   ├── network_security.php
│   ├── nort.php
│   ├── queue.php
│   ├── services.php
│   ├── session.php
│   ├── vacancy_sources.php
│   └── webpush.php
├── database/
│   ├── data/
│   │   └── municipios.csv
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_11_03_144228_create_jobs_table.php
│   │   ├── 2026_11_08_000001_add_geographic_fields_to_vacancies.php
│   │   ├── 2026_11_10_000001_create_municipalities_table.php
│   │   ├── 2026_11_10_000002_create_geography_import_status_table.php
│   │   ├── 2026_11_14_220000_add_vacancy_availability_monitoring.php
│   │   ├── 2026_11_15_000001_create_linkedin_post_candidates_table.php
│   │   ├── 2026_11_19_000001_expand_municipality_region_codes.php
│   │   ├── 2026_11_19_000001_move_linkedin_candidates_to_automatic_publication.php
│   │   ├── 2026_11_22_110000_create_linkedin_job_scans_table.php
│   │   ├── 2026_11_24_160000_add_email_application_channels_to_vacancies.php
│   │   ├── 2026_11_27_120000_add_source_classification_to_vacancies_table.php
│   │   ├── 2026_12_04_000001_create_push_notification_tables.php
│   │   ├── 2026_12_09_120000_create_ignored_source_jobs_table.php
│   │   ├── 2026_12_13_000000_create_workspaces_table.php
│   │   ├── 2026_12_14_000001_create_job_applications_table.php
│   │   ├── 2026_12_14_000002_create_integration_tables.php
│   │   └── 2026_12_15_000001_convert_application_tables_to_workspaces.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── VacancySeeder.php
│   └── .gitignore
├── docs/
│   ├── AplicativoPWA.md
│   ├── ArquiteturaEFluxoDeDados.md
│   ├── AtualizacoesRecentes.md
│   ├── AutomacaoETestes.md
│   ├── CandidaturasEKanban.md
│   ├── ColetaEIntegracaoDeVagas.md
│   ├── ColetaPublicacoesLinkedIn.md
│   ├── ConsentimentoEAtribuicao.md
│   ├── deteccao-de-redes-suspeitas.md
│   ├── EstruturaDoProjeto.md
│   ├── ExpiracaoDeAnuncios.md
│   ├── FontesGupyRecentes.md
│   ├── FontesIBMEMicrosoft.md
│   ├── FuncionalidadesDoPortal.md
│   ├── InstalacaoEConfiguracao.md
│   ├── IntegracaoAbler.md
│   ├── IntegracaoGitHubProjects.md
│   ├── LocalizacaoERegionalizacao.md
│   ├── NotificacoesEAnalytics.md
│   ├── PaginasDeErroPadronizadas.md
│   ├── RegrasDeElegibilidade.md
│   ├── ResponsabilidadeELimitacoes.md
│   ├── SegurancaDeRedeELocalizacao.md
│   ├── TecnologiasUtilizadas.md
│   ├── VerificacaoDeDisponibilidade.md
│   ├── VisaoGeralDaAplicacao.md
│   └── WorkflowsGitHubActions.md
├── ibge/
│   ├── extraido/
│   │   ├── DISTRITOS-SUBDISTRITOS_NOVOS_E_EXTINTOS_2025.ods
│   │   ├── DISTRITOS-SUBDISTRITOS_NOVOS_E_EXTINTOS_2025.xls
│   │   ├── RELATORIO_DTB_BRASIL_2025_DISTRITOS.ods
│   │   ├── RELATORIO_DTB_BRASIL_2025_DISTRITOS.xls
│   │   ├── RELATORIO_DTB_BRASIL_2025_MUNICIPIOS.ods
│   │   ├── RELATORIO_DTB_BRASIL_2025_MUNICIPIOS.xls
│   │   ├── RELATORIO_DTB_BRASIL_2025_SUBDISTRITOS.ods
│   │   └── RELATORIO_DTB_BRASIL_2025_SUBDISTRITOS.xls
│   └── DTB_2025.zip
├── legacy/
│   └── vacancy_sources.legacy.php
├── public/
│   ├── icons/
│   │   ├── apple-touch-icon.png
│   │   ├── icon-192.png
│   │   ├── icon-512.png
│   │   ├── icon-maskable-192.png
│   │   ├── icon-maskable-512.png
│   │   └── icon-maskable.svg
│   ├── js/
│   │   ├── analytics.js
│   │   └── push.js
│   ├── screenshots/
│   │   ├── celular.png
│   │   └── computador.png
│   ├── .htaccess
│   ├── favicon.ico
│   ├── favicon.svg
│   ├── index.php
│   ├── manifest.webmanifest
│   ├── offline.html
│   ├── robots.txt
│   └── sw.js
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── applications/
│       │   ├── create.blade.php
│       │   ├── fields.blade.php
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── errors/
│       │   ├── 400.blade.php
│       │   ├── 404.blade.php
│       │   ├── 405.blade.php
│       │   ├── 419.blade.php
│       │   ├── 429.blade.php
│       │   ├── 4xx.blade.php
│       │   ├── 500.blade.php
│       │   ├── 503.blade.php
│       │   ├── 5xx.blade.php
│       │   └── layout.blade.php
│       ├── integrations/
│       │   ├── board.blade.php
│       │   ├── index.blade.php
│       │   └── remote-boards.blade.php
│       ├── layouts/
│       │   ├── account.blade.php
│       │   └── app.blade.php
│       ├── network/
│       │   └── denied.blade.php
│       ├── partials/
│       │   ├── account-ui.blade.php
│       │   ├── flash.blade.php
│       │   ├── location-refresh.blade.php
│       │   ├── pwa-head.blade.php
│       │   └── pwa-register.blade.php
│       ├── vacancies/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       └── welcome.blade.php
├── routes/
│   ├── applications.php
│   ├── console.php
│   └── web.php
├── scripts/
│   ├── abler/
│   │   └── collect.mjs
│   ├── ibge/
│   │   └── import-dtb-2025.ps1
│   ├── linkedin/
│   │   ├── export-session.mjs
│   │   ├── export-session.test.mjs
│   │   ├── install-secondary-local-schedule.sh
│   │   ├── jobs.e2e.test.mjs
│   │   ├── jobs.mjs
│   │   ├── persistent-browser.mjs
│   │   ├── persistent-browser.test.mjs
│   │   ├── profile-cache.mjs
│   │   ├── profile-cache.test.mjs
│   │   ├── rate-limit.mjs
│   │   ├── rate-limit.test.mjs
│   │   ├── restore-session.mjs
│   │   ├── restore-session.test.mjs
│   │   ├── runtime.mjs
│   │   ├── runtime.test.mjs
│   │   ├── secondary-account.e2e.test.mjs
│   │   ├── secondary-account.mjs
│   │   ├── secondary-local-collect.mjs
│   │   ├── session-check.mjs
│   │   └── session-check.test.mjs
│   ├── simular-cidades.mjs
│   └── validate-prisma-neon-schema.py
├── storage/
│   ├── app/
│   │   ├── private/
│   │   │   └── .gitignore
│   │   ├── public/
│   │   │   └── .gitignore
│   │   └── .gitignore
│   ├── framework/
│   │   ├── cache/
│   │   │   ├── data/
│   │   │   │   └── .gitignore
│   │   │   ├── locks/
│   │   │   │   └── .gitignore
│   │   │   └── .gitignore
│   │   ├── sessions/
│   │   │   └── .gitignore
│   │   ├── testing/
│   │   │   └── .gitignore
│   │   ├── views/
│   │   │   └── .gitignore
│   │   └── .gitignore
│   └── logs/
│       └── .gitignore
├── tests/
│   ├── Concerns/
│   │   ├── BuildsVerifiedLocationSession.php
│   │   ├── ConfiguresNetworkSecurity.php
│   │   ├── FakesGitHub.php
│   │   └── SeedsGeography.php
│   ├── Feature/
│   │   ├── AblerSourceTest.php
│   │   ├── AbuseIpDbDetectorTest.php
│   │   ├── AshbySourceTest.php
│   │   ├── AvatureSourceTest.php
│   │   ├── BambooHrGlobalSourceTest.php
│   │   ├── BizneoSourceTest.php
│   │   ├── BradescoCsodSourceTest.php
│   │   ├── BreezyHrGlobalSourceTest.php
│   │   ├── BtgPactualSourceTest.php
│   │   ├── CheckVacancyLinksCommandTest.php
│   │   ├── CollectLinkedInPostsTest.php
│   │   ├── CompleoSourceTest.php
│   │   ├── ConveniaSourceTest.php
│   │   ├── CwiSourceTest.php
│   │   ├── DatabasePoolerConfigTest.php
│   │   ├── DerevoSourceTest.php
│   │   ├── DigitroSourceTest.php
│   │   ├── EightfoldSourceTest.php
│   │   ├── EluminiEnterSourceTest.php
│   │   ├── EmpregareSourceTest.php
│   │   ├── EmpregosComBrSourceTest.php
│   │   ├── ErrorPagesTest.php
│   │   ├── ExampleTest.php
│   │   ├── FactorialSourceTest.php
│   │   ├── ForceHttpsTest.php
│   │   ├── GeekHunterSourceTest.php
│   │   ├── GitHubOAuthTest.php
│   │   ├── GitHubProjectsTest.php
│   │   ├── GoogleCareersSourceTest.php
│   │   ├── GreenhouseSourceTest.php
│   │   ├── GupyCompanyCollectionTest.php
│   │   ├── GupyGlobalSourceTest.php
│   │   ├── GupySourceTest.php
│   │   ├── HandsOnCareerPageTest.php
│   │   ├── IbmSourceTest.php
│   │   ├── IgnoredJobRegistryTest.php
│   │   ├── InfoJobsSourceTest.php
│   │   ├── InhireGlobalSourceTest.php
│   │   ├── InhireKnownJobIdsTest.php
│   │   ├── InhireSourceTest.php
│   │   ├── IpListStoreTest.php
│   │   ├── IziRhSourceTest.php
│   │   ├── JobApplicationTest.php
│   │   ├── JobConvoSourceTest.php
│   │   ├── JobiiSourceTest.php
│   │   ├── JobylonSourceTest.php
│   │   ├── JournySourceTest.php
│   │   ├── LeverSourceTest.php
│   │   ├── LevtySourceTest.php
│   │   ├── LinkedInJobsRateLimitTest.php
│   │   ├── LinkedInJobsSourceTest.php
│   │   ├── LinkedInPostCandidateProcessorTest.php
│   │   ├── LinkedInPostEmailApplicationTest.php
│   │   ├── LinkedInPostSearchClientTest.php
│   │   ├── LinkedInRuntimeConfigTest.php
│   │   ├── LocationPermissionFlowTest.php
│   │   ├── LocationRefreshTest.php
│   │   ├── LocationSpoofingProtectionTest.php
│   │   ├── MicrosoftSourceTest.php
│   │   ├── MindsightSourceTest.php
│   │   ├── NetVagasSourceTest.php
│   │   ├── NetworkListsCommandTest.php
│   │   ├── NetworkReputationMiddlewareTest.php
│   │   ├── NortJobsSourceTest.php
│   │   ├── NovadataSourceTest.php
│   │   ├── OracleHcmSourceTest.php
│   │   ├── OutboundLinkTest.php
│   │   ├── OwnCareerPageSourceTest.php
│   │   ├── OzySourceTest.php
│   │   ├── PandapeSourceTest.php
│   │   ├── PersonioGlobalSourceTest.php
│   │   ├── PlooralSourceTest.php
│   │   ├── ProgramathorSourceTest.php
│   │   ├── PruneVacancyQueueTest.php
│   │   ├── PushNotificationTest.php
│   │   ├── PwaTest.php
│   │   ├── QuickinSourceTest.php
│   │   ├── RadancySourceTest.php
│   │   ├── RadarTecSourceTest.php
│   │   ├── RateLimitingTest.php
│   │   ├── RecrutAiSourceTest.php
│   │   ├── RegionalizationTest.php
│   │   ├── RipplingGlobalSourceTest.php
│   │   ├── RjEmpregosSourceTest.php
│   │   ├── SeniorHcmSourceTest.php
│   │   ├── SensediaSourceTest.php
│   │   ├── SmartRecruitersSourceTest.php
│   │   ├── SolidesSourceTest.php
│   │   ├── SuccessFactorsSourceTest.php
│   │   ├── TagguiRhSourceTest.php
│   │   ├── TalentbrandSourceTest.php
│   │   ├── TeamtailorSourceTest.php
│   │   ├── TotvsAtsSourceTest.php
│   │   ├── TrakstarHireGlobalSourceTest.php
│   │   ├── UtmAttributionTest.php
│   │   ├── VacanciesQueueReportTest.php
│   │   ├── VacancyControllerTest.php
│   │   ├── VacancyEmailApplicationTest.php
│   │   ├── VacancyImporterTest.php
│   │   ├── VacancyLinkCheckerTest.php
│   │   ├── VacancyVisibilityReportTest.php
│   │   ├── VagasSourceTest.php
│   │   ├── WelcomeAcceptanceTest.php
│   │   ├── WorkableSourceTest.php
│   │   ├── WorkdaySourceTest.php
│   │   ├── WorkspaceMigrationTest.php
│   │   └── ZohoRecruitSourceTest.php
│   ├── pwa/
│   │   ├── push-analytics.e2e.test.mjs
│   │   └── service-worker.e2e.test.mjs
│   ├── Unit/
│   │   ├── ExampleTest.php
│   │   ├── GeoLocationNormalizerTest.php
│   │   ├── IpRangeSetTest.php
│   │   ├── ListParserTest.php
│   │   ├── LocationProofTest.php
│   │   ├── LocationSpoofingDetectorTest.php
│   │   ├── NetworkPolicyTest.php
│   │   ├── PandapeSourceFilterTest.php
│   │   ├── SkipReasonCounterTest.php
│   │   ├── VacancyAvailabilityDetectorCoverageTest.php
│   │   ├── VacancyAvailabilityDetectorTest.php
│   │   ├── VacancyDuplicateDetectorTest.php
│   │   ├── VacancyEditorialFilterTest.php
│   │   ├── VacancyLocationFilterTest.php
│   │   ├── VacancySourceConfigFragmentsTest.php
│   │   └── WebPushCryptoTest.php
│   └── TestCase.php
├── .editorconfig
├── .env.example
├── .env.testing.example
├── .gitattributes
├── .gitignore
├── .npmrc
├── AGENTS.md
├── artisan
├── catalogo-empresas-carreiras.xlsx
├── CLAUDE.md
├── composer.json
├── composer.lock
├── Dockerfile
├── LICENSE
├── package-lock.json
├── package.json
├── phpunit.xml
├── README.md
├── render.yaml
└── vite.config.js
```
