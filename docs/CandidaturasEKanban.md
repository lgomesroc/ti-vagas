# Candidaturas e Kanban

## Visão geral

O TI Vagas oferece acompanhamento privado de candidaturas sem exigir cadastro tradicional, e-mail ou senha. Ao acompanhar uma oportunidade, o sistema cria sob demanda um espaço anônimo vinculado ao navegador. A pessoa pode acompanhar vagas do portal e registrar candidaturas externas.

O quadro local utiliza as etapas: **Salva**, **Candidatura enviada**, **Teste técnico**, **Entrevista**, **Proposta** e **Encerrada**.

## Identificação e privacidade do espaço

- O espaço é identificado pelo cookie funcional `tv_workspace`, criado quando a pessoa realiza uma ação que precisa persistir dados.
- O cookie é `HttpOnly`, `SameSite=Lax` e tem validade de dois anos. O banco armazena o hash SHA-256 do segredo, não o valor em texto puro.
- Não há recuperação de acesso por e-mail ou senha. Limpar os cookies, trocar de navegador ou aparelho pode tornar o espaço inacessível.
- O recurso **Apagar meus dados** remove o espaço e os dados locais associados, além de revogar conexões externas vinculadas.
- O quadro e as páginas de integração não devem carregar Analytics nem publicidade.

## Componentes principais

| Componente | Responsabilidade |
|---|---|
| `Workspace` e `CurrentWorkspace` | Persistência e resolução do espaço anônimo da requisição. |
| `JobApplication` | Registro local da candidatura e seu estágio. |
| `ApplicationCard` | Objeto de dados enviado aos provedores externos. |
| `IntegrationConnection` | Conexão autorizada e credenciais externas cifradas. |
| `IntegrationBoard` | Quadro remoto selecionado e configuração de status. |
| `IntegrationItem` | Vínculo entre candidatura local e item remoto. |
| `IntegrationLog` | Histórico operacional das integrações. |
| `TaskBoardProvider` | Contrato comum para provedores de quadros. |
| `ProviderRegistry` | Registro e resolução dos provedores disponíveis. |
| `ApplicationSyncService` | Envio e atualização explícitos, prevenção de duplicidade e tratamento de falhas. |

As rotas de candidaturas ficam organizadas em `routes/applications.php`; os controladores e serviços relacionados estão em `app/Http/Controllers`, `app/Integrations` e `app/Services/Applications`.

## Integrações externas

O provedor implementado é **GitHub Projects**, com autorização OAuth e seleção de quadros. O contrato foi desenhado para permitir outros provedores, mas isso não significa que eles já estejam disponíveis: Trello e Jira ainda não estão implementados.

A autorização e a sincronização são iniciadas pela pessoa usuária. O TI Vagas não envia candidaturas automaticamente a empregadores.

## Envio e sincronização

- Uma candidatura pode ser enviada individualmente ao quadro selecionado.
- A ação **Enviar todas** envia, mediante clique explícito, até 50 candidaturas ainda não vinculadas ao quadro escolhido.
- A sincronização é unidirecional: TI Vagas → provedor externo. Alterações feitas no quadro externo não são importadas de volta.
- Atualizações locais podem ser propagadas aos itens remotos já vinculados.
- Se o provedor falhar, o registro local é preservado e a interface permite tentar novamente; não se deve presumir repetição automática.
- Excluir uma candidatura local não apaga automaticamente o item remoto.

## Segurança

- Tokens de integração são cifrados com `APP_KEY`.
- A autorização dos recursos é validada contra o espaço anônimo da requisição.
- URLs de candidaturas utilizam identificadores UUID.
- A perda do cookie implica perda de acesso ao espaço, pois não existe fluxo de recuperação por senha.
- Quem obtiver o cookie poderá acessar o espaço correspondente; por isso, não compartilhe cookies nem sessões do navegador.

## Privacidade e publicação

A política de privacidade deve explicar o cookie funcional, os dados de candidaturas e observações informadas pela pessoa, a conexão com serviços externos e os mecanismos para apagar os dados. Consulte também os documentos de consentimento e responsabilidade do portal.
