# Pesquisa de integração — Rebase Jobs e InHire

**Data da pesquisa:** 02/12/2026  
**Repositório:** `lgomesroc/ti-vagas`  
**Branch:** `research/rebase-jobs-inhire`  
**Base:** `main` (somente leitura durante a pesquisa)

## Resumo executivo

- **InHire:** já existe integração no TI Vagas. O projeto possui um coletor global, adaptador por tenant, descoberta de tenants, deduplicação de IDs conhecidos, comando dedicado, workflow agendado e testes. Não criar um segundo coletor nem uma segunda identidade para a mesma plataforma.
- **Rebase Jobs:** oferece API REST e MCP, mas o uso da API exige conta autenticada, token pessoal e aceite específico de comunicações. Mais importante: os termos publicados proíbem usar o catálogo para republicar vagas ou alimentar outro serviço de vagas. Como o TI Vagas é um portal agregador, importar o catálogo do Rebase para o TI Vagas conflitaria diretamente com essa restrição. **Não implementar coleta, scraping, espelhamento ou ingestão do catálogo Rebase sem autorização escrita da Rebase.**
- **Caminho seguro:** usar esta pesquisa apenas como referência para identificar ATS/empresas e, quando houver evidência pública independente, integrar os sites de carreira oficiais dessas empresas diretamente, sem copiar dados, listas ou resultados do Rebase Jobs. Se a intenção for integrar o próprio catálogo Rebase, solicitar autorização/licença formal antes.

## 1. Rebase Jobs

### 1.1 O que é

O Rebase Jobs é um catálogo curado de vagas remotas de desenvolvimento e áreas relacionadas, voltado a pessoas que moram no Brasil e trabalham para empresas estrangeiras. Não é uma API pública irrestrita de vagas nem apenas um buscador genérico.

A documentação do catálogo informa que as vagas são obtidas nos sites de carreira das empresas, passam por critérios próprios de inclusão e são removidas quando desaparecem do site de origem, quando excedem o prazo de retenção ou quando são duplicadas. A varredura declarada ocorre diariamente às 06h e 18h (horário de Brasília).

Links oficiais:
- Catálogo: https://rebasedev.com.br/jobs/
- Como funciona: https://rebasedev.com.br/vagas/como-funciona
- API e MCP: https://rebasedev.com.br/jobs/api
- Documentação legível para agentes: https://rebasedev.com.br/jobs/llms.txt
- Termos: https://rebasedev.com.br/jobs/termos
- Privacidade: https://rebasedev.com.br/jobs/privacidade

### 1.2 API disponível

A documentação oficial descreve:
- `GET /api/v1/jobs`: busca por texto e filtros como título, empresa, skill e nível.
- `GET /api/v1/jobs/{slug}`: detalhe de uma vaga.
- `GET /api/v1/agent/jobs`: resultados com o texto completo de cada anúncio.
- `GET /api/v1/companies`: catálogo de empresas.
- `GET /api/v1/meta`: metadados do recorte e limites.
- `GET /api/v1/openapi.json`: contrato OpenAPI.
- MCP Streamable HTTP em `https://rebasedev.com.br/mcp`.

A API REST de catálogo exige `Authorization: Bearer <token pessoal>`. O token é criado no perfil após login com LinkedIn e aceite dos e-mails de Novidades da Rebase. A documentação informa limite de 60 chamadas por minuto por conta; a API devolve `X-RateLimit-Remaining` nas respostas autenticadas. O endpoint de metadados e o documento OpenAPI podem ser consultados sem token, mas isso não libera o catálogo completo.

### 1.3 Restrição contratual determinante

Os termos oficiais afirmam que a API/MCP e o catálogo devem ser usados pela pessoa titular da conta e proíbem, entre outros usos, copiar o catálogo para republicar, revender ou alimentar outro serviço de vagas.

O TI Vagas é justamente um serviço que reúne e publica oportunidades. Portanto, usar a API do Rebase Jobs para importar vagas para o TI Vagas não deve ser feito sem autorização formal, mesmo que a API esteja tecnicamente acessível ou que o acesso esteja gratuito durante o beta.

**Decisão técnica nesta branch:** não implementar coletor Rebase, não raspar HTML, não automatizar login/LinkedIn, não reutilizar token pessoal e não armazenar/replicar o catálogo do Rebase. A disponibilidade técnica da API não equivale a autorização de redistribuição.

### 1.4 Alternativa permitida a avaliar

É possível continuar ampliando a cobertura do TI Vagas por meio de fontes primárias:
1. Identificar empresas e seus ATS por pesquisa independente, fora de uma cópia do catálogo Rebase.
2. Localizar o site oficial de carreira de cada empresa.
3. Confirmar se existe endpoint/feed público ou página de vagas acessível sem credencial pessoal.
4. Implementar o adaptador diretamente para a fonte oficial, respeitando seus termos e limites.
5. Preservar a URL oficial de candidatura e aplicar os filtros editoriais próprios do TI Vagas.

