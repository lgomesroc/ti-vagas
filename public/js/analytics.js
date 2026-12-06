/*
 * Eventos de uso do portal. Só envia algo quando window.gtag existe, o que
 * acontece em todas as visitas (a medição de audiência é cookie essencial);
 * os sinais de publicidade, esses sim, dependem do aceite de cookies não
 * essenciais. Nenhum texto digitado, e-mail ou localização entra nos eventos.
 */
(function () {
    'use strict';

    var ALLOWED = {
        view_vacancy: ['vacancy_id', 'work_model'],
        apply_click: ['vacancy_id'],
        search_filter: ['has_search', 'has_company'],
        pwa_install: [],
        notifications_enabled: [],
        notifications_disabled: []
    };

    window.tiTrack = function (name, params) {
        if (typeof window.gtag !== 'function' || !Object.prototype.hasOwnProperty.call(ALLOWED, name)) {
            return;
        }

        var safe = {};

        ALLOWED[name].forEach(function (key) {
            if (params && params[key] !== undefined && params[key] !== null) {
                safe[key] = params[key];
            }
        });

        window.gtag('event', name, safe);
    };

    function start() {
        Array.prototype.forEach.call(document.querySelectorAll('[data-ti-view]'), function (element) {
            window.tiTrack(element.dataset.tiView, {
                vacancy_id: element.dataset.vacancyId,
                work_model: element.dataset.workModel,
                has_search: element.dataset.hasSearch,
                has_company: element.dataset.hasCompany
            });
        });

        document.addEventListener('click', function (event) {
            var element = event.target.closest ? event.target.closest('[data-ti-click]') : null;

            if (element) {
                window.tiTrack(element.dataset.tiClick, { vacancy_id: element.dataset.vacancyId });
            }
        });

        window.addEventListener('appinstalled', function () {
            window.tiTrack('pwa_install');
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
