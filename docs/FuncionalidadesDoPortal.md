# Funcionalidades do Portal

O TI Vagas reúne oportunidades efetivas de nível júnior em tecnologia, aplica filtros editoriais e direciona o visitante ao canal original de candidatura. Também oferece acompanhamento privado de candidaturas, sem exigir conta tradicional com e-mail e senha.

## Recursos disponíveis

- **Listagem de vagas:** consulta de oportunidades que passaram pelos critérios de importação e exibição.
- **Pesquisa:** busca por palavras-chave e paginação dos resultados.
- **Detalhes:** página individual com as informações disponíveis do anúncio.
- **Informações da oportunidade:** empresa, título, descrição, localidade, modalidade, tipo de contratação, salário e data original, conforme dados fornecidos pela fonte.
- **Candidatura externa:** link para o endereço original da empresa ou plataforma de recrutamento.
- **Regionalização:** vagas presenciais e híbridas são filtradas pela região validada no servidor.
- **Vagas remotas:** oportunidades compatíveis com atuação no Brasil podem ser exibidas nacionalmente.
- **Consentimento:** escolha sobre cookies não essenciais.
- **Aplicativo instalável (PWA):** instalação na tela inicial ou no computador, com página própria quando não há conexão.
- **Minhas candidaturas:** quadro privado para acompanhar vagas do portal e registrar oportunidades externas.
- **Integração com GitHub Projects:** conexão OAuth e envio explícito de candidaturas para quadros selecionados.

## Acompanhamento de candidaturas

O quadro utiliza um espaço anônimo associado ao navegador por cookie funcional. Não exige cadastro tradicional, e-mail ou senha. A perda do cookie pode impedir o acesso aos dados daquele espaço; não há recuperação por senha.

A pessoa pode acompanhar as etapas Salva, Candidatura enviada, Teste técnico, Entrevista, Proposta e Encerrada. O envio ao GitHub Projects é opcional e depende de ação explícita. A sincronização é unidirecional, do TI Vagas para o quadro externo. Trello e Jira não estão implementados.

Consulte [Candidaturas e Kanban](CandidaturasEKanban.md) para detalhes de arquitetura, segurança e limitações.

## Localização

A localização é solicitada pelo navegador e validada pelo servidor. Enquanto não houver uma posição válida, a listagem permanece limitada às vagas remotas nacionais.

A permissão pode ser negada ou revogada. Nesse caso, o portal volta ao modo limitado. A localização não é inferida pelo IP e parâmetros enviados pelo usuário não substituem a validação do servidor.

## Atualização e disponibilidade

As vagas são coletadas de fontes externas e normalizadas. Anúncios antigos são tratados pela política de expiração. Links de candidatura também passam por verificações periódicas, com estados `active`, `suspect` e `expired` e histórico das tentativas.

Esses mecanismos são sinais automatizados. Uma resposta inconclusiva não significa necessariamente que a vaga foi encerrada, e uma resposta positiva não garante que a candidatura ainda esteja disponível no momento da visita.

## Limites do serviço

- O portal não recebe currículos nem envia candidaturas a empregadores.
- Não cria perfis profissionais públicos nem banco de currículos.
- Não representa empresas ou plataformas de recrutamento.
- O quadro de candidaturas é privado e não equivale a uma conta tradicional recuperável por senha.
- Não garante que uma oportunidade esteja ativa, seja legítima ou resulte em contratação.
- Não transforma automaticamente uma vaga sem senioridade declarada em oportunidade comprovadamente júnior.

## Aplicativo instalável (PWA)

O TI Vagas pode ser instalado pelo botão de instalação quando o navegador oferece suporte ou pelo menu do navegador. O aplicativo abre em janela própria e segue as mesmas regras do site: termos, cookies, localização validada e filtros editoriais.

As vagas não ficam salvas no aparelho. Sem conexão, é exibida uma página informativa. Consulte [Aplicativo Progressivo (PWA)](AplicativoPWA.md).

## Fluxo de uso

1. O visitante lê as vagas sem precisar aceitar os termos; o aceite (na página de boas-vindas ou no aviso da própria página) libera candidatura, acompanhamento, localização e notificações.
2. Escolhe sua preferência de cookies não essenciais.
3. Autoriza ou não a localização no navegador.
4. Consulta oportunidades compatíveis com os critérios editoriais e regionais.
5. Abre os detalhes e segue para a página original de candidatura.
6. Opcionalmente, acompanha a oportunidade em Minhas candidaturas e conecta um quadro externo.

## Documentação relacionada

- [Visão Geral da Aplicação](VisaoGeralDaAplicacao.md)
- [Regras de Elegibilidade](RegrasDeElegibilidade.md)
- [Localização e Regionalização](LocalizacaoERegionalizacao.md)
- [Consentimento e atribuição de campanhas](ConsentimentoEAtribuicao.md)
- [Verificação de Disponibilidade das Vagas](VerificacaoDeDisponibilidade.md)
- [Candidaturas e Kanban](CandidaturasEKanban.md)
- [Responsabilidade e Limitações](ResponsabilidadeELimitacoes.md)
- [Aplicativo Progressivo (PWA)](AplicativoPWA.md)
