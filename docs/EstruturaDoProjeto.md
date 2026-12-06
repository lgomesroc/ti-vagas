# Estrutura do Projeto

Árvore de diretórios e arquivos versionados no commit-base da branch `main`, atualizada nesta alteração para incluir também o arquivo `LICENSE` que será adicionado nesta branch.

**Ordenação aplicada recursivamente em cada pasta:**
1. Diretórios primeiro, em ordem alfabética;
2. Em seguida, os arquivos, em ordem alfabética.

A comparação alfabética não diferencia maiúsculas de minúsculas. A árvore inclui somente conteúdo versionado pelo Git; dependências instaladas, arquivos temporários, caches e segredos ignorados pelo repositório não aparecem.

- Branch de referência: `main`
- Commit-base: `7b8ed01b5e5af50865491bab1d5436b6f129daa2`
- Diretórios: 67
- Arquivos: 431

```text
├── .github/
│   └── workflows/
│       ├── abler.yml
│       ├── ci.yml
│       ├── copy-prisma-to-neon.yml
│       ├── gupy.yml
│       ├── import-ey-production.yml
│       ├── inhire.yml
│       ├── linkedin-jobs-basis.yml
│       ├── linkedin-jobs-brq.yml
│       ├── linkedin-jobs-cast.yml
│       ├── linkedin-jobs-gft.yml
│       ├── linkedin-jobs.yml
│       ├── linkedin-posts-ci.yml
│       ├── linkedin-posts.yml
│       ├── linkedin-secondary-search.yml
│       ├── linkedin-session-monitor.yml
│       ├── run-neon-migrations-once.yml
│       ├── run-production-migrations.yml
│       └── vacancies.yml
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
│   │   ├── BizneoSource.php
│   │   ├── BneSource.php
│   │   ├── BradescoCsodSource.php
│   │   ├── BtgPactualSource.php
│   │   ├── CompleoSource.php
│   │   ├── CwiSource.php
│   │   ├── DerevoSource.php
│   │   ├── DigitroSource.php
│   │   ├── EightfoldSource.php
│   │   ├── FactorialSource.php
│   │   ├── GeekHunterSource.php
│   │   ├── GoogleCareersSource.php
│   │   ├── GreenhouseSource.php
│   │   ├── GupyCompanySource.php
│   │   ├── GupyGlobalSource.php
│   │   ├── GupySource.php
│   │   ├── IbmSource.php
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
│   │   ├── OzySource.php
│   │   ├── PandapeSource.php
│   │   ├── PlooralSource.php
│   │   ├── ProgramathorSource.php
│   │   ├── QuickinSource.php
│   │   ├── RadancySource.php
│   │   ├── RadarTecSource.php
│   │   ├── RecrutAiSource.php
│   │   ├── RioVagasSource.php
│   │   ├── RjEmpregosSource.php
│   │   ├── SensediaSource.php
│   │   ├── SmartRecruitersSource.php
│   │   ├── SolidesSource.php
│   │   ├── SuccessFactorsSource.php
│   │   ├── TalentbrandSource.php
│   │   ├── TeamtailorSource.php
│   │   ├── TotvsAtsSource.php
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
│   │   ├── BizneoSourceTest.php
│   │   ├── BradescoCsodSourceTest.php
│   │   ├── BtgPactualSourceTest.php
│   │   ├── CollectLinkedInPostsTest.php
│   │   ├── CompleoSourceTest.php
│   │   ├── CwiSourceTest.php
│   │   ├── DerevoSourceTest.php
│   │   ├── DigitroSourceTest.php
│   │   ├── EightfoldSourceTest.php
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
│   │   ├── OzySourceTest.php
│   │   ├── PandapeSourceTest.php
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
│   │   ├── RjEmpregosSourceTest.php
│   │   ├── SensediaSourceTest.php
│   │   ├── SmartRecruitersSourceTest.php
│   │   ├── SolidesSourceTest.php
│   │   ├── SuccessFactorsSourceTest.php
│   │   ├── TalentbrandSourceTest.php
│   │   ├── TeamtailorSourceTest.php
│   │   ├── TotvsAtsSourceTest.php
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

Para regenerar a árvore localmente, use `git ls-files` e ordene recursivamente os diretórios antes dos arquivos, ambos alfabeticamente. Atualize também os totais e o commit de referência quando a árvore for revisada.
