# Integração GitHub Projects (v2)

Envia candidaturas como **Draft Issues** para um Project v2 e mantém o campo Status atualizado. Não usa Projects clássicos, não cria Issues e não exige repositório.

## Por que há duas aplicações

| Opção | Alcança | Permissões |
|---|---|---|
| OAuth App | Projects pessoais e de organizações | escopos `project` e `read:org` |
| GitHub App (User Authorization Flow) | Projects de organizações onde foi instalada | organização: Projects (leitura e escrita) |

Há relatos consistentes de que uma GitHub App não acessa Projects de conta pessoal (por exemplo, [este](https://dev.to/mfauveau/why-your-github-app-cant-see-your-personal-projects-4d39)); confirme na homologação. Nenhuma das opções pede o escopo `repo`. As duas são aplicações do TI Vagas: a pessoa não cadastra nada nem precisa de conta no TI Vagas. Cada uma só aparece na tela quando suas variáveis estão preenchidas.

## Cadastrar a OAuth App

1. GitHub → Settings → Developer settings → OAuth Apps → **New OAuth App**.
2. Homepage URL: `https://ti-vagas.lucianorocha.dev.br`.
3. Authorization callback URL: `https://ti-vagas.lucianorocha.dev.br/integracoes/github/callback`.
4. Gere um **client secret** e preencha `GITHUB_OAUTH_CLIENT_ID` e `GITHUB_OAUTH_CLIENT_SECRET`.

## Cadastrar a GitHub App

1. Developer settings → GitHub Apps → **New GitHub App**.
2. Callback URL: a mesma acima.
3. Marque **Expire user authorization tokens**. Deixe desmarcado *Request user authorization (OAuth) during installation*.
4. Webhook: desmarque **Active**.
5. Organization permissions → **Projects: Read and write**. Nenhuma permissão de repositório.
6. Onde instalar: **Any account**.
7. Preencha `GITHUB_APP_CLIENT_ID` (é o Client ID, não o App ID), `GITHUB_APP_CLIENT_SECRET` e `GITHUB_APP_SLUG`.
8. Cada organização precisa instalar a aplicação.

Para desenvolvimento, cadastre aplicações separadas com `http://localhost:8000/integracoes/github/callback` e use o mesmo endereço em `APP_URL`.

Depois: `php artisan migrate` e, se a configuração estiver em cache, `php artisan config:cache`.

## Comportamento

- **Autorização:** Authorization Code com PKCE; `state` aleatório, de uso único, preso à sessão e ao navegador (espaço anônimo), válido por 10 minutos.
- **Tokens:** cifrados; renovados quando têm expiração. Token recusado marca a conexão para reconectar.
- **Desconectar:** revoga no GitHub (a autorização inteira, ou só o token se outro navegador usa o mesmo usuário GitHub) e apaga os tokens.
- **Criar projeto:** só a pedido. Somente no projeto recém-criado as opções de Status são substituídas pelas etapas do Kanban.
- **Projetos existentes:** colunas nunca são alteradas. Nomes claramente equivalentes são mapeados sozinhos; o usuário ajusta os demais.
- **Projetos públicos:** exigem confirmação, pois salário e observações ficariam visíveis. Se um projeto privado virar público, o envio de conteúdo é bloqueado até nova confirmação.
- **Duplicação:** um item por candidatura e projeto. Após falha ambígua, o item é procurado pelo link de referência antes de criar outro.
- **Edição:** salvar a candidatura no TI Vagas sobrescreve título e descrição do Draft Issue.
- **Draft convertido em Issue:** o status continua sincronizando; a edição de conteúdo falha e é informada.
- **Rate limit:** respeita `Retry-After` e `X-RateLimit-Reset`, pausa novas chamadas até o prazo e espera 1 s entre mutations.
- **Limite de leitura:** até 20 páginas por consulta (2.000 itens).

## Testes

```bash
php artisan test --filter='GitHub|JobApplication'
```

Usam um GitHub falso; nenhuma requisição sai da máquina.

## Homologação com conta real (pendente)

Nenhum passo abaixo foi executado contra o GitHub.

- [ ] Conectar uma conta pessoal pela OAuth App.
- [ ] Ver projetos pessoais e de uma organização.
- [ ] Organização com restrição de OAuth Apps: conferir o aviso e, depois da aprovação, a listagem.
- [ ] Criar "Minhas Candidaturas — TI Vagas" e conferir as colunas.
- [ ] Selecionar um projeto existente e ajustar o mapeamento.
- [ ] Enviar uma candidatura e conferir o Draft Issue.
- [ ] Mover o cartão e conferir o Status no GitHub.
- [ ] Editar as observações e conferir a descrição.
- [ ] Apagar o item no GitHub, mover o cartão e reenviar.
- [ ] Desconectar e conferir em github.com/settings/applications.
- [ ] GitHub App: instalar em uma organização, conectar, listar, enviar e mover.
- [ ] GitHub App: confirmar se Projects pessoais ficam mesmo inacessíveis.
- [ ] GitHub App: aguardar a expiração do token (8 h) e confirmar a renovação.
