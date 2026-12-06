import { chromium } from 'playwright';
import { launchPersistentBrowser } from './persistent-browser.mjs';
import { createInterface } from 'node:readline/promises';
import { stdin, stdout } from 'node:process';
import path from 'node:path';
import { existsSync, mkdirSync, readFileSync } from 'node:fs';
import { chromiumArgs, createTimeBudget, resolveHeadless } from './runtime.mjs';

const profile = path.resolve(
  process.env.LINKEDIN_SECONDARY_ACCOUNT_PROFILE ??
  '.local/linkedin-secondary-profile'
);

const edgeCandidates = [
  path.join(
    process.env['PROGRAMFILES(X86)'] ?? 'C:\\Program Files (x86)',
    'Microsoft',
    'Edge',
    'Application',
    'msedge.exe'
  ),
  path.join(
    process.env.PROGRAMFILES ?? 'C:\\Program Files',
    'Microsoft',
    'Edge',
    'Application',
    'msedge.exe'
  ),
];

const browserExecutable =
  process.env.LINKEDIN_SECONDARY_ACCOUNT_EXECUTABLE ??
  edgeCandidates.find(candidate => existsSync(candidate));

const storageStatePath = process.env.LINKEDIN_STORAGE_STATE_PATH
  ? path.resolve(process.env.LINKEDIN_STORAGE_STATE_PATH)
  : null;

const mode = process.argv[2] ?? 'search';
const linkedinBaseUrl = new URL(
  process.env.LINKEDIN_BASE_URL ?? 'https://www.linkedin.com'
).origin;

const isMockLinkedInOrigin = linkedinBaseUrl !== 'https://www.linkedin.com';

function isLinkedInUrl(value) {
  try {
    const url = new URL(value);

    return isMockLinkedInOrigin
      ? url.origin === linkedinBaseUrl
      : /(^|\.)linkedin\.com$/i.test(url.hostname);
  } catch {
    return false;
  }
}