Se a empresa só for descoberta por meio do catálogo Rebase, não importar a vaga ou a lista de empresas do catálogo. Buscar evidência independente ou solicitar autorização à Rebase.

## 2. InHire

### 2.1 Situação atual no TI Vagas

A integração InHire já está implementada em `main`. A revisão do código identificou:
- `app/Sources/InhireGlobalSource.php`: coletor global, com lista inicial de tenants e descoberta adicional por fontes legadas, URLs de vagas existentes e publicações/comentários do LinkedIn.
- `app/Sources/InhireSource.php`: adaptador que consulta cada tenant, obtém a página pública e os detalhes das vagas.
- `app/Services/VacancySourceFactory.php`: registra uma única instância `inhire-global`.
- `config/vacancy_sources.php`: configura limite de vagas por tenant e intervalo entre requisições.
- `app/Console/Commands/CollectInhireVacancies.php`: comando `php artisan vacancies:collect-inhire`.
- `.github/workflows/inhire.yml`: execução agendada quatro vezes ao dia, às 02h, 08h, 14h e 20h UTC-3, usando o banco Neon.
- `tests/Feature/InhireSourceTest.php`: cobre campos geográficos estruturados, remoto nacional, filtro de área, cabeçalhos e prevenção de consultas de detalhes para IDs já conhecidos.

A identidade lógica global é `inhire-global`; IDs externos são compostos por tenant e ID da vaga. O coletor consulta tenants individualmente, mas falhas isoladas não interrompem os demais.

### 2.2 API oficial e fluxo público

A documentação oficial descreve o endpoint:
- `GET https://api.inhire.app/job-posts/public/pages`
- Header obrigatório: `X-Tenant: <identificador-do-tenant>`
- Detalhe de vaga: `GET /job-posts/public/pages/{jobId}`

O tenant corresponde ao subdomínio do cliente, por exemplo `empresa.inhire.app` → `empresa`. A documentação informa que o endpoint retorna a página de carreira padrão com vagas publicadas. A API geral usa autenticação nas rotas protegidas, mas a página pública de carreira faz parte do fluxo público documentado.

Links oficiais:
- Documentação API: https://docs.inhire.com.br/
- Página pública de carreira: https://docs.inhire.com.br/api/obter-pagina-de-carreira/
- Autenticação e rotas anônimas: https://docs.inhire.com.br/guides/auth/

### 2.3 O que não fazer

- Não criar outra fonte chamada `interop` para consultar a mesma InHire.
- Não duplicar tenants nem importar os mesmos IDs sob outra identidade.
- Não criar uma nova rotina agendada concorrente sem necessidade.
- Não alterar a descoberta global sem testes de regressão.
- Não classificar senioridade dentro do adaptador InHire: a regra geral do TI Vagas continua responsável pela elegibilidade de nível.
- Não descartar uma vaga apenas porque o texto da fonte não informa senioridade; aplicar a política editorial central existente.

### 2.4 Próximas verificações recomendadas para InHire

Antes de qualquer alteração:
1. Executar o diagnóstico operacional do comando existente e registrar tenants consultados, recebidas, novas, atualizadas, ignoradas e falhas.
2. Comparar IDs por tenant e fontes existentes para localizar possíveis duplicidades entre InHire e outros ATS.
3. Conferir a lista de tenants conhecidos e validar individualmente se cada domínio ainda publica página pública.
4. Medir duração, falhas HTTP e taxa de vagas descartadas por área/localização.
5. Adicionar somente tenants descobertos por evidência verificável, preservando a identidade `inhire-global`.
6. Criar testes específicos para cada correção antes de alterar o coletor.

## 3. Decisão e escopo desta branch

Esta branch registra a investigação e mantém `main` e `developer` intactas.

| Item | Resultado |
|---|---|
| InHire | Já integrado; investigar cobertura e qualidade antes de modificar |
| Rebase Jobs API | Tecnicamente disponível com token pessoal |
| Rebase Jobs para alimentar o TI Vagas | Não implementar sem autorização escrita, devido aos termos de uso |
| Novos coletores nesta etapa | Nenhum |
| Deploy | Não executar |
| Merge | Não executar |

## 4. Fontes consultadas

- Rebase Jobs — como funciona: https://rebasedev.com.br/vagas/como-funciona
- Rebase Jobs — API/MCP: https://rebasedev.com.br/jobs/api
- Rebase Jobs — especificação e regras de acesso: https://rebasedev.com.br/jobs/llms.txt
- Rebase Jobs — termos de uso: https://rebasedev.com.br/jobs/termos
- InHire — documentação: https://docs.inhire.com.br/
- InHire — endpoint de página de carreira: https://docs.inhire.com.br/api/obter-pagina-de-carreira/
- InHire — autenticação: https://docs.inhire.com.br/guides/auth/
- TI Vagas — coletor global: `app/Sources/InhireGlobalSource.php`
- TI Vagas — adaptador: `app/Sources/InhireSource.php`
- TI Vagas — fábrica: `app/Services/VacancySourceFactory.php`
- TI Vagas — workflow: `.github/workflows/inhire.yml`
