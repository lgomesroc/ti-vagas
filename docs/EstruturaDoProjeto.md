# Estrutura do Projeto

Árvore gerada a partir dos caminhos versionados pelo Git. A listagem é recursiva e segue a mesma regra em todas as pastas:

1. Diretórios primeiro, em ordem alfabética;
2. Arquivos depois, em ordem alfabética.

A comparação alfabética não diferencia maiúsculas de minúsculas. A árvore não inclui dependências instaladas, caches, arquivos temporários ou conteúdo ignorado pelo Git.

- Branch de referência: `refactor/vacancy-sources-modular`
- Commit-base da branch: `2d47f2d0dd97b534314a6df3b789425ce8540a66`
- Diretórios versionados na árvore desta branch: **68**
- Arquivos versionados na árvore desta branch: **504**

## Inclusões e exclusões desde a estrutura documentada anteriormente

Comparação entre o snapshot anterior (`7b8ed01b5e5af50865491bab1d5436b6f129daa2`) e a versão de `main` usada como base desta branch (`2d47f2d0dd97b534314a6df3b789425ce8540a66`).

### Pastas

- Incluídas: nenhuma.
- Excluídas: nenhuma.

### Arquivos incluídos (18)

- `app/Sources/BambooHrGlobalSource.php`
- `app/Sources/BreezyHrGlobalSource.php`
- `app/Sources/EmpregosComBrSource.php`
- `app/Sources/InfoJobsSource.php`
- `app/Sources/PersonioGlobalSource.php`
- `app/Sources/RipplingGlobalSource.php`
- `app/Sources/SeniorHcmSource.php`
- `app/Sources/TrakstarHireGlobalSource.php`
- `LICENSE`
- `tests/Feature/BambooHrGlobalSourceTest.php`
- `tests/Feature/BreezyHrGlobalSourceTest.php`
- `tests/Feature/EmpregosComBrSourceTest.php`
- `tests/Feature/InfoJobsSourceTest.php`
- `tests/Feature/InhireGlobalSourceTest.php`
- `tests/Feature/PersonioGlobalSourceTest.php`
- `tests/Feature/RipplingGlobalSourceTest.php`
- `tests/Feature/SeniorHcmSourceTest.php`
- `tests/Feature/TrakstarHireGlobalSourceTest.php`

### Arquivos excluídos (3)

- `.github/workflows/linkedin-session-monitor.yml`
- `.github/workflows/run-neon-migrations-once.yml`
- `.github/workflows/run-production-migrations.yml`

## Alterações introduzidas nesta branch

- Nova pasta: `config/vacancy_source_fragments/`.
- 58 fragmentos PHP, um para cada chave de primeiro nível de `config/vacancy_sources.php`.
- Novo `config/vacancy_source_fragments/README.md`, explicando que os fragmentos são preparatórios e ainda não são carregados pela aplicação.
- Novo teste `tests/Unit/VacancySourceConfigFragmentsTest.php`, que compara os fragmentos com o arquivo original.
- Este documento foi atualizado para refletir a árvore real e registrar inclusões/exclusões.
- Arquivos novos nesta branch: **59**.
- Arquivos excluídos nesta branch: **nenhum**.
- Pastas excluídas nesta branch: **nenhuma**.
- O arquivo `config/vacancy_sources.php` continua sendo a configuração efetivamente utilizada pelo projeto; os fragmentos permanecem preparatórios.
- A integração Convenia adiciona um adaptador de páginas públicas baseado em `JobPosting` JSON-LD e registra a Atomic Solutions como primeiro tenant.

