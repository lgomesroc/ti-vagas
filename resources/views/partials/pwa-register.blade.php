{{--
    PWA: registro do service worker e botão "Instalar app".

    - O service worker só é registrado em contexto seguro (https ou localhost).
    - `updateViaCache: 'none'` faz o navegador buscar o sw.js sempre na rede,
      ignorando o cache HTTP, para detectar novas versões sem atraso.
    - O botão fica oculto e só aparece quando o navegador dispara
      `beforeinstallprompt` (Chrome, Edge, Android) ou em iPhone/iPad ainda sem
      o app instalado, onde mostra como usar "Adicionar à Tela de Início".
    Detalhes em docs/AplicativoPWA.md.
--}}
<script>
    (function () {
        if (!('serviceWorker' in navigator) || !window.isSecureContext) {
            return;
        }

        window.addEventListener('load', function () {
            navigator.serviceWorker
                .register(@json(asset('sw.js')), { scope: '/', updateViaCache: 'none' })
                .catch(function (error) {
                    // Falhas no registro não podem afetar o uso do portal.
                    if (window.console && console.warn) {
                        console.warn('TI Vagas: service worker não registrado.', error);
                    }
                });
        });
    })();

    (function () {
        var button = document.getElementById('pwa-install-button');
        var deferredPrompt = null;

        if (!button) {
            return;
        }

        // iPhone/iPad não disparam beforeinstallprompt: o botão mostra o passo
        // a passo. iPadOS se identifica como Mac, mas tem tela de toque.
        var isIos = /iphone|ipad|ipod/i.test(navigator.userAgent)
            || (/macintosh/i.test(navigator.userAgent) && navigator.maxTouchPoints > 1);
        var isInstalled = navigator.standalone === true
            || window.matchMedia('(display-mode: standalone)').matches;

        if (isIos && !isInstalled) {
            button.hidden = false;
        }

        window.addEventListener('beforeinstallprompt', function (event) {
            event.preventDefault();
            deferredPrompt = event;
            button.hidden = false;
        });

        button.addEventListener('click', function () {
            if (!deferredPrompt) {
                if (isIos) {
                    window.alert('Para instalar no iPhone ou iPad: toque em Compartilhar e depois em "Adicionar à Tela de Início".');
                }

                return;
            }

            button.hidden = true;
            deferredPrompt.prompt();
            deferredPrompt.userChoice.finally(function () {
                deferredPrompt = null;
            });
        });

        window.addEventListener('appinstalled', function () {
            deferredPrompt = null;
            button.hidden = true;
        });
    })();
</script>
