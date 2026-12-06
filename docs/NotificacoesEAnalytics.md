# Notificações Web Push e Analytics

## Diagnóstico que orientou a implementação

- Laravel 13 / PHP 8.3, PostgreSQL; Render (web + `schedule:work`) e GitHub Actions (coleta) no mesmo banco.
- PWA com `public/sw.js`, que não armazena HTML.
- Google Analytics 4 já integrado; tratado como cookie essencial de medição de audiência (sempre carregado).
- A elegibilidade das vagas ficava no `VacancyController`; foi movida para `App\Services\VacancyListing`, usada pelo site e pelas notificações.

## Notificações

### Funcionamento

1. O botão **Ativar notificações** aparece no cabeçalho depois do aceite dos termos. A permissão só é pedida no clique.
2. `php artisan push:send` roda de hora em hora pelo agendador e ao final do workflow `vacancies.yml`.
3. Entra no aviso a vaga ativa, importada nas últimas 48 h (`PUSH_IMPORT_WINDOW_HOURS`), publicada há no máximo 3 dias (`PUSH_MAX_PUBLICATION_AGE_DAYS`), posterior à inscrição e visível para a região do aparelho pelas mesmas regras do site.
4. Cada aparelho recebe no máximo uma mensagem agrupada a cada 6 h (`PUSH_MIN_INTERVAL_HOURS`). A tabela `push_deliveries` impede repetição.
5. Inscrições com resposta 404/410 ou prazo vencido são apagadas; recusas seguidas (400/413) apagam após 10 tentativas.

Remotas nacionais vão para todos. Presenciais, híbridas e sem modalidade só vão para quem teve a localização verificada na mesma região, confirmada nos últimos 30 dias (`PUSH_LOCATION_VALID_DAYS`). A região é atualizada quando a pessoa abre o portal.

Desativar a localização no navegador só chega à inscrição na próxima página aberta.

### Segurança e LGPD

- Rotas com CSRF, aceite dos termos e limite de requisições.
- Só são aceitos endpoints HTTPS dos serviços Google, Mozilla, Apple e Microsoft (`config/webpush.php`).
- Endpoint e chaves do aparelho são criptografados com `APP_KEY`. Não são gravados nome, e-mail, IP ou coordenadas.
- A chave privada VAPID existe apenas no ambiente do servidor.
- Criptografia (RFC 8291/8188) e VAPID (RFC 8292) usam o OpenSSL do PHP, sem dependência nova.

### Configuração

1. Gerar as chaves uma única vez: `php artisan push:vapid-keys`.
2. Definir `VAPID_PUBLIC_KEY`, `VAPID_PRIVATE_KEY` e `VAPID_SUBJECT` (`mailto:...`) **no Render e nos Secrets do GitHub Actions**, com os mesmos valores.
3. `APP_KEY` precisa ser igual nos dois ambientes.
4. A migration `2026_12_04_000001_create_push_notification_tables` cria `push_subscriptions` e `push_deliveries` (o Render já executa `migrate --force` na inicialização).
5. Publique o Render antes de a próxima execução do workflow, para as tabelas existirem.

Sem as variáveis VAPID o botão não aparece e `push:send` apenas informa que está desativado. Trocar as chaves invalida as inscrições existentes.

### Teste no celular

1. Android (Chrome): abra o site em HTTPS, aceite os termos e toque em **Ativar notificações** e **Permitir**.
2. iPhone/iPad (iOS 16.4+): primeiro **Compartilhar > Adicionar à Tela de Início**, abra pelo ícone e ative.
3. Depois que uma coleta trouxer vaga nova e elegível, rode `php artisan push:send` (ou aguarde o agendador). Vagas anteriores à ativação não geram aviso.
4. Toque na notificação: deve abrir a vaga ou a lista.
5. Toque em **Desativar notificações** e confirme que não chegam novos avisos.

## Analytics

### Escolha: manter o Google Analytics 4

O Cloudflare Web Analytics é gratuito e não usa cookies, mas a [FAQ oficial](https://developers.cloudflare.com/web-analytics/faq/index.md) informa que não há eventos personalizados nem registro de parâmetros UTM, o que impede medir candidaturas, filtros, instalações e notificações. O GA4 (plano gratuito) já estava no projeto. Nenhuma segunda ferramenta foi instalada.

O GA4 é tratado como cookie **essencial** de medição de audiência: carrega em todas as visitas sempre que `GOOGLE_ANALYTICS_ID` estiver configurado, sem depender do banner de cookies, para que os números reflitam a audiência total. Só os sinais de publicidade (`ad_storage`, `ad_user_data`, `ad_personalization`) e o Google AdSense continuam condicionados ao aceite. A classificação como essencial é uma decisão do projeto, divulgada no banner e na Política de Privacidade; a ANPD não a considera estritamente necessária (ver `docs/ConsentimentoEAtribuicao.md`).

### Eventos

| Evento | Parâmetros |
| --- | --- |
| `view_vacancy` | `vacancy_id`, `work_model` |
| `apply_click` | `vacancy_id` |
| `search_filter` | `has_search`, `has_company` (sim/nao) |
| `pwa_install` | nenhum |
| `notifications_enabled` | nenhum |
| `notifications_disabled` | nenhum |

O texto da busca e o nome da empresa são removidos de `page_location` e `page_referrer`. No GA4, desative "Pesquisa no site" na medição otimizada.

`pwa_install` depende do evento `appinstalled`, que o iOS não dispara.

### Onde ver no GA4

- Usuários, sessões e visualizações: Relatórios > Engajamento / Aquisição.
- LinkedIn, Google e direto: Aquisição de tráfego (origem/mídia).
- Celular, computador e tablet: Tecnologia > Categoria do dispositivo.
- Eventos: Engajamento > Eventos. Para ver os parâmetros, cadastre-os como dimensões personalizadas.

## Custos

Web Push e o plano padrão do GA4 não têm cobrança. Não há infraestrutura nova. O plano gratuito do Render hiberna, por isso o envio também roda no GitHub Actions.

## Testes

`php artisan test --testsuite=CI` e `npm run test:pwa`.