## Árvore atual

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
│       ├── linkedin-jobs-brq.yml
│       ├── linkedin-jobs-cast.yml
│       ├── linkedin-jobs-gft.yml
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
│   │       ├── ResolveVacancyMunicipalities.php
│   │       ├── ReviewLinkedInPosts.php
│   │       ├── SendPushNotifications.php
│   │       ├── UpdateLinkedInPostCandidate.php
│   │       ├── UpdateNetworkLists.php
│   │       └── VacancyQueueSize.php
│   ├── Contracts/
│   │   ├── NetworkDetector.php
│   │   └── VacancySource.php
│   ├── Exceptions/
│   │   └── SourceRateLimitedException.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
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
│   ├── Jobs/
│   │   ├── FetchLinkedInJobsJob.php
│   │   └── FetchVacancySourceJob.php
│   ├── Models/
│   │   ├── Job.php
│   │   ├── LinkedInJobScan.php
│   │   ├── LinkedInPostCandidate.php
│   │   ├── Municipality.php
│   │   ├── PushSubscription.php
│   │   ├── User.php
│   │   ├── Vacancy.php
│   │   └── VacancyAvailabilityCheck.php
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   ├── Services/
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
│   │   └── VacancySourceFactory.php
│   ├── Sources/
│   │   ├── AblerSource.php
│   │   ├── AshbySource.php
│   │   ├── BambooHrGlobalSource.php
│   │   ├── BizneoSource.php
│   │   ├── BneSource.php
│   │   ├── BradescoCsodSource.php
│   │   ├── BreezyHrGlobalSource.php
│   │   ├── BtgPactualSource.php
│   │   ├── CompleoSource.php
│   │   ├── CwiSource.php
│   │   ├── DerevoSource.php
│   │   ├── DigitroSource.php
│   │   ├── EightfoldSource.php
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
│   │   ├── JobConvoSource.php
│   │   ├── JobylonSource.php
│   │   ├── JournySource.php
│   │   ├── LeverSource.php
│   │   ├── LevtySource.php
│   │   ├── LinkedInJobsSource.php
│   │   ├── MicrosoftSource.php
│   │   ├── MindsightSource.php
│   │   ├── NerdinSource.php
│   │   ├── NetVagasSource.php
│   │   ├── NortJobsSource.php
│   │   ├── OracleHcmSource.php
│   │   ├── OwnCareerPageSource.php
│   │   ├── ConveniaSource.php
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
│   │   ├── TalentbrandSource.php
│   │   ├── TeamtailorSource.php
│   │   ├── TotvsAtsSource.php
│   │   ├── TrakstarHireGlobalSource.php
│   │   ├── VagasSource.php
│   │   ├── WorkableSource.php
│   │   ├── WorkdaySource.php
│   │   └── ZohoRecruitSource.php
│   └── Support/
│       └── OutboundLink.php
├── bootstrap/
│   ├── cache/
│   │   └── .gitignore
│   ├── app.php
│   └── providers.php
├── config/
│   ├── vacancy_sources/
│   │   ├── abler.php
│   │   ├── ashby.php
│   │   ├── bamboohr.php
│   │   ├── bizneo.php
│   │   ├── bne.php
│   │   ├── bradesco_csod.php
│   │   ├── breezy_hr.php
│   │   ├── compleo.php
│   │   ├── cwi.php
│   │   ├── derevo.php
│   │   ├── digitro.php
│   │   ├── eightfold.php
│   │   ├── empregos_com_br.php
│   │   ├── factorial.php
│   │   ├── geekhunter.php
│   │   ├── google_careers.php
│   │   ├── greenhouse.php
│   │   ├── gupy.php
│   │   ├── ibm.php
│   │   ├── infojobs.php
│   │   ├── inhire.php
│   │   ├── jobconvo.php
│   │   ├── jobylon.php
│   │   ├── journy.php
│   │   ├── lever.php
│   │   ├── levty.php
│   │   ├── microsoft.php
│   │   ├── mindsight.php
│   │   ├── convenia.php
│   │   ├── nerdin.php
│   │   ├── netvagas.php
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
│   │   └── 2026_12_04_000001_create_push_notification_tables.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── VacancySeeder.php
│   └── .gitignore
├── docs/
│   ├── AplicativoPWA.md
│   ├── ArquiteturaEFluxoDeDados.md
│   ├── AtualizacoesRecentes.md
│   ├── AutomacaoETestes.md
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
│       ├── layouts/
│       │   └── app.blade.php
│       ├── network/
│       │   └── denied.blade.php
│       ├── partials/
│       │   ├── location-refresh.blade.php
│       │   ├── pwa-head.blade.php
│       │   └── pwa-register.blade.php
│       ├── vacancies/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       └── welcome.blade.php
├── routes/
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
│   │   └── SeedsGeography.php
│   ├── Feature/
│   │   ├── AblerSourceTest.php
│   │   ├── AbuseIpDbDetectorTest.php
│   │   ├── AshbySourceTest.php
│   │   ├── BambooHrGlobalSourceTest.php
│   │   ├── BizneoSourceTest.php
│   │   ├── BradescoCsodSourceTest.php
│   │   ├── BreezyHrGlobalSourceTest.php
│   │   ├── BtgPactualSourceTest.php
│   │   ├── CollectLinkedInPostsTest.php
│   │   ├── CompleoSourceTest.php
│   │   ├── CwiSourceTest.php
│   │   ├── DerevoSourceTest.php
│   │   ├── DigitroSourceTest.php
│   │   ├── EightfoldSourceTest.php
│   │   ├── EmpregosComBrSourceTest.php
│   │   ├── ErrorPagesTest.php
│   │   ├── ExampleTest.php
│   │   ├── FactorialSourceTest.php
│   │   ├── ForceHttpsTest.php
│   │   ├── GeekHunterSourceTest.php
│   │   ├── GoogleCareersSourceTest.php
│   │   ├── GreenhouseSourceTest.php
│   │   ├── GupyCompanyCollectionTest.php
│   │   ├── GupyGlobalSourceTest.php
│   │   ├── GupySourceTest.php
│   │   ├── IbmSourceTest.php
│   │   ├── InfoJobsSourceTest.php
│   │   ├── InhireGlobalSourceTest.php
│   │   ├── InhireSourceTest.php
│   │   ├── IpListStoreTest.php
│   │   ├── JobConvoSourceTest.php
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
│   │   ├── OracleHcmSourceTest.php
│   │   ├── OutboundLinkTest.php
│   │   ├── OwnCareerPageSourceTest.php
│   │   ├── ConveniaSourceTest.php
│   │   ├── OzySourceTest.php
│   │   ├── PandapeSourceTest.php
│   │   ├── PersonioGlobalSourceTest.php
│   │   ├── PlooralSourceTest.php
│   │   ├── ProgramathorSourceTest.php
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
│   │   ├── TalentbrandSourceTest.php
│   │   ├── TeamtailorSourceTest.php
│   │   ├── TotvsAtsSourceTest.php
│   │   ├── TrakstarHireGlobalSourceTest.php
│   │   ├── UtmAttributionTest.php
│   │   ├── VacancyControllerTest.php
│   │   ├── VacancyEmailApplicationTest.php
│   │   ├── VacancyImporterTest.php
│   │   ├── VacancyLinkCheckerTest.php
│   │   ├── VagasSourceTest.php
│   │   ├── WelcomeAcceptanceTest.php
│   │   ├── WorkableSourceTest.php
│   │   ├── WorkdaySourceTest.php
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
