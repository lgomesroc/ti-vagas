# Candidaturas e Kanban (sem login)

## O que é

O TI Vagas **não tem contas, e-mail nem senha**. Quem quer acompanhar uma vaga clica em "Acompanhar esta vaga" e ela vira um card no Kanban em "Minhas candidaturas". Dali, o card pode ser levado a um quadro externo (hoje, GitHub Projects) para continuar o acompanhamento no aplicativo que a pessoa já usa.

Etapas: Salva, Candidatura enviada, Teste técnico, Entrevista, Proposta e Encerrada. Também é possível registrar uma vaga de fora do portal.

## Como o navegador é identificado

- Na primeira ação que precisa guardar algo (acompanhar uma vaga ou conectar o GitHub), o servidor cria um **espaço anônimo** e grava no navegador o cookie `tv_workspace`: segredo aleatório de 48 caracteres, `HttpOnly`, `SameSite=Lax`, 2 anos. No banco fica apenas o hash SHA-256 do segredo.
- Quem tem o cookie acessa o espaço. Não há recuperação: **limpar os cookies, trocar de navegador ou de aparelho perde o acesso** às candidaturas e às conexões. O que já foi enviado ao GitHub continua lá.
- Nada é criado só por abrir as páginas. Sem nome, e-mail ou outro dado pessoal.
- "Apagar meus dados" (no Kanban) remove o espaço, as candidaturas e os vínculos, e revoga o acesso ao GitHub.

## Arquitetura

O banco do TI Vagas é a fonte principal. Cada candidatura é registrada uma vez e pode ser enviada a um ou mais quadros, sempre por ação explícita.

| Peça | Papel |
|---|---|
| `workspaces` | Espaço anônimo do navegador. |
| `job_applications` | Candidatura. |
| `integration_connections` | Conta externa e tokens cifrados. |
| `integration_boards` | Quadro escolhido e mapeamento de status. |
| `integration_items` | Vínculo candidatura ↔ item externo. |
| `integration_logs` | Registro das operações. |
| `CurrentWorkspace` | Localiza (ou cria, sob demanda) o espaço da requisição. |
| `TaskBoardProvider` | Contrato de cada serviço externo. |
| `ApplicationSyncService` | Envio, atualização, prevenção de duplicação e falhas. |

Para adicionar Trello ou Jira: implementar `TaskBoardProvider`, registrar em `config/integrations.php` e criar o fluxo de autorização do serviço. **Trello e Jira ainda não estão implementados**, e as telas de integração têm textos específicos do GitHub que precisarão ser generalizados.

## Levar as vagas para o quadro

- Pela página da candidatura: "Enviar ao GitHub Projects".
- Pelo Kanban: "Enviar todas" leva ao quadro escolhido as candidaturas que ainda não estão em nenhum quadro (até 50 por vez). Só acontece quando a pessoa clica.

## Sincronização

- Vai somente do TI Vagas para o serviço externo; mudanças feitas lá não voltam.
- Mover ou editar um card atualiza apenas os quadros para os quais ele já foi enviado.
- A alteração local é salva mesmo se o serviço externo falhar; a falha aparece na candidatura, com "Sincronizar novamente". Não há repetição automática.
- A sincronização roda dentro da própria requisição.
- Excluir uma candidatura não apaga itens externos.

## Segurança

- Tokens cifrados com `APP_KEY`. Trocar a chave sem `APP_PREVIOUS_KEYS` obriga todos a reconectar.
- Cada recurso é conferido contra o espaço do cookie; candidaturas usam UUID na URL.
- Páginas do Kanban e das integrações não carregam Analytics nem anúncios.
- Quem copiar o cookie de outra pessoa (por exemplo, com acesso ao aparelho) acessa o espaço dela. Não há senha para impedir isso.

## Antes de publicar

- Atualizar a política de privacidade: o portal passa a guardar um cookie funcional e as candidaturas e observações que a pessoa registrar (LGPD).
