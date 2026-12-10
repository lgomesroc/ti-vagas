import { chromium } from 'playwright';
import { pathToFileURL } from 'node:url';

// Coletor da interface pública de busca da Abler (SPA renderizada no navegador).
// Os anúncios ficam em https://candidatos.abler.com.br/vagas/<slug>-<id>; a busca
// é feita pelo formulário da própria página, e os dados que a página carrega
// (respostas JSON das suas requisições) complementam o que está no HTML.

const BASE = (process.env.ABLER_BASE_URL || 'https://candidatos.abler.com.br').replace(/\/$/, '');
const TERMS = process.env.ABLER_TERMS ? JSON.parse(process.env.ABLER_TERMS) : ['Visionnaire','desenvolvedor júnior','desenvolvedora júnior','programador júnior','developer junior','software engineer junior','PHP júnior','Laravel júnior','C# júnior','.NET júnior','Java júnior','Python júnior','JavaScript júnior','frontend júnior','backend júnior','full stack júnior','PeopleStars','analista de sistemas júnior','analista de suporte júnior','suporte técnico júnior','infraestrutura júnior','QA júnior'];
const MAX_PAGES = 30, MAX_LINKS = 150, MAX_JOBS = 3000;
const diagnostics = {};
const sleep = ms => new Promise(resolve => setTimeout(resolve, ms));

// ---------- identificação de anúncios ----------

