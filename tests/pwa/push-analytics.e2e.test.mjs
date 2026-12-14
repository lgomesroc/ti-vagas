/*
 * Notificações e Analytics no Chromium, com os arquivos reais de public/.
 * O serviço de push externo é simulado; o evento push é entregue ao service
 * worker pelo protocolo de depuração.
 *
 * Execução: npm run test:pwa
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import http from 'node:http';
import { readFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright';

const PUBLIC_DIR = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../../public');

const PAGE = `<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8"></head><body>
<button id="push-toggle" data-public-key="BAAA" data-url="/notificacoes/inscricao" data-csrf="t" hidden></button>
<article data-ti-view="view_vacancy" data-vacancy-id="7" data-work-model="Remoto">
<a href="#x" data-ti-click="apply_click" data-vacancy-id="7">Candidatar-se</a></article>
<script src="/js/analytics.js" defer></script><script src="/js/push.js" defer></script>
</body></html>`;

// Substitui o serviço de push do navegador, inexistente em ambiente de teste.
function fakePush({ permission, initialPermission = 'default' }) {
    window.__events = [];
    window.__asked = 0;
    let subscription = null;
    const make = () => ({
        endpoint: 'https://fcm.googleapis.com/fcm/send/x',
        toJSON() { return { endpoint: this.endpoint, keys: { p256dh: 'k', auth: 'a' } }; },
        unsubscribe: async () => { subscription = null; return true; },
    });
    PushManager.prototype.subscribe = async () => (subscription = make());
    PushManager.prototype.getSubscription = async () => subscription;
    let state = initialPermission;
    Object.defineProperty(Notification, 'permission', { get: () => state });
    Notification.requestPermission = async () => { window.__asked++; state = permission; return state; };
}

async function setup(t, { permission = 'granted', analytics = true, initialNotificationPermission = 'default' } = {}) {
    const requests = [];
    const server = http.createServer(async (req, res) => {
        const { pathname } = new URL(req.url, 'http://x');
        if (pathname === '/notificacoes/inscricao') {
            requests.push(req.method);
            res.writeHead(200, { 'Content-Type': 'application/json' });
            return res.end('{}');
        }
        if (pathname === '/') {
            res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
            return res.end(PAGE);
        }
        try {
            const body = await readFile(path.join(PUBLIC_DIR, pathname));
            res.writeHead(200, { 'Content-Type': pathname.endsWith('.js') ? 'text/javascript' : 'application/octet-stream' });
            res.end(body);
        } catch {
            res.writeHead(404);
            res.end();
        }
    });
    await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
    const origin = `http://localhost:${server.address().port}`;
    const browser = await chromium.launch({ channel: 'chromium' });
    t.after(async () => { await browser.close(); server.closeAllConnections(); server.close(); });
    const context = await browser.newContext();
    await context.grantPermissions(['notifications'], { origin });
    await context.addInitScript(fakePush, { permission, initialPermission: initialNotificationPermission });
    if (analytics) {
        await context.addInitScript(() => { window.gtag = (...args) => window.__events.push(args); });
    }
    const page = await context.newPage();
    page.on('dialog', (dialog) => dialog.dismiss());
    await page.goto(origin);
    await page.evaluate(() => navigator.serviceWorker.register('/sw.js'));
    await page.locator('#push-toggle').waitFor({ state: 'visible' });
    return { page, context, requests, origin };
}

const events = (page) => page.evaluate(() => window.__events.map((e) => [e[1], e[2]]));

test('permissão só após o clique; ativa, desativa e registra os eventos', async (t) => {
    const { page, requests } = await setup(t);
    assert.equal(await page.evaluate(() => window.__asked), 0);

    await page.click('#push-toggle');
    await page.getByRole('button', { name: 'Desativar notificações' }).waitFor();
    await page.click('#push-toggle');
    await page.getByRole('button', { name: 'Ativar notificações' }).waitFor();
    await page.click('text=Candidatar-se');
    await page.evaluate(() => window.dispatchEvent(new Event('appinstalled')));

    assert.deepEqual(requests, ['POST', 'DELETE']);
    assert.deepEqual(await events(page), [
        ['view_vacancy', { vacancy_id: '7', work_model: 'Remoto' }],
        ['notifications_enabled', {}],
        ['notifications_disabled', {}],
        ['apply_click', { vacancy_id: '7' }],
        ['pwa_install', {}],
    ]);
});

test('recusa não registra inscrição nem bloqueia a navegação', async (t) => {
    const { page, requests } = await setup(t, { permission: 'denied' });
    await page.click('#push-toggle');
    await page.getByRole('button', { name: 'Ativar notificações' }).waitFor();
    await page.click('text=Candidatar-se');
    assert.ok(page.url().endsWith('#x'));
    assert.deepEqual(requests, []);
});

test('sem consentimento ou configuração de Analytics nada é enviado nem quebra', async (t) => {
    const { page } = await setup(t, { analytics: false });
    const errors = [];
    page.on('pageerror', (error) => errors.push(error));
    await page.click('text=Candidatar-se');
    await page.click('#push-toggle');
    await page.getByRole('button', { name: 'Desativar notificações' }).waitFor();
    assert.deepEqual(await events(page), []);
    assert.deepEqual(errors, []);
});

test('o service worker exibe a notificação recebida', async (t) => {
    const { page, context, origin } = await setup(t, { initialNotificationPermission: 'granted' });
    await page.evaluate(() => navigator.serviceWorker.ready);
    const cdp = await context.newCDPSession(page);
    const scope = await page.evaluate(async () => (await navigator.serviceWorker.ready).scope);
    const registration = new Promise((resolve) => {
        cdp.on('ServiceWorker.workerRegistrationUpdated', ({ registrations }) => {
            const current = registrations.find((item) => item.scopeURL === scope && !item.isDeleted);

            if (current) resolve(current.registrationId);
        });
    });

    await cdp.send('ServiceWorker.enable');

    const registrationId = await registration;
    assert.ok(registrationId, `não foi possível localizar o registro do service worker em ${scope}`);

    await cdp.send('ServiceWorker.deliverPushMessage', {
        origin: new URL(origin).origin,
        registrationId,
        data: JSON.stringify({ title: '5 novas vagas de TI disponíveis no TI Vagas', url: '/' }),
    });
    const handle = await page.waitForFunction(async () => {
        const list = await (await navigator.serviceWorker.ready).getNotifications();
        return list.length ? list[0].title : false;
    });
    assert.equal(await handle.jsonValue(), '5 novas vagas de TI disponíveis no TI Vagas');
});
