# Candidaturas e Kanban

## O que é

Quem cria uma conta (nome, e-mail e senha) pode acompanhar candidaturas em um Kanban próprio. A busca de vagas continua aberta, sem conta. O TI Vagas não recebe currículos.

Etapas: Salva, Candidatura enviada, Teste técnico, Entrevista, Proposta e Encerrada.

Uma candidatura nasce pelo botão da página da vaga ou pelo registro manual. Ela guarda cópia própria de empresa, cargo, link, fonte e salário, e permanece quando o anúncio expira. A data da candidatura é preenchida quando o cartão entra em "Candidatura enviada", e pode ser editada.

## Arquitetura

O banco do TI Vagas é a fonte principal. Cada candidatura é registrada uma vez e pode ser enviada a um ou mais quadros externos, sempre por ação explícita.

| Peça | Papel |
|---|---|
| `job_applications` | Candidatura. |
| `integration_connections` | Conta externa e tokens cifrados. |
| `integration_boards` | Quadro escolhido e mapeamento de status. |
| `integration_items` | Vínculo candidatura ↔ item externo (ID, situação, data da sincronização). |
| `integration_logs` | Registro das operações. |
| `TaskBoardProvider` | Contrato de cada serviço externo. |
| `ApplicationSyncService` | Envio, atualização, prevenção de duplicação e falhas. |

Para adicionar Trello ou Jira: implementar `TaskBoardProvider`, registrar em `config/integrations.php` e criar o fluxo de autorização próprio do serviço. **Trello e Jira ainda não estão implementados.** As telas de integração hoje têm textos e botões específicos do GitHub, que precisarão ser generalizados junto com o segundo provedor.

## Sincronização

- Vai somente do TI Vagas para o serviço externo. Mudanças feitas lá não voltam.
- Mover ou editar um cartão atualiza apenas os quadros para os quais ele já foi enviado.
- A alteração local é salva mesmo se o serviço externo falhar; a falha aparece na candidatura, com o botão "Sincronizar novamente". Não há repetição automática.
- A sincronização roda dentro da própria requisição (não depende de worker de fila).
- Excluir uma candidatura não apaga itens externos.

## Segurança

- Tokens cifrados com `APP_KEY`. Trocar a chave sem `APP_PREVIOUS_KEYS` obriga todos a reconectar.
- Cada recurso é conferido contra o usuário logado; candidaturas usam UUID na URL.
- Cadastro, login e recuperação de senha têm limite de tentativas.
- Páginas de conta, Kanban e integrações não carregam Analytics nem anúncios.
- O link de redefinição de senha usa sempre `APP_URL`.
- Em "Excluir minha conta", os dados são apagados e o acesso ao GitHub é revogado.

## Antes de publicar

- Revisar o texto de termos e privacidade: o portal passa a armazenar dados pessoais (nome, e-mail, candidaturas e observações). Considerar a LGPD.
- Configurar o envio de e-mail (`MAIL_*`). Em produção com `MAIL_MAILER=log`, a recuperação de senha fica desativada.
- O plano gratuito do Render bloqueia as portas SMTP 25, 465 e 587 ([aviso](https://render.com/changelog/free-web-services-will-no-longer-allow-outbound-traffic-to-smtp-ports)). Nele, use um provedor com porta alternativa (como 2525) ou uma API de e-mail por HTTPS. Falhas de envio são registradas no log, sem aviso ao usuário.
- O e-mail informado no cadastro não é verificado.
- A aplicação confia em `X-Forwarded-Host` (configuração anterior a este módulo, em `bootstrap/app.php`). Vale restringir os hosts aceitos.