function isLinkedInPostUrl(value) {
  try {
    const url = new URL(value);
    return isLinkedInUrl(value) && (/\/(?:feed\/update|posts)\//i.test(url.pathname) || /urn:li:(?:activity|share|ugcPost):\d+/i.test(url.href));
  } catch {
    return false;
  }
}

function normalizePostUrl(value) {
  try {
    const url = new URL(value);
    url.search = '';
    url.hash = '';
    return url.href.replace(/\/$/, '').toLowerCase();
  } catch {
    return String(value).split(/[?#]/, 1)[0].replace(/\/$/, '').toLowerCase();
  }
}

function loadKnownPosts() {
  const file = process.env.LINKEDIN_POSTS_KNOWN_POSTS_FILE;
  if (!file) return { ids: new Set(), urls: new Set() };

  try {
    const records = JSON.parse(readFileSync(file, 'utf8'));
    const posts = Array.isArray(records) ? records : [];
    return {
      ids: new Set(posts.map(post => String(post.postId ?? '')).filter(Boolean)),
      urls: new Set(posts.map(post => normalizePostUrl(String(post.postUrl ?? ''))).filter(Boolean)),
    };
  } catch (error) {
    throw new Error('Não foi possível ler a lista de publicações já consultadas: ' + error.message);
  }
}

const knownPosts = loadKnownPosts();

// Em CI ou Linux sem servidor gráfico não há tela: força headless para o Chromium
// não falhar com "Missing X server or $DISPLAY".
const headless = resolveHeadless();

// Tempo total da pesquisa de publicações (segundos). Ao esgotar, devolve o que
// já foi coletado. 0 = sem limite.
const timeBudget = createTimeBudget(
  process.env.LINKEDIN_POSTS_TIME_BUDGET_SECONDS ?? 480
);

const defaultKeywords = [
  'vaga desenvolvedor júnior',
  'vaga programador júnior',
  'desenvolvedor PHP Laravel',
  'programador PHP Laravel',
  'desenvolvedor C# .NET',
  'programador C# .NET',
  'desenvolvedor Java júnior',
  'desenvolvedor Python júnior',
  'desenvolvedor JavaScript júnior',
  'desenvolvedor Node.js júnior',
  'desenvolvedor backend júnior',
  'desenvolvedor frontend júnior',
  'desenvolvedor full stack júnior',
  'analista de sistemas júnior',
  'desenvolvedor de software júnior',
  'vaga suporte técnico júnior',
  'vaga analista de suporte júnior',
  'técnico de suporte de TI',
  'técnico de informática',
  'suporte de TI júnior',
  'help desk vaga',
  'service desk vaga',
  'analista de infraestrutura júnior',
  'técnico de redes',
  'analista de redes júnior',
  'field service técnico',
];

const configuredKeywords = process.env.LINKEDIN_SECONDARY_ACCOUNT_KEYWORDS;
const keywords = configuredKeywords
  ? configuredKeywords.split(';').map(keyword => keyword.trim()).filter(Boolean)
  : defaultKeywords;

const lookbackHours = Number(
  process.env.LINKEDIN_POSTS_LOOKBACK_HOURS ?? 24
);

const keywordDiagnostics = new Map();

function canonicalPostUrl(value) {
  try {
    const url = new URL(value);

    // O LinkedIn usa URNs no /feed/update e IDs embutidos no slug
    // de /posts. Ambos precisam produzir a mesma chave persistente.
    const activity = url.pathname.match(
      /(?:urn:li:)?(?:activity|share|ugcPost)[-:](\d{10,})/i
    );

    if (activity) {
      return `linkedin:post:${activity[1]}`;
    }

    const slug = url.pathname.match(/\/posts\/([^/?]+)/i);

    if (slug) {
      return `linkedin:post:${slug[1]
        .replace(/-[a-f0-9]{8,}$/i, '')
        .toLowerCase()}`;
    }

    url.search = '';
    url.hash = '';

    return url.href.replace(/\/$/, '').toLowerCase();
  } catch {
    return String(value)
      .split(/[?#]/, 1)[0]
      .replace(/\/$/, '')
      .toLowerCase();
  }
}

function parseDate(text, datetime) {
  if (datetime && !Number.isNaN(Date.parse(datetime))) {
    return new Date(datetime);
  }

  const value = (text ?? '').toLowerCase().trim();

  const match = value.match(
    /\b(\d+)\s*(meses?|mos?|months?|minutos?|mins?|min|horas?|hrs?|h|dias?|days?|d|semanas?|sems?|weeks?|wks?|w|anos?|years?|yrs?|y)\b/i
  );

  if (match) {
    const amount = Number(match[1]);
    const unit = match[2].toLowerCase();

    const ms =
      /^(mes|meses|mo|mos|month|months)$/.test(unit)
        ? amount * 30 * 86400000
        : /^(ano|anos|year|years|yr|yrs|y)$/.test(unit)
          ? amount * 365 * 86400000
          : /^(hora|horas|hr|hrs|h)$/.test(unit)
            ? amount * 3600000
            : /^(dia|dias|day|days|d)$/.test(unit)
              ? amount * 86400000
              : /^(sem|sems|semana|semanas|week|weeks|wk|wks|w)$/.test(unit)
                ? amount * 604800000
                : amount * 60000;

    return new Date(Date.now() - ms);
  }

  if (/\b(hoje|today|agora|just now)\b/.test(value)) {
    return new Date();
  }

  if (/\b(ontem|yesterday)\b/.test(value)) {
    return new Date(Date.now() - 86400000);
  }

  return null;
}

async function expandComments(page, card) {
  const labels =
    /show more comments|view more comments|ver mais comentarios|mostrar mais comentarios|mais comentarios/i;

  for (let attempt = 0; attempt < 2; attempt++) {
    // Lê rótulos em uma única avaliação do DOM. Isso evita esperar 30s por
    // um nth() que deixou de existir após o LinkedIn atualizar o cartão.
    const candidates = await card.locator('button').evaluateAll(nodes =>
      nodes.slice(0, 60).map((node, index) => ({
        index,
        label: [
          node.getAttribute('aria-label') || '',
          node.innerText || node.textContent || '',
        ].join(' '),
      }))
    ).catch(() => []);

    const candidate = candidates.find(item => labels.test(item.label));
    if (!candidate) break;

    const clicked = await card.locator('button').nth(candidate.index)
      .click({ timeout: 1200 }).then(() => true).catch(() => false);

    if (!clicked) continue;
    await page.waitForTimeout(250);
  }
}

async function enrichPost(page, post) {
  await page.goto(post.postUrl, {
    waitUntil: 'domcontentloaded',
    timeout: 15000,
  });

  await page.waitForTimeout(900);

  const bodyText =
    (await page.locator('main').innerText().catch(() => '')) ||
    (await page.locator('body').innerText().catch(() => ''));

  if (/\b(promoted|patrocinado|promovido)\b/i.test(bodyText.slice(0, 1800))) {
    post.isPromoted = true;
    return post;
  }

  const moreLabels =
    /show more comments|view more comments|ver mais comentarios|mostrar mais comentarios|mais comentarios/i;

  for (let attempt = 0; attempt < 2; attempt++) {
    const buttons = page.getByRole('button');
    const count = Math.min(await buttons.count(), 80);

    let clicked = false;

    for (let i = 0; i < count; i++) {
      const button = buttons.nth(i);

      const label =
        (await button.getAttribute('aria-label').catch(() => '')) +
        ' ' +
        (await button.innerText().catch(() => ''));

      if (moreLabels.test(label)) {
        await button.click({ timeout: 1200 }).catch(() => {});
        await page.waitForTimeout(300);
        clicked = true;
        break;
      }
    }

    if (!clicked) break;
  }

  const postContainer = page.locator(
    'main [componentkey^="update-card-focus"], main article, main [data-testid="expandable-text-box"]'
  ).first();

  const postTextNode = page.locator(
    'main [data-testid="expandable-text-box"]'
  ).first();

  const focusedPostText =
    (await postTextNode.innerText().catch(() => '')).trim() ||
    (await postContainer.innerText().catch(() => '')).trim() ||
    post.text;

  const commentNodes = await postContainer.locator(
    '.comments-comment-item, .comments-comment-entity, [class*="comments-comment-item"], [data-test-id*="comment"]'
  ).all().catch(() => []);

  const comments = [];

  for (const node of commentNodes.slice(0, 60)) {
    const value = (await node.innerText().catch(() => '')).trim();

    if (value && !comments.some(comment => comment.text === value)) {
      comments.push({ text: value });
    }
  }

  const links = await postContainer.locator('a[href]').evaluateAll(nodes =>
    nodes
      .map(a => a.href)
      .filter(url => /^https?:/i.test(url) && !isLinkedInUrl(url))
  ).catch(() => []);

  const allText = [
    bodyText,
    ...comments.map(comment => comment.text),
  ].join('\n');

  const emails = [
    ...new Set(
      [...allText.matchAll(
        /[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/gi
      )].map(match => match[0].toLowerCase())
    ),
  ];

  post.text = focusedPostText.slice(0, 12000) || post.text;
  post.topComments = comments;
  post.links = [...new Set([...(post.links ?? []), ...links])];
  post.emails = emails;
  post.searchSnippet = post.text.slice(0, 1000);

  return post;
}

async function copyPostLink(page, card) {
  const menuButton = card.getByRole('button', {
    name: /^(Abrir menu de controle da publicação de|Open control menu for post by)/i,
  }).first();

  const copyItem = page.getByRole('menuitem', {
    name: /^(Copiar link da publicação|Copy link to post)$/i,
  }).first();

  try {
    await page.context().grantPermissions(
      ['clipboard-read', 'clipboard-write'],
      { origin: linkedinBaseUrl }
    );

    await page.evaluate(() => navigator.clipboard.writeText(''));

    await menuButton.click({ timeout: 1800 });

    await copyItem.waitFor({
      state: 'visible',
      timeout: 1800,
    });

    await copyItem.click({ timeout: 1800 });

    for (let attempt = 0; attempt < 4; attempt++) {
      await page.waitForTimeout(150);

      const copied = await page.evaluate(
        () => navigator.clipboard.readText()
      ).catch(() => '');

      if (copied) {
        const resolved = new URL(copied, linkedinBaseUrl);

        resolved.search = '';
        resolved.hash = '';

        if (isLinkedInPostUrl(resolved.href)) {
          return resolved.href;
        }
      }
    }
  } catch {
    await page.keyboard.press('Escape').catch(() => {});
  }

  return null;
}

async function extractCard(page, card, keyword) {
  const text = (await card.innerText().catch(() => '')).trim();

  if (!text || /\b(promoted|patrocinado|promovido)\b/i.test(text)) {
    return null;
  }

  const componentKey = await card.getAttribute('componentkey').catch(() => null);

  const anchors = await card.locator('a[href]').evaluateAll(nodes =>
    nodes.map(a => ({
      href: a.href,
      text: (a.innerText ?? '').trim(),
      aria: a.getAttribute('aria-label') ?? '',
    }))
  );

  const postAnchor = anchors.find(a => isLinkedInPostUrl(a.href));

  let postUrl = null;

  if (postAnchor) {
    const href = new URL(postAnchor.href);
    href.search = '';
    href.hash = '';
    postUrl = href.toString();
  } else {
    const urnValues = await card.evaluate(el => {
      const values = [];
      const read = node => {
        for (const name of ['data-urn', 'data-id', 'data-entity-urn']) {
          const value = node.getAttribute?.(name);
          if (value) values.push(value);
        }
      };
      read(el);
      el.querySelectorAll('[data-urn], [data-id], [data-entity-urn]').forEach(read);
      const html = el.innerHTML || '';
      const matches = html.match(/urn:li:(?:activity|share|ugcPost):\\d+/g) || [];
      values.push(...matches);
      return values;
    }).catch(() => []);
    const urn = urnValues.find(value => /urn:li:(?:activity|share|ugcPost):\d+/i.test(value)) || '';
    const activityId = urn.match(/urn:li:(?:activity|share|ugcPost):(\d+)/i)?.[1];
    if (activityId) postUrl = `${linkedinBaseUrl}/feed/update/urn:li:activity:${activityId}/`;
    else if (componentKey) postUrl = await copyPostLink(page, card);
  }

  if (!postUrl) return null;

  if (
    knownPosts.ids.has(canonicalPostUrl(postUrl)) ||
    knownPosts.urls.has(normalizePostUrl(postUrl))
  ) {
    return null;
  }

  await expandComments(page, card);

  const lines = text
    .split('\n')
    .map(line => line.replace(/\s+/g, ' ').trim())
    .filter(Boolean);

  const menuLabel = await card.locator('[aria-label]').evaluateAll(nodes =>
    nodes
      .map(node => node.getAttribute('aria-label') || '')
      .find(label =>
        /^(Abrir menu de controle da publicação de|Open control menu for post by)\s+/i.test(label)
      ) || ''
  ).catch(() => '');

  const authorMatch = menuLabel.match(
    /^(?:Abrir menu de controle da publicação de|Open control menu for post by)\s+(.+)$/i
  );

  const authorName = authorMatch?.[1]?.trim() || null;

  const timeCandidates = await card.locator('time').evaluateAll(nodes =>
    nodes.flatMap(node => [
      node.getAttribute('datetime'),
      node.innerText,
      node.getAttribute('aria-label'),
    ]).filter(Boolean)
  );

  const timestampText = lines.find(line =>
    /^(?:há\s*)?\d+\s*(?:min|minuto|minutos|h|hr|hrs|hora|horas|d|dia|dias|sem|semana|semanas|mo|mês|meses|a|ano|anos)\b/i.test(line)
  ) || '';

  const date = parseDate(
    timestampText,
    timeCandidates.find(value =>
      value &&
      !Number.isNaN(Date.parse(value)) &&
      /^\d{4}-\d\d-\d\d/.test(value)
    )
  );

  const diagnostic = keywordDiagnostics.get(keyword) ?? {
    cards: 0,
    samples: [],
  };

  diagnostic.cards++;

  if (diagnostic.samples.length < 5) {
    diagnostic.samples.push({
      componentKey,
      authorName,
      timestampText,
      timeCandidates,
      parsedDate: date?.toISOString() ?? null,
      postUrl,
      text: text.slice(0, 240),
    });
  }

  keywordDiagnostics.set(keyword, diagnostic);

  if (
    !date ||
    date < new Date(Date.now() - lookbackHours * 3600000) ||
    date > new Date(Date.now() + 7200000)
  ) {
    return null;
  }

  const expandable = card.locator(
    '[data-testid="expandable-text-box"]'
  ).first();

  const postText =
    (await expandable.innerText().catch(() => '')).trim() || text;

  const authorLink = anchors.find(a =>
    isLinkedInUrl(a.href) &&
    /\/(?:in|company)\//i.test(new URL(a.href).pathname) &&
    (!authorName || a.text.includes(authorName) || a.aria.includes(authorName))
  );

  const links = [
    ...new Set(
      anchors
        .map(a => a.href)
        .filter(url => /^https?:/i.test(url) && !isLinkedInUrl(url))
    ),
  ];

  const comments = [];

  const commentNodes = await card.locator(
    '[data-test-id*="comment"], .comments-comment-item, .comments-comment-entity, [class*="comments-comment-item"]'
  ).all();

  for (const node of commentNodes.slice(0, 40)) {
    const commentText = (await node.innerText().catch(() => '')).trim();

    if (
      commentText &&
      !comments.some(comment => comment.text === commentText)
    ) {
      comments.push({ text: commentText });
    }
  }

  const emailSource = [
    postText,
    ...comments.map(comment => comment.text),
  ].join('\n');

  const emailMatches = [
    ...emailSource.matchAll(
      /[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/gi
    ),
  ].map(match => match[0].toLowerCase());

  const postLines = postText
    .split('\n')
    .map(line => line.replace(/\s+/g, ' ').trim())
    .filter(Boolean);

  const titleLine = postLines.find(line =>
    /vaga|oportunidade|suporte|help.?desk|service.?desk|technical support|desenvolvedor|developer|programador|analista|estágio|junior|júnior|n1\b/i.test(line)
  ) || postLines[0] || keyword;

  return {
    postId: canonicalPostUrl(postUrl),
    postUrl,
    title: titleLine.slice(0, 255),
    text: postText,
    datePosted: date.toISOString(),
    matchedKeyword: keyword,
    authorName,
    authorUrl: authorLink?.href || null,
    authorHeadline: null,
    authorType: null,
    topComments: comments,
    links,
    searchProvider: 'linkedin-secondary-account',
    searchSnippet: postText.slice(0, 1000),
    emails: [...new Set(emailMatches)],
  };
}


async function collectLinkedInJobs(page) {
  const base = linkedinBaseUrl;
  const lookback = Math.max(1, Number(process.env.LINKEDIN_JOBS_LOOKBACK_HOURS ?? 168));
  const target = new URL('/jobs/search/', base);
  target.searchParams.set('keywords', process.env.LINKEDIN_JOBS_SEARCH_TERMS?.split(';')[0] || 'desenvolvedor OR programador OR suporte OR técnico de informática');
  target.searchParams.set('location', process.env.LINKEDIN_JOBS_LOCATION || 'Brasil');
  target.searchParams.set('f_TPR', 'r' + String(Math.round(lookback * 3600)));
  target.searchParams.set('sortBy', 'DD');
  process.stderr.write('[LinkedIn Jobs autenticado] Abrindo a área Vagas da conta secundária.\n');
  await page.goto(target.href, { waitUntil: 'domcontentloaded', timeout: 45000 });
  await page.waitForTimeout(2500);
  if (/\/(login|checkpoint|challenge)/i.test(new URL(page.url()).pathname)) {
    throw new Error('A sessão perdeu autenticação ao abrir a área Vagas.');
  }
  const found = new Map();
  const selectors = [
    'li[data-occludable-job-id]',
    'div[data-job-id]',
    'li.jobs-search-results__list-item',
    '.job-card-container',
    'a[href*="/jobs/view/"]'
  ];
  for (let pass = 0; pass < 8; pass++) {
    for (const selector of selectors) {
      const cards = page.locator(selector);
      const count = Math.min(await cards.count().catch(() => 0), 100);
      for (let i = 0; i < count; i++) {
        const card = cards.nth(i);
        const data = await card.evaluate(el => {
          if (el.matches('a[href*="/jobs/view/"]')) {
            el = el.closest('li') || el.closest('[data-job-id]') ||
              el.closest('.job-card-container') || el.parentElement?.parentElement || el;
          }
          const text = (el.innerText || '').trim();
          const link = el.querySelector('a[href*="/jobs/view/"]');
          const time = el.querySelector('time');
          const id = el.getAttribute('data-occludable-job-id') ||
            el.getAttribute('data-job-id') ||
            el.querySelector('[data-job-id]')?.getAttribute('data-job-id') ||
            link?.href.match(/jobs\/view\/(\d+)/)?.[1] || '';
          const title = el.querySelector('.job-card-list__title, .job-card-container__link, [class*="job-card-list__title"]');
          const company = el.querySelector('.job-card-container__primary-description, [class*="primary-description"]');
          const location = el.querySelector('.job-card-container__metadata-item, [class*="metadata-item"]');
          return { text, href: link?.href || '', id, title: title?.innerText?.trim() || '', company: company?.innerText?.trim() || '', location: location?.innerText?.trim() || '', date: time?.getAttribute('datetime') || time?.innerText || '' };
        }).catch(() => null);
        if (!data || !data.text) continue;
        const id = data.id || data.href.match(/jobs\/view\/(\d+)/)?.[1];
        if (!id || found.has(String(id))) continue;
        const href = data.href || base + '/jobs/view/' + id + '/';
        found.set(String(id), {
          id: String(id), title: data.title || data.text.split('\n')[0].slice(0,255),
          company: data.company || '', location: data.location || '',
          description: data.text.slice(0,5000), jobUrl: href,
          datePosted: data.date && !Number.isNaN(Date.parse(data.date)) ? new Date(data.date).toISOString() : null,
          source: 'linkedin-secondary-authenticated-jobs'
        });
      }
    }
    await page.mouse.wheel(0, 1800);
    await page.waitForTimeout(1300);
  }
  process.stderr.write('[LinkedIn Jobs autenticado] Cartões encontrados: ' + found.size + '.\n');
  return [...found.values()];
}

async function launchBrowser() {
  const launchOptions = {
    ...(browserExecutable ? { executablePath: browserExecutable } : {}),
    headless,
    args: chromiumArgs(headless),
  };

  mkdirSync(profile, { recursive: true });

  // Um perfil Chromium restaurado do cache já contém cookies e armazenamento
  // local. O storage-state só é usado como bootstrap na primeira execução.
  const profileInitialized =
    existsSync(path.join(profile, 'Local State')) ||
    existsSync(path.join(profile, 'Default'));

  const contextOptions = {
    ...launchOptions,
    viewport: { width: 1440, height: 1000 },
    locale: 'pt-BR',
  };

  const persistent = await launchPersistentBrowser({
    chromium,
    profileDir: profile,
    contextOptions,
  });

  // launchPersistentContext não oferece a opção storageState. Reaplicamos o
  // cookie de autenticação do storage-state em toda execução, inclusive sobre
  // perfis persistidos: isso permite recuperar um perfil cujo li_at expirou.
  if (storageStatePath && existsSync(storageStatePath)) {
    let state;

    try {
      state = JSON.parse(readFileSync(storageStatePath, 'utf8'));
    } catch {
      await persistent.close();
      throw new Error('O storage-state inicial não contém JSON válido.');
    }

    const cookies = Array.isArray(state?.cookies) ? state.cookies : [];

    if (cookies.length === 0) {
      await persistent.close();
      throw new Error('O storage-state inicial não contém cookies para importar.');
    }

    try {
      await persistent.context.addCookies(cookies);
    } catch (error) {
      await persistent.close();
      throw new Error(
        'Não foi possível importar os cookies iniciais para o perfil persistente: ' +
        (error?.message ?? String(error))
      );
    }

    const importedCookies = await persistent.context.cookies(linkedinBaseUrl);
    const liAtImported = importedCookies.some(cookie => cookie.name === 'li_at');

    process.stderr.write(
      '[LinkedIn session bootstrap] ' +
      JSON.stringify({
        source: 'storage-state',
        suppliedCookieCount: cookies.length,
        importedCookieCount: importedCookies.length,
        liAtImported,
      }) +
      '\\n'
    );

    if (!liAtImported) {
      await persistent.close();
      throw new Error(
        'O cookie li_at não foi aplicado ao contexto persistente. Verifique domínio e validade do storage-state.'
      );
    }
  }

  return {
    browser: null,
    context: persistent.context,
    close: persistent.close,
  };
}

function safeLinkedInUrl(value) {
  try {
    const url = new URL(value);
    if (!isLinkedInUrl(url.href)) return 'URL externa omitida';
    return `${url.origin}${url.pathname}`;
  } catch {
    return 'URL indisponível';
  }
}

function inspectSetCookieHeader(value, now = Date.now()) {
  const parts = String(value ?? '').split(';').map(part => part.trim());
  const first = parts.shift() ?? '';
  const separator = first.indexOf('=');
  const name = separator >= 0 ? first.slice(0, separator).trim() : first.trim();
  const cookieValue = separator >= 0 ? first.slice(separator + 1) : '';
  const maxAge = parts.find(part => /^max-age=/i.test(part));
  const expires = parts.find(part => /^expires=/i.test(part));
  const expiredByMaxAge = maxAge ? Number(maxAge.split('=')[1]) <= 0 : false;
  const expiredByDate = expires
    ? Number.isFinite(Date.parse(expires.slice(expires.indexOf('=') + 1))) &&
      Date.parse(expires.slice(expires.indexOf('=') + 1)) <= now
    : false;

  return {
    name,
    liAtCleared: name === 'li_at' && (!cookieValue || expiredByMaxAge || expiredByDate),
  };
}

function instrumentInitialNavigation(page) {
  let active = true;
  let responseCount = 0;

  const write = (label, data) => {
    if (!active) return;
    process.stderr.write(`[LinkedIn initial navigation] ${label} ${JSON.stringify(data)}\\n`);
  };

  const onRequest = request => {
    if (!active || !isLinkedInUrl(request.url())) return;
    const previous = request.redirectedFrom();
    write('request', {
      url: safeLinkedInUrl(request.url()),
      redirectedFrom: previous ? safeLinkedInUrl(previous.url()) : null,
      resourceType: request.resourceType(),
    });
  };

  const onResponse = async response => {
    if (!active || !isLinkedInUrl(response.url()) || responseCount >= 40) return;
    responseCount += 1;

    let headers = [];
    try {
      headers = await response.headersArray();
    } catch {
      // A ausência de headers não deve interromper a navegação.
    }

    const location = headers.find(header => header.name.toLowerCase() === 'location')?.value;
    const setCookies = headers
      .filter(header => header.name.toLowerCase() === 'set-cookie')
      .map(header => inspectSetCookieHeader(header.value));

    write('response', {
      status: response.status(),
      url: safeLinkedInUrl(response.url()),
      location: location ? safeLinkedInUrl(new URL(location, response.url()).href) : null,
      setCookieNames: setCookies.map(cookie => cookie.name).filter(Boolean),
      liAtCleared: setCookies.some(cookie => cookie.liAtCleared),
    });
  };

  const onRequestFailed = request => {
    if (!active || !isLinkedInUrl(request.url())) return;
    write('request-failed', {
      url: safeLinkedInUrl(request.url()),
      error: request.failure()?.errorText ?? 'falha não identificada',
    });
  };

  page.on('request', onRequest);
  page.on('response', onResponse);
  page.on('requestfailed', onRequestFailed);

  return () => {
    active = false;
    page.off('request', onRequest);
    page.off('response', onResponse);
    page.off('requestfailed', onRequestFailed);
  };
}

async function logAuthenticationDiagnostics(context, page) {
  const cookies = await context.cookies(linkedinBaseUrl).catch(() => []);
  const authCookie = cookies.find(cookie => cookie.name === 'li_at');
  let currentUrl;

  try {
    const url = new URL(page.url());
    currentUrl = `${url.origin}${url.pathname}`;
  } catch {
    currentUrl = 'URL indisponível';
  }

  const diagnostics = {
    currentUrl,
    pageTitle: await page.title().catch(() => 'Título indisponível'),
    linkedinCookieCount: cookies.length,
    cookieNames: cookies.map(cookie => cookie.name).sort(),
    liAtPresent: Boolean(authCookie),
    liAtExpiresAt: authCookie?.expires > 0
      ? new Date(authCookie.expires * 1000).toISOString()
      : authCookie ? 'cookie de sessão' : null,
  };

  process.stderr.write(
    '\\n[LinkedIn authentication diagnostics]\\n' +
    JSON.stringify(diagnostics, null, 2) +
    '\\n'
  );
}

async function main() {
  if (!['login', 'search', 'posts', 'feed', 'jobs', 'all'].includes(mode)) {
    throw new Error(
      `Modo inválido: ${mode}. Use login, feed, jobs ou all.`
    );
  }

  const { browser, context, close } = await launchBrowser();

  try {
    const page = context.pages()[0] ?? await context.newPage();

    if (mode === 'login') {
      await page.goto(`${linkedinBaseUrl}/login`, {
        waitUntil: 'domcontentloaded',
      });

      const rl = createInterface({
        input: stdin,
        output: stdout,
      });

      await rl.question(
        'Entre manualmente na conta SECUNDÁRIA. Depois de entrar, pressione ENTER aqui para salvar a sessão local. '
      );

      rl.close();

      const stateFile = path.join(profile, 'storage-state.json');

      mkdirSync(profile, { recursive: true });

      await context.storageState({ path: stateFile });

      process.stdout.write(
        `Sessão local salva. Arquivo de estado: ${stateFile}\n`
      );

      return;
    }

    if (!isLinkedInUrl(page.url())) {
      const stopNavigationDiagnostics = instrumentInitialNavigation(page);
      try {
        await page.goto(`${linkedinBaseUrl}/feed/`, {
          waitUntil: 'domcontentloaded',
        });
        await page.waitForTimeout(1800);
      } finally {
        stopNavigationDiagnostics();
      }
    } else {
      await page.waitForTimeout(1800);
    }

    if (/\/(login|checkpoint|challenge)/i.test(new URL(page.url()).pathname)) {
      await logAuthenticationDiagnostics(context, page);
      throw new Error(
        'A sessão da conta secundária não está autenticada. Execute npm run linkedin:secondary:login.'
      );
    }

    if (mode === 'jobs') {
      process.stderr.write(
        '\n[LinkedIn] Iniciando coleta de vagas.\n'
      );

      const vacancies = await collectLinkedInJobs(page);

      process.stdout.write(JSON.stringify(vacancies));

      return;
    }

    const posts = new Map();

    const collectionTargets = mode === 'feed' ? ['feed'] : keywords;

    for (const keyword of collectionTargets) {
      const processedCards = new Set();
      if (timeBudget.expired()) {
        process.stderr.write(
          '\n[LinkedIn Posts] Orçamento de tempo esgotado; encerrando as pesquisas restantes.\n'
        );
        break;
      }

      try {
      const targetUrl = mode === 'feed'
        ? `${linkedinBaseUrl}/feed/`
        : `${linkedinBaseUrl}/search/results/content/?keywords=${encodeURIComponent(keyword)}&origin=GLOBAL_SEARCH_HEADER&datePosted=%22past-24h%22&sortBy=%22date_posted%22`;

      process.stderr.write(
        mode === 'feed'
          ? '\\n[LinkedIn Feed] Percorrendo o feed da conta secundária.\\n'
          : `\\n[LinkedIn Posts] Pesquisa: ${keyword}\\n`
      );

      await page.goto(targetUrl, { waitUntil: 'domcontentloaded' });

      await page.waitForTimeout(900);

      const diagnostic = keywordDiagnostics.get(keyword) ?? {
        cards: 0,
        samples: [],
        pages: 0,
        cardElements: 0,
      };
      diagnostic.pages++;
      keywordDiagnostics.set(keyword, diagnostic);

      const maxScrolls = mode === 'feed' ? 10 : 3;
      for (let pageNo = 0; pageNo < maxScrolls; pageNo++) {
        const cards = page.locator(
          'div[data-urn*="urn:li:activity"], div[data-id*="urn:li:activity"], [componentkey^="update-card-focus"], article[data-urn], div.feed-shared-update-v2'
        );

        // O LinkedIn acrescenta cartões ao DOM ao rolar o feed ou a busca.
        // Ignoramos cartões já processados durante esta execução.
        const count = Math.min(await cards.count(), 80);

        const pageDiagnostic = keywordDiagnostics.get(keyword) ?? {
          cards: 0,
          samples: [],
        };

        pageDiagnostic.cardElements =
          (pageDiagnostic.cardElements ?? 0) + count;

        pageDiagnostic.postContainers =
          '[componentkey^="update-card-focus"], activity/aggregate data-urn/data-id';

        keywordDiagnostics.set(keyword, pageDiagnostic);

        for (let i = 0; i < count; i++) {
          const card = cards.nth(i);
          const componentKey = await card.getAttribute('componentkey').catch(() => null);
          const dataUrn = await card.getAttribute('data-urn').catch(() => null);
          const dataId = await card.getAttribute('data-id').catch(() => null);
          const firstPostLink = await card.locator('a[href]').evaluateAll(nodes =>
            nodes.map(node => node.href).find(href =>
              /linkedin\.com\/(?:feed\/update|posts)\//i.test(href)
            ) || null
          ).catch(() => null);
          const cardKey = componentKey || dataUrn || dataId || firstPostLink;

          if (cardKey && processedCards.has(cardKey)) {
            continue;
          }
          if (cardKey) processedCards.add(cardKey);

          const post = await extractCard(page, card, keyword);

          if (post) {
            const key = canonicalPostUrl(post.postUrl);
            const existing = posts.get(key);

            if (!existing) {
              posts.set(key, {
                ...post,
                matchedKeywords: [keyword],
              });
            } else {
              existing.matchedKeywords = [
                ...new Set([
                  ...(existing.matchedKeywords ?? [existing.matchedKeyword]),
                  keyword,
                ]),
              ];

              existing.links = [
                ...new Set([
                  ...(existing.links ?? []),
                  ...(post.links ?? []),
                ]),
              ];

              existing.emails = [
                ...new Set([
                  ...(existing.emails ?? []),
                  ...(post.emails ?? []),
                ]),
              ];

              if (
                (!existing.authorName || !existing.authorUrl) &&
                (post.authorName || post.authorUrl)
              ) {
                existing.authorName =
                  existing.authorName || post.authorName;

                existing.authorUrl =
                  existing.authorUrl || post.authorUrl;
              }
            }
          }
        }

        await page.mouse.wheel(0, mode === 'feed' ? 2200 : 2800);
        await page.waitForTimeout(mode === 'feed' ? 1600 : 1100);
      }
      } catch (error) {
        // Uma pesquisa com falha não derruba as demais.
        process.stderr.write(
          `[LinkedIn Posts] Falha na pesquisa "${keyword}": ${error?.message ?? error}\n`
        );
      }
    }

    // O cartão já foi expandido e os links, e-mails e comentários públicos
    // foram extraídos durante a busca. Evita abrir até 25 URLs individualmente.
    const enriched = [...posts.values()].sort((a, b) => Date.parse(b.datePosted ?? 0) - Date.parse(a.datePosted ?? 0));

    process.stderr.write(
      '[LinkedIn secondary diagnostics]\n' +
      JSON.stringify(Object.fromEntries(keywordDiagnostics), null, 2) +
      '\n'
    );

    if (mode === 'all' || mode === 'feed') {
      process.stderr.write(
        '\n[LinkedIn] Iniciando também a coleta de vagas.\n'
      );

      const vacancies = await collectLinkedInJobs(page);

      process.stdout.write(
        JSON.stringify({
          posts: enriched,
          vacancies,
        })
      );
    } else {
      process.stdout.write(JSON.stringify(enriched));
    }
  } finally {
    if (close) {
      await close();
    } else {
      await context.close();

      if (browser) {
        await browser.close();
      }
    }
  }
}

main().catch(error => {
  console.error(error?.message ?? String(error));
  process.exitCode = 1;
});
