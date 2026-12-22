{{-- Aviso para quem lê as vagas sem ter aceitado os termos. Não bloqueia a leitura. --}}
@unless (\App\Http\Middleware\EnsureWelcomeAccepted::isAccepted(request()))
    <aside id="aviso-termos" class="welcome-information" aria-labelledby="aviso-termos-titulo" style="font-size: 14px; line-height: 1.5; margin-bottom: 16px;">
        <h2 id="aviso-termos-titulo" style="font-size: 16px; margin: 0 0 8px;">Termos de uso e privacidade</h2>

        <p style="margin: 0 0 8px;">
            A leitura das vagas é livre. Para se candidatar, acompanhar vagas, ativar a
            localização ou as notificações, aceite os
            <a href="{{ route('welcome') }}#termos" style="text-decoration: underline;">Termos de Uso</a> e os
            <a href="{{ route('welcome') }}#responsabilidade" style="text-decoration: underline;">Termos de Responsabilidade</a>.
            O portal usa cookies essenciais, inclusive o Google Analytics para medir a audiência. Saiba mais na
            <a href="{{ route('welcome') }}#privacidade" style="text-decoration: underline;">Política de Privacidade</a>.
        </p>

        <form method="post" action="{{ route('welcome.accept') }}">
            @csrf
            @isset($returnVacancy)
                <input type="hidden" name="return_vacancy" value="{{ $returnVacancy }}">
            @endisset

            <div class="terms-acceptance" style="margin: 0 0 8px; padding: 8px 10px;">
                <label>
                    <input type="checkbox" name="terms" value="1" required>
                    <span>Li e aceito os Termos de Uso e os Termos de Responsabilidade.</span>
                </label>
            </div>

            <button type="submit" class="button">Aceitar os termos</button>
        </form>
    </aside>
@endunless
