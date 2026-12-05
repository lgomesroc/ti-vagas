# Consentimento e atribuição de campanhas

## Aceite dos termos

O acesso ao portal depende do aceite dos termos apresentados na página de boas-vindas. O aceite é mantido na sessão e em cookie persistente; uma nova versão dos termos pode exigir novo aceite. O portal não recebe candidaturas nem atua como intermediário entre candidato e empresa.

## Cookies não essenciais e Google Consent Mode v2

O aceite dos termos e a escolha sobre cookies não essenciais são decisões separadas. Rejeitar cookies não essenciais não impede a navegação.

O Google Analytics 4 utiliza o Google Consent Mode v2 em modo avançado. Antes de qualquer tag do Google ser carregada, o portal define como negados os sinais analytics_storage, ad_storage, ad_user_data e ad_personalization. Se o visitante aceitar os cookies não essenciais, o portal atualiza os quatro sinais para autorizados. Se rejeitar ou ainda não tiver escolhido, eles permanecem negados.

Com os sinais negados, a tag do Google Analytics ainda pode enviar sinais limitados sem cookies para medição e eventual modelagem, conforme a disponibilidade e os critérios do Google. Isso não equivale a autorização para armazenar cookies de análise ou publicidade. O código do Google AdSense continua bloqueado até o aceite dos cookies não essenciais.

Não confunda o aceite dos termos com o consentimento para análise e publicidade: um não substitui o outro.

## Atribuição UTM

O middleware CaptureUtmParameters captura a primeira origem de campanha identificada pelos parâmetros UTM suportados. Os valores são sanitizados e limitados antes de serem armazenados na sessão.

A primeira origem identificada é preservada durante a sessão; parâmetros posteriores não a substituem. O envio dos dados de atribuição ao Google Analytics depende do consentimento concedido e dos sinais aplicados pelo Consent Mode.

## UTM nos links de saída

Links que levam para outros sites recebem utm_source=ti-vagas.lucianorocha.dev.br, para que o destino identifique que a visita veio do portal. Exemplo: https://exemplo.com/vaga?id=10&utm_source=ti-vagas.lucianorocha.dev.br.

- Parâmetros e âncoras já existentes no endereço são preservados; um utm_source anterior é substituído.
- Links internos, mailto:, tel: e âncoras não são alterados.
- O endereço salvo no banco não muda: a marcação ocorre apenas na exibição.
- O valor é definido por OUTBOUND_UTM; deixá-lo vazio desativa a marcação.
- Ao criar um novo link externo em uma view, usar App\\Support\\OutboundLink::tag($url).
- utm_source é o parâmetro padrão de origem, reconhecido por ferramentas como o Google Analytics do site de destino.

## Cuidados de implementação

- Definir os quatro sinais do Consent Mode v2 como negados antes de carregar qualquer tag do Google.
- Atualizar os sinais para autorizados somente quando o visitante aceitar os cookies não essenciais.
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
