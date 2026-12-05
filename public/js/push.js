/*
 * Ativação e desativação das notificações de novas vagas.
 * A permissão do navegador só é pedida a partir do clique no botão.
 */
(function () {
    'use strict';

    var button = document.getElementById('push-toggle');

    if (!button) {
        return;
    }

    var STORAGE_KEY = 'ti_vagas_push';
    var publicKey = button.dataset.publicKey;
    var endpointUrl = button.dataset.url;
    var csrf = button.dataset.csrf;
    var isIos = /iphone|ipad|ipod/i.test(navigator.userAgent)
        || (/macintosh/i.test(navigator.userAgent) && navigator.maxTouchPoints > 1);
    var isStandalone = navigator.standalone === true
        || window.matchMedia('(display-mode: standalone)').matches;
    var supported = window.isSecureContext
        && 'serviceWorker' in navigator
        && 'PushManager' in window
        && 'Notification' in window;
    var current = null;

    function track(name) {
        if (typeof window.tiTrack === 'function') {
            window.tiTrack(name);
        }
    }

    function remember(enabled) {
        try {
            if (enabled) {
                window.localStorage.setItem(STORAGE_KEY, '1');
            } else {
                window.localStorage.removeItem(STORAGE_KEY);
            }
        } catch (error) { /* armazenamento indisponível */ }
    }

    function remembered() {
        try {
            return window.localStorage.getItem(STORAGE_KEY) === '1';
        } catch (error) {
            return false;
        }
    }

    function render() {
        button.textContent = current ? 'Desativar notificações' : 'Ativar notificações';
        button.setAttribute('aria-pressed', current ? 'true' : 'false');
        button.hidden = false;
        button.disabled = false;
    }

    function decodeKey(value) {
        var base64 = (value + '==='.slice((value.length + 3) % 4)).replace(/-/g, '+').replace(/_/g, '/');
        var raw = window.atob(base64);
        var bytes = new Uint8Array(raw.length);

        for (var i = 0; i < raw.length; i++) {
            bytes[i] = raw.charCodeAt(i);
        }

        return bytes;
    }

    function request(method, body) {
        return window.fetch(endpointUrl, {
            method: method,
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(body)
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
        });
    }

    function locationDenied() {
        if (!navigator.permissions || !navigator.permissions.query) {
            return Promise.resolve(false);
        }

        return navigator.permissions.query({ name: 'geolocation' })
            .then(function (status) { return status.state === 'denied'; })
            .catch(function () { return false; });
    }

    function save(subscription) {
        var data = subscription.toJSON();

        return locationDenied().then(function (denied) {
            return request('POST', {
                endpoint: data.endpoint,
                keys: data.keys,
                expiration_time: data.expirationTime ? Math.round(data.expirationTime) : null,
                location_denied: denied
            });
        });
    }

    function subscribe() {
        return window.Notification.requestPermission().then(function (permission) {
            if (permission !== 'granted') {
                window.alert('As notificações não foram autorizadas. Você pode continuar navegando normalmente.');

                return null;
            }

            return navigator.serviceWorker.ready.then(function (registration) {
                return registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: decodeKey(publicKey)
                });
            }).then(function (subscription) {
                return save(subscription).then(function () {
                    current = subscription;
                    remember(true);
                    track('notifications_enabled');
                }).catch(function (error) {
                    // Sem registro no servidor não há aviso: desfaz no aparelho.
                    return subscription.unsubscribe().then(function () { throw error; });
                });
            });
        });
    }

    function unsubscribe() {
        var subscription = current;

        return request('DELETE', { endpoint: subscription.endpoint })
            .then(function () { return subscription.unsubscribe(); })
            .then(function () {
                current = null;
                remember(false);
                track('notifications_disabled');
            });
    }

    if (!supported) {
        // iPhone/iPad só oferecem Web Push no app instalado na tela de início.
        if (isIos && !isStandalone) {
            button.hidden = false;
            button.addEventListener('click', function () {
                window.alert('No iPhone ou iPad (iOS 16.4 ou superior), instale o app em Compartilhar > "Adicionar à Tela de Início" e ative as notificações por ele.');
            });
        }

        return;
    }

    button.addEventListener('click', function () {
        button.disabled = true;

        (current ? unsubscribe() : subscribe())
            .catch(function () {
                window.alert('Não foi possível concluir agora. Recarregue a página e tente novamente.');
            })
            .then(render);
    });

    navigator.serviceWorker.ready
        .then(function (registration) { return registration.pushManager.getSubscription(); })
        .then(function (subscription) {
            current = subscription && remembered() && window.Notification.permission === 'granted'
                ? subscription
                : null;
            render();

            if (current) {
                // Mantém chaves e região atualizadas no servidor.
                save(current).catch(function () {});
            }
        })
        .catch(function () {});
})();