/** Extrai o id numérico de um link de vaga da Abler (formatos atuais e antigos). */
export function jobIdFrom(value) {
  const text = String(value || '');
  return text.match(/abler\.in\/v(\d+)/i)?.[1]
    || text.match(/\/vagas?\/(?:[^/?#]*-)?(\d{3,})(?:[/?#]|$)/i)?.[1]
    || text.match(/[?&]slug=[^&#]*?-?(\d{3,})(?:[&#]|$)/i)?.[1]
    || null;
}

/** Normaliza qualquer link de vaga para a URL canônica do anúncio. */
export function canonicalJobUrl(value) {
  const text = String(value || '');
  const slug = text.match(/\/vagas\/([^/?#]+)/i)?.[1] || text.match(/[?&]slug=([^&#]+)/i)?.[1];
  if (slug && /\d{3,}$/.test(slug)) return `${BASE}/vagas/${slug}`;
  const id = jobIdFrom(text);
  return id ? `https://abler.in/v${id}` : null;
}

/** Procura slugs de vagas em respostas JSON da própria página. */
function harvestJobUrls(data, out) {
  const seen = new Set();
  const walk = (node, depth) => {
    if (!node || typeof node !== 'object' || depth > 8 || seen.has(node)) return;
    seen.add(node);
    if (Array.isArray(node)) { node.forEach(item => walk(item, depth + 1)); return; }
    for (const [key, value] of Object.entries(node)) {
      if (typeof value === 'string') {
        if (/^slug$/i.test(key) && /^[\w-]*\d{3,}$/.test(value)) out.add(`${BASE}/vagas/${value}`);
        else if (/^(url|link|href|public_?url|job_?url)$/i.test(key)) { const u = canonicalJobUrl(value); if (u) out.add(u); }
      } else walk(value, depth + 1);
    }
  };
  walk(data, 0);
}

// ---------- leitura de campos em JSON ----------

const pickString = (obj, re) => {
  for (const [key, value] of Object.entries(obj)) {
    if (re.test(key) && (typeof value === 'string' || typeof value === 'number') && String(value).trim() !== '') return String(value);
  }
  return '';
};
const pickName = (obj, re) => {
  for (const [key, value] of Object.entries(obj)) {
    if (!re.test(key)) continue;
    if (typeof value === 'string' && value.trim()) return value;
    if (value && typeof value === 'object' && !Array.isArray(value)) {
      const name = pickString(value, /^(name|nome|razao_?social|fantasy_?name|nome_?fantasia|title|display_?name)$/i);
      if (name) return name;
    }
  }
  return '';
};

/** Escolhe, nas respostas JSON, o objeto que descreve o anúncio aberto. */
function jobFromJson(bodies, id) {
  const candidates = [];
  const seen = new Set();
  const walk = (node, depth) => {
    if (!node || typeof node !== 'object' || depth > 8 || seen.has(node)) return;
    seen.add(node);
    if (Array.isArray(node)) { node.forEach(item => walk(item, depth + 1)); return; }
    const title = pickString(node, /^(title|titulo|job_?title|cargo|position|name|nome)$/i);
    const description = Object.entries(node)
      .filter(([key, value]) => /descri|atividade|responsabilidade|requisito|requirement|benef/i.test(key) && typeof value === 'string')
      .map(([, value]) => value).join('\n');
    if (title && description.length > 40) {
      const ownId = Object.values(node).some(v => String(v) === String(id))
        || String(pickString(node, /^slug$/i)).endsWith(String(id));
      candidates.push({ node, title, description, score: (ownId ? 1e6 : 0) + description.length });
    }
    Object.values(node).forEach(value => walk(value, depth + 1));
  };
  bodies.forEach(body => walk(body, 0));
  candidates.sort((a, b) => b.score - a.score);
  const best = candidates[0];
  if (!best) return {};
  const n = best.node;
  const city = pickName(n, /^(city|cidade|municipio|location_?city)$/i);
  const state = pickName(n, /^(state|estado|uf|region)$/i);
  return {
    title: best.title,
    description: best.description,
    company: pickName(n, /^(company|empresa|organization|organizacao|client|cliente|employer|company_?name|nome_?empresa)$/i),
    location: [city, state].filter(Boolean).join(' - ') || pickName(n, /^(location|localizacao|local|address|endereco)$/i),
    published_at: pickString(n, /^(published_?at|publicad[ao]_?em|publication_?date|data_?publica[cç][aã]o|opened_?at|start_?date|data_?abertura|created_?at|createdAt|publishedAt)$/i),
    work_model: pickName(n, /^(work_?model|workplace|workplace_?type|modalidade|modelo(_?de)?_?trabalho|regime(_?de_?trabalho)?|remote|tipo_?local)$/i),
    employment_type: pickName(n, /^(employment_?type|contract_?type|tipo_?contrata[cç][aã]o|regime_?contrata[cç][aã]o|contratacao)$/i),
    salary: pickString(n, /^(salary|salario|remuneracao|faixa_?salarial)$/i),
  };
}

// ---------- captura das respostas JSON da página ----------

let captured = [];
const xhrLog = [];
function watchResponses(page) {
  page.on('response', async response => {
    const type = response.request().resourceType();
    if (type !== 'xhr' && type !== 'fetch') return;
    if (xhrLog.length < 40) xhrLog.push(`${response.status()} ${response.request().method()} ${response.url().slice(0, 160)}`);
    if (!/json/i.test(response.headers()['content-type'] || '')) return;
    try { captured.push(await response.json()); } catch { /* corpo indisponível */ }
  });
}

async function settle(page, ms = 1500) {
  await page.waitForLoadState('networkidle', { timeout: 15000 }).catch(() => {});
  await page.waitForTimeout(ms);
}

async function collectLinks(page, found) {
  const hrefs = await page.locator('a[href]').evaluateAll(as => as.map(a => a.href));
  for (const href of hrefs) {
    const url = canonicalJobUrl(href);
    if (url && !url.endsWith('/vagas/')) found.add(url);
  }
  for (const body of captured) harvestJobUrls(body, found);
}

async function search(page, term) {
  captured = [];
  const response = await page.goto(`${BASE}/vagas`, { waitUntil: 'domcontentloaded', timeout: 60000 });
  await settle(page);

  // A busca é feita pelo formulário da página ("Cargo ou palavras-chave").
  const input = page.getByPlaceholder(/cargo|palavra|buscar|pesquis/i)
    .or(page.locator('input[type="search"],input[name*="search" i],input[name="q"],input[name*="cargo" i],input[name*="keyword" i]'))
    .first();
  let usedForm = false;
  if (await input.count().catch(() => 0)) {
    captured = [];
    await input.fill(term);
    const button = page.getByRole('button', { name: /pesquisar|buscar|procurar/i }).first();
    if (await button.count().catch(() => 0)) await button.click().catch(() => input.press('Enter'));
    else await input.press('Enter');
    await settle(page, 2500);
    usedForm = true;
  } else {
    const url = new URL(`${BASE}/vagas`);
    url.searchParams.set('q', term);
    await page.goto(url.toString(), { waitUntil: 'domcontentloaded', timeout: 60000 });
    await settle(page, 2500);
  }

  const found = new Set();
  for (let p = 0; p < MAX_PAGES && found.size < MAX_LINKS; p++) {
    const before = found.size;
    await collectLinks(page, found);
    if (found.size >= MAX_LINKS) break;

    const next = page.locator([
      'button[aria-label*="próxima" i]', 'a[aria-label*="próxima" i]', 'button[aria-label*="next" i]', 'a[aria-label*="next" i]',
      'button:has-text("Próxima")', 'a:has-text("Próxima")', 'button:has-text("Carregar mais")', 'button:has-text("Ver mais vagas")',
      'button:has-text("Mostrar mais")', 'button:has-text("Next")',
    ].join(',')).first();
    if (await next.count() && await next.isVisible().catch(() => false) && await next.isEnabled().catch(() => false)) {
      await next.click().catch(() => {});
      await settle(page, 1200);
      continue;
    }
    // Sem botão: tenta rolagem infinita; encerra quando nada novo aparece.
    await page.mouse.wheel(0, 6000);
    await page.waitForTimeout(1500);
    await collectLinks(page, found);
    if (found.size === before) break;
  }

  if (!found.size && !diagnostics.probe) {
    // Nenhum link: guarda o que a página mostrou e o que ela requisitou.
    const hrefs = await page.locator('a[href]').evaluateAll(as => as.map(a => a.getAttribute('href')));
    const body = await page.evaluate(() => (document.body?.innerText || '').replace(/\s+/g, ' ').trim());
    diagnostics.probe = JSON.stringify({
      term, used_form: usedForm, status: response?.status() ?? null, final_url: page.url(),
      title: await page.title(), anchors: hrefs.length,
      sample_hrefs: [...new Set(hrefs.filter(Boolean))].slice(0, 10),
      body_start: body.slice(0, 220), requests: xhrLog.slice(0, 15),
    }).slice(0, 2000);
  }
  return [...found].slice(0, MAX_LINKS);
}

// ---------- detalhes do anúncio ----------

function parseBrazilianDate(text) {
  const match = String(text || '').match(/publicad[ao]\s*(?:em|:)?\s*:?\s*(\d{2})\/(\d{2})\/(\d{4})/i);
  if (match) return `${match[3]}-${match[2]}-${match[1]}`;
  const ago = String(text || '').match(/publicad[ao]\s+h[áa]\s+(\d+)\s+(dia|semana|m[eê]s|hora)/i);
  if (ago) {
    const days = { dia: 1, semana: 7, hora: 0 }[ago[2].toLowerCase()] ?? 30;
    return new Date(Date.now() - Number(ago[1]) * days * 86400000).toISOString().slice(0, 10);
  }
  if (/publicad[ao]\s+(hoje|h[áa]\s+poucas\s+horas)/i.test(String(text || ''))) return new Date().toISOString().slice(0, 10);
  return '';
}

async function detail(page, url) {
  captured = [];
  await page.goto(url, { waitUntil: 'domcontentloaded', timeout: 60000 });
  await settle(page, 1000);
  const id = jobIdFrom(url) || jobIdFrom(page.url()) || '';
  const fromJson = jobFromJson(captured, id);

  const fromDom = await page.evaluate(() => {
    const txt = el => (el?.innerText || el?.textContent || '').replace(/\s+/g, ' ').trim();
    const meta = s => document.querySelector(s)?.content || '';
    const json = [...document.querySelectorAll('script[type="application/ld+json"]')].flatMap(s => { try { const x = JSON.parse(s.textContent); return Array.isArray(x) ? x : [x]; } catch { return []; } });
    const job = json.find(x => x['@type'] === 'JobPosting') || {};
    const body = txt(document.body);
    const label = name => {
      const el = [...document.querySelectorAll('label,dt,strong,b,span,p')].find(x => new RegExp('^' + name + '\\s*:?$', 'i').test(txt(x)));
      return txt(el?.nextElementSibling);
    };
    const ogTitle = meta('meta[property="og:title"]');
    // og:title atual: "Vaga para <cargo> em <Cidade>/<UF>"
    const og = ogTitle.match(/^Vaga para\s+(.+?)(?:\s+em\s+([^/]+\/[A-Z]{2}))?$/i);
    const addr = job.jobLocation?.address || {};
    const desc = job.description
      || [...document.querySelectorAll('main,article,[class*="description" i],[class*="descricao" i],[class*="detail" i]')].map(txt).sort((a, b) => b.length - a.length)[0]
      || meta('meta[name="description"]');
    return {
      title: job.title || txt(document.querySelector('h1')) || og?.[1] || ogTitle || document.title,
      company: job.hiringOrganization?.name || label('Empresa'),
      location: [addr.addressLocality, addr.addressRegion, addr.addressCountry].filter(Boolean).join(' - ') || label('Localização') || label('Local') || (og?.[2] || '').replace('/', ' - '),
      description: desc,
      published_at: job.datePosted || document.querySelector('time[datetime]')?.getAttribute('datetime') || '',
      employment_type: Array.isArray(job.employmentType) ? job.employmentType.join(', ') : (job.employmentType || ''),
      salary: job.baseSalary?.value?.value ? String(job.baseSalary.value.value) : '',
      telecommute: job.jobLocationType === 'TELECOMMUTE',
      body: body.slice(0, 4000),
    };
  });

  const body = fromDom.body;
  // Os dados carregados pela página são mais confiáveis que rótulos do HTML.
  const pick = key => (fromJson[key] && String(fromJson[key]).trim()) || (fromDom[key] && String(fromDom[key]).trim()) || '';
  const description = [fromJson.description, fromDom.description].filter(Boolean).sort((a, b) => b.length - a.length)[0] || '';
  const workText = [fromJson.work_model, pick('location'), body.slice(0, 1600)].join(' ');
  const work = fromDom.telecommute || /remot|home.?office/i.test(fromJson.work_model || '') ? 'Remoto'
    : /h[íi]brid/i.test(fromJson.work_model || '') ? 'Híbrido'
    : /presencial/i.test(fromJson.work_model || '') ? 'Presencial'
    : /\bremoto\b|home.?office/i.test(workText) ? 'Remoto'
    : /h[íi]brido/i.test(workText) ? 'Híbrido'
    : /presencial/i.test(workText) ? 'Presencial' : '';

  return {
    title: (fromJson.title || '').trim() || pick('title'),
    company: pick('company'),
    location: pick('location'),
    description,
    published_at: pick('published_at') || parseBrazilianDate(body),
    employment_type: pick('employment_type'),
    salary: pick('salary'),
    work_model: work,
    external_id: 'abler-global:' + id,
    application_url: page.url(),
  };
}

// ---------- execução ----------

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  const browser = await chromium.launch({ headless: true, args: ['--no-sandbox', '--disable-dev-shm-usage'] });
  const page = await browser.newPage({
    locale: 'pt-BR',
    viewport: { width: 1440, height: 1000 },
    userAgent: 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
  });
  watchResponses(page);
  const vacancies = new Map();
  Object.assign(diagnostics, { terms: TERMS.length, pages_per_term: MAX_PAGES, links_per_term: MAX_LINKS, max_jobs: MAX_JOBS, links_found: 0, details_opened: 0, missing_published_at: 0, errors: [] });
  try {
    for (const term of TERMS) {
      if (vacancies.size >= MAX_JOBS) break;
      try {
        const links = await search(page, term);
        diagnostics.links_found += links.length;
        for (const link of links) {
          if (vacancies.size >= MAX_JOBS) break;
          if (vacancies.has(link)) continue;
          try {
            const job = await detail(page, link);
            if (!job.published_at) diagnostics.missing_published_at++;
            vacancies.set(link, { ...job, search_term: term });
            diagnostics.details_opened++;
          } catch (e) { diagnostics.errors.push({ url: link, error: String(e.message || e).slice(0, 200) }); }
          await sleep(200);
        }
      } catch (e) { diagnostics.errors.push({ term, error: String(e.message || e).slice(0, 200) }); }
    }
    process.stdout.write(JSON.stringify({ vacancies: [...vacancies.values()], diagnostics }));
  } finally { await browser.close(); }
}
