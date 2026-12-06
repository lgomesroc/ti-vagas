@extends('layouts.app')

@section('title', 'Boas-vindas | TI Vagas')

@section('description', 'Conheça o TI Vagas, leia os termos e configure sua experiência de navegação.')

@section('content')

<main class="welcome-page">
    <div class="container">

        <section class="welcome-hero">
            <span class="welcome-eyebrow">SEJA BEM-VINDO</span>

            <h1>Sua próxima oportunidade em tecnologia começa aqui.</h1>

            <p>
                O TI Vagas reúne oportunidades de desenvolvimento,
                suporte técnico e infraestrutura para ajudar você
                a encontrar novos caminhos profissionais.
            </p>
        </section>

        <section class="welcome-card">

            <h2>Antes de continuar</h2>

            <p>
                Queremos explicar como o TI Vagas funciona e quais
                recursos utilizam informações da sua localização.
            </p>

            <div class="welcome-information">
                <h3>Localização</h3>

                <p>
                    Ao entrar na página de vagas, seu navegador poderá
                    solicitar autorização para acessar sua localização.
                    Essa informação permite identificar seu município
                    e exibir oportunidades da sua região.
                </p>

                <p>
                    Se autorizar, você poderá visualizar vagas remotas,
                    híbridas e presenciais conforme a região identificada.
                </p>

                <p>
                    Se escolher permitir somente desta vez, o navegador
                    poderá solicitar autorização novamente quando essa
                    permissão temporária expirar.
                </p>

                <p>
                    Se negar a localização ou ela estiver indisponível,
                    você continuará navegando normalmente, mas visualizará
                    somente vagas remotas nacionais. O portal não ficará
                    solicitando novamente enquanto a permissão permanecer
                    negada ou sem alteração.
                </p>

                <p>
                    Para permitir novamente o acesso, será necessário
                    alterar ou redefinir a permissão de localização
                    nas configurações do navegador.
                </p>

                <p>
                    O TI Vagas não oferece uma lista de cidades para
                    substituir a autorização de localização nesta versão.
                </p>
            </div>

            <div class="welcome-information">
                <h3>Publicidade</h3>

                <p>
                    O TI Vagas é gratuito e poderá exibir anúncios relacionados
                    ao universo profissional e tecnológico, como cursos,
                    formação, idiomas, currículos, serviços financeiros
                    e ferramentas de trabalho.
                </p>

                <p>
                    Não exibiremos publicidade de apostas e bets ou bebidas
                    alcoólicas. Os anúncios serão identificados como publicidade
                    e distribuídos ao longo da navegação.
                </p>
            </div>

            <form
                id="welcome-form"
                method="POST"
                action="{{ route('welcome.accept') }}"
            >
                @csrf

                <div class="terms-acceptance">
                    <label>
                        <input
                            type="checkbox"
                            id="terms-accepted"
                            name="terms"
                            value="1"
                            required
                            @checked(old('terms'))
                        >

                        <span>
                            Li e aceito os
                            <a href="#termos">Termos de Uso</a>
                            e os
                            <a href="#responsabilidade">Termos de Responsabilidade</a>.
                        </span>
                    </label>

                    @error('terms')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="location-actions">
                    <button
                        type="submit"
                        id="continue-button"
                        class="button welcome-primary-button"
                        disabled
                    >
                        Aceitar os termos e continuar
                    </button>
                </div>

                <p
                    id="location-message"
                    class="location-message"
                    role="status"
                    aria-live="polite"
                >
                    Aceite os termos para continuar para as vagas.
                </p>
            </form>

        </section>

        <section class="legal-section" id="termos">
            <h2>Termos de Uso</h2>

            <p>
                O TI Vagas é um portal gratuito de divulgação e agregação
                de oportunidades profissionais na área de tecnologia.
                O portal reúne informações de vagas publicadas por empresas
                e plataformas externas.
            </p>

            <p>
                As informações das oportunidades são apresentadas conforme
                os dados disponibilizados pelas fontes de origem. O TI Vagas
                não é o responsável pela seleção, contratação, remuneração
                ou condução dos processos seletivos.
            </p>

            <p>
                A candidatura é realizada diretamente no site da empresa
                ou da plataforma responsável pela oportunidade. O usuário
                deve conferir as informações e as condições diretamente
                na página de candidatura.
            </p>

            <p>
                O portal poderá atualizar, corrigir, remover ou deixar de
                exibir oportunidades quando identificar informações
                desatualizadas, indisponibilidade ou inconsistências.
            </p>

            <p>
                O acesso ao conteúdo de vagas depende da concordância
                com estes Termos de Uso.
            </p>
        </section>

        <section class="legal-section" id="responsabilidade">
            <h2>Termos de Responsabilidade</h2>

            <p>
                O TI Vagas atua como agregador de oportunidades e não
                representa as empresas anunciantes ou as plataformas
                externas nas quais as vagas são publicadas.
            </p>

            <p>
                Não garantimos que uma oportunidade permaneça aberta,
                que todas as informações fornecidas pela fonte estejam
                completas ou que o candidato seja selecionado.
            </p>

            <p>
                Recomendamos que o usuário confirme a autenticidade da
                oportunidade, verifique o endereço do site de candidatura
                e não forneça dados pessoais ou financeiros fora dos
                canais oficiais da empresa responsável.
            </p>

            <p>
                O TI Vagas poderá corrigir ou retirar anúncios e oportunidades
                quando houver motivos técnicos, editoriais ou de segurança.
                Isso não elimina as responsabilidades que lhe sejam atribuídas
                pela legislação aplicável.
            </p>
        </section>

        <section class="legal-section" id="privacidade">
            <h2>Política de Privacidade</h2>

            <p>
                O TI Vagas utiliza informações estritamente necessárias
                para manter a navegação, proteger a aplicação e oferecer
                seus recursos.
            </p>

            <p>
                Quando o usuário autoriza a localização pelo navegador,
                as coordenadas são utilizadas para identificar o município
                e disponibilizar oportunidades da sua região. Essas
                informações são mantidas na sessão de navegação e não são
                utilizadas para criar um cadastro de usuário.
            </p>

            <p>
                Se o usuário não autorizar a localização do navegador, o portal
                poderá enviar o endereço IP ao serviço externo IPWho para obter
                uma estimativa de cidade e estado. A localização por IP pode
                estar incorreta, especialmente em redes móveis, corporativas
                ou com VPN, e é utilizada somente para informar a estimativa
                exibida na página. Ela nunca libera vagas locais. O TI Vagas
                não grava o endereço IP em seu banco de dados; mantém em cache
                o resultado aproximado associado a uma chave derivada do IP
                por até 12 horas. O serviço IPWho recebe o IP e poderá tratá-lo
                conforme sua própria política de privacidade.
            </p>

            <p>
                O portal utiliza cookies essenciais para manter a sessão,
                registrar a confirmação dos termos, armazenar a escolha
                feita para cookies não essenciais e medir a audiência do
                serviço por meio do Google Analytics 4. Esses recursos são
                tratados como necessários ao funcionamento, à segurança e à
                sustentação do serviço.
            </p>

            <p>
                Quando o acesso ocorre por um link de divulgação com parâmetros
                UTM, o TI Vagas registra a origem, o canal e a campanha na sessão
                de navegação para fins de atribuição. Esses dados não são
                associados a um cadastro de usuário.
            </p>

            <p>
                O TI Vagas utiliza o Google Analytics 4 como ferramenta
                essencial de medição de audiência. Ele é carregado em todas as
                visitas, independentemente da escolha feita para cookies não
                essenciais, e grava cookies próprios (como _ga e _ga_ seguido
                do identificador da medição, que por padrão duram até 2 anos)
                para contar visitantes, sessões, páginas visualizadas, origem
                do acesso e tipo de dispositivo. Essa medição é usada para
                conhecer o alcance do portal, planejar sua evolução e
                apresentar dados agregados de audiência a parceiros. O portal
                não envia ao Analytics nome, e-mail, localização precisa nem
                os termos digitados na busca. Quem não desejar ser medido pode
                usar o complemento de desativação do Google Analytics ou um
                bloqueador de rastreadores no navegador.
            </p>

            <p>
                O Consent Mode v2 do Google continua ativo: a autorização para
                publicidade e personalização de anúncios (ad_storage,
                ad_user_data e ad_personalization) permanece negada até o
                visitante aceitar os cookies não essenciais. O Google AdSense
                não é carregado sem o aceite. Os dados tratados pelo Google
                também estão sujeitos à política de privacidade do próprio
                Google.
            </p>

            <p>
                As notificações de novas vagas são opcionais e só são ativadas
                pelo botão "Ativar notificações". Para entregá-las, o TI Vagas
                grava o endereço de entrega fornecido pelo navegador, suas
                chaves de criptografia e, se a localização tiver sido
                autorizada, apenas o município, além das datas de controle e
                das vagas já avisadas. Não são gravados nome, e-mail, endereço
                IP ou coordenadas. A entrega passa pelo serviço de notificações
                do navegador (Google, Mozilla, Apple ou Microsoft). Desativar
                as notificações no mesmo botão apaga a inscrição.
            </p>

            <p>
                A publicidade exibida no TI Vagas é fornecida pelo Google AdSense.
                O código do serviço somente será carregado quando o visitante
                aceitar os cookies não essenciais. Se a opção for rejeitada,
                o código do AdSense não será carregado pelo portal e os sinais
                de armazenamento e personalização de publicidade permanecerão
                negados no Consent Mode v2. Quando autorizado, o serviço poderá
                utilizar tecnologias para exibir, medir e, conforme as
                configurações aplicáveis, personalizar anúncios. O tratamento
                realizado pelo Google segue também as políticas do próprio Google.
            </p>

            <p>
                Neste momento, o TI Vagas não oferece cadastro de candidatos,
                não mantém perfis de usuários e não armazena currículos nem dados
                de candidatura. Isso não significa ausência de todo tratamento
                técnico: dados temporários de sessão, informações de localização
                utilizadas para disponibilizar vagas regionais e registros de
                segurança podem ser processados para fornecer e proteger o serviço.
            </p>

            <p>
                O processo de candidatura ocorre em plataformas externas.
                Ao sair do TI Vagas, o usuário estará sujeito às políticas
                de privacidade e aos termos do respectivo serviço.
            </p>

            <p>
                Esta política deverá ser atualizada sempre que novas
                funcionalidades ou integrações alterarem o tratamento
                de dados pessoais.
            </p>
        </section>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('terms-accepted');
    const button = document.getElementById('continue-button');
    const message = document.getElementById('location-message');

    function updateButton() {
        button.disabled = !checkbox.checked;

        message.textContent = checkbox.checked
            ? 'Termos aceitos. Você já pode continuar para as vagas.'
            : 'Aceite os termos para continuar para as vagas.';
    }

    checkbox.addEventListener('change', updateButton);

    updateButton();
});
</script>

@endsection