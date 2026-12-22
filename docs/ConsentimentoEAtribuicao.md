# Consentimento e atribuição de campanhas

## Aceite dos termos

A leitura da listagem (`/`) e das páginas de vaga (`/vagas/{id}`) é pública, para visitantes e buscadores; essas páginas exibem o aviso de termos sem bloquear o conteúdo. Candidatura (link externo, e-mail de contato e acompanhamento), notificações, localização, candidaturas e integrações dependem do aceite dos termos, feito na página de boas-vindas ou no próprio aviso. O aceite é mantido na sessão e em cookie persistente; uma nova versão dos termos pode exigir novo aceite. O portal não recebe candidaturas nem atua como intermediário entre candidato e empresa.

## Google Analytics essencial e cookies não essenciais (Consent Mode v2)

O aceite dos termos e a escolha sobre cookies não essenciais são decisões separadas. Rejeitar cookies não essenciais não impede a navegação.

**Decisão do projeto:** o Google Analytics 4 é tratado como cookie **essencial** de medição de audiência. Ele é carregado em todas as visitas (inclusive na página de boas-vindas e antes de qualquer escolha) e o sinal analytics_storage do Consent Mode v2 é definido como autorizado por padrão. Isso garante a medição da audiência total, necessária para negociar com empresas parceiras. O banner e a Política de Privacidade informam isso de forma explícita.

Atenção: a ANPD, no Guia Orientativo de Cookies e Proteção de Dados Pessoais, não classifica cookies de análise de audiência como estritamente necessários; a classificação como essencial é uma escolha do controlador e carrega risco de questionamento regulatório. Por isso a transparência no banner e na política é obrigatória, e qualquer mudança de finalidade deve ser refletida nesses textos.

Antes de qualquer tag do Google ser carregada, o portal define como negados os sinais ad_storage, ad_user_data e ad_personalization. Se o visitante aceitar os cookies não essenciais, o portal atualiza esses três sinais para autorizados. Se rejeitar ou ainda não tiver escolhido, eles permanecem negados. O código do Google AdSense continua bloqueado até o aceite dos cookies não essenciais.

Não confunda o aceite dos termos com o consentimento para análise e publicidade: um não substitui o outro.

## Atribuição UTM

O middleware CaptureUtmParameters captura a primeira origem de campanha identificada pelos parâmetros UTM suportados. Os valores são sanitizados e limitados antes de serem armazenados na sessão.

A primeira origem identificada é preservada durante a sessão; parâmetros posteriores não a substituem. Os dados de atribuição são enviados ao Google Analytics em todas as visitas, pois a medição de audiência é essencial; os sinais de publicidade seguem o Consent Mode.

## UTM nos links de saída

Links que levam para outros sites recebem utm_source=ti-vagas.lucianorocha.dev.br, para que o destino identifique que a visita veio do portal. Exemplo: https://exemplo.com/vaga?id=10&utm_source=ti-vagas.lucianorocha.dev.br.

- Parâmetros e âncoras já existentes no endereço são preservados; um utm_source anterior é substituído.
- Links internos, mailto:, tel: e âncoras não são alterados.
- O endereço salvo no banco não muda: a marcação ocorre apenas na exibição.
- O valor é definido por OUTBOUND_UTM; deixá-lo vazio desativa a marcação.
- Ao criar um novo link externo em uma view, usar App\\Support\\OutboundLink::tag($url).
- utm_source é o parâmetro padrão de origem, reconhecido por ferramentas como o Google Analytics do site de destino.

## Cuidados de implementação

- Definir ad_storage, ad_user_data e ad_personalization como negados e analytics_storage como autorizado (essencial) antes de carregar qualquer tag do Google.
- Atualizar os sinais de publicidade para autorizados somente quando o visitante aceitar os cookies não essenciais.
- Manter o banner e a Política de Privacidade alinhados com o tratamento do Analytics como essencial.
- Não carregar o Google AdSense antes do aceite.
- Não condicionar o funcionamento básico do portal ao aceite de publicidade ou análise.
- Não substituir a primeira origem UTM por parâmetros encontrados em navegações posteriores.
- Não registrar valores UTM sem sanitização ou sem os limites definidos na implementação.

## Código relacionado

- Middleware: app/Http/Middleware/CaptureUtmParameters.php e app/Http/Middleware/EnsureWelcomeAccepted.php.
- Links de saída: app/Support/OutboundLink.php e config/app.php.
- Configuração de serviços: config/services.php.
- Consentimento e tags: resources/views/layouts/app.blade.php e resources/views/welcome.blade.php.

A implementação pode evoluir; confira o código versionado antes de alterar nomes de parâmetros, duração dos cookies ou comportamento de consentimento.
