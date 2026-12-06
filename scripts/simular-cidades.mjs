// Simula visitantes de várias cidades no TI Vagas.
// Uso:
//   node simular-cidades.mjs                      -> produção, todas as cidades
//   node simular-cidades.mjs curitiba manaus      -> só as cidades citadas
//   BASE_URL=http://127.0.0.1:8000 node simular-cidades.mjs
//   HEADED=1 node simular-cidades.mjs salvador    -> com o navegador visível
import { chromium } from 'playwright';
import { readFileSync, writeFileSync } from 'node:fs';
import { createInterface } from 'node:readline/promises';

const BASE_URL = (process.env.BASE_URL || 'https://ti-vagas.lucianorocha.dev.br').replace(/\/$/, '');
const MAX_PAGES = Number(process.env.MAX_PAGES || 30);
const PAUSE_MS = Number(process.env.PAUSE_MS || 0);
const KEEP_OPEN = process.env.KEEP_OPEN === '1';


// Municípios carregados da base oficial do projeto.
const ARQUIVO_MUNICIPIOS = new URL(
  './ti-vagas/database/data/municipios.csv',
  import.meta.url
);

const CIDADES_PADRAO = new Set([
  'São Paulo', 'Campinas', 'Santos', 'Rio de Janeiro',
  'Belo Horizonte', 'Vitória', 'Curitiba', 'Florianópolis',
  'Porto Alegre', 'Santa Maria', 'Brasília', 'Goiânia',
  'Salvador', 'Recife', 'Fortaleza', 'Teresina',
  'Petrolina', 'Belém', 'Manaus', 'Palmas', 'Laranjal do Jari',
]);

const normalizar = (t) =>
  t.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().trim();

function carregarMunicipios() {
  const conteudo = readFileSync(ARQUIVO_MUNICIPIOS, 'utf8')
    .replace(/^\uFEFF/, '');

  return conteudo
    .split(/\r?\n/)
    .slice(1)
    .filter(Boolean)
    .map((linha) => {
      const [codigo, nome, latitude, longitude] = linha.split(',');
      const lat = Number(latitude);
      const lon = Number(longitude);

      if (!codigo || !nome || !Number.isFinite(lat) || !Number.isFinite(lon)) {
        return null;
      }

      // Pequeno deslocamento para não enviar a coordenada exata da base.
      // O deslocamento alterna o sentido conforme o código IBGE.
      const sinal = Number(codigo.slice(-1)) % 2 === 0 ? 1 : -1;
      return [nome, lat + sinal * 0.0005, lon + sinal * 0.0005];
    })
    .filter(Boolean);
}

const todasCidades = carregarMunicipios();
const argumentos = process.argv.slice(2);
const testarTodos = argumentos.includes('--todos');
const filtros = argumentos
  .filter((arg) => arg !== '--todos')
  .map(normalizar);

const alvo = testarTodos
  ? todasCidades
  : filtros.length
    ? todasCidades.filter(([nome]) =>
        filtros.includes(normalizar(nome))
      )
    : todasCidades.filter(([nome]) =>
        CIDADES_PADRAO.has(nome)
      );

if (filtros.length && alvo.length === 0) {
  console.error('Nenhum município encontrado para:', argumentos.join(', '));
  process.exit(1);
}

console.log(`Municípios carregados: ${todasCidades.length}`);
console.log(`Municípios selecionados para teste: ${alvo.length}`);

async function simular(browser, [nome, latitude, longitude]) {
  // Contexto novo = visitante novo: sem sessão, cookies nem histórico de posição.
  const context = await browser.newContext({
    geolocation: { latitude, longitude, accuracy: 35 },
    permissions: ['geolocation'],
    locale: 'pt-BR',
    serviceWorkers: 'block',
  });
  const page = await context.newPage();
  try {
    await page.goto(`${BASE_URL}/boas-vindas`);
    await page.check('#terms-accepted');
    await Promise.all([page.waitForURL((u) => !u.pathname.includes('boas-vindas')), page.click('#continue-button')]);

    // O script de localização só roda depois que o aviso de cookies é respondido.
    const resposta = page.waitForResponse((r) => r.url().includes('/localizacao/atualizar'), { timeout: 45000 });
    resposta.catch(() => {});
    const modal = page.locator('.cookie-modal-overlay');
    if (await modal.count()) {
      await modal.locator('[value="rejected"]').first().click();
    }
    const r = await resposta;
    if (!r.ok()) return { nome, erro: `HTTP ${r.status()} em /localizacao/atualizar` };
    const json = await r.json();
    if (!json.updated) return { nome, erro: `posição não aceita (${json.reason})` };

    await page.waitForTimeout(2000); // a página recarrega sozinha após 1,2 s

    const vagas = [];
    let truncado = false;
    for (let n = 1; ; n++) {
      const pagina = await page.goto(`${BASE_URL}/?page=${n}`);
      if (!pagina.ok()) return { nome, erro: `HTTP ${pagina.status()} na página ${n}` };
      const itens = await page.locator('.vacancy-card').evaluateAll((cards) => cards.map((c) => {
        const meta = [...c.querySelectorAll('.vacancy-meta span')].map((s) => s.textContent.trim());
        return {
          titulo: c.querySelector('h3').textContent.trim(),
          empresa: c.querySelector('.company').textContent.trim(),
          local: meta.length === 3 ? meta[0] : '',
          modalidade: meta.at(-2),
          link: c.querySelector('h3 a').href,
        };
      }));
      vagas.push(...itens);
      if (itens.length < 12) break;
      if (n === MAX_PAGES) { truncado = true; break; }
      await page.waitForTimeout(500);
    }
    return { nome, regiao: json.region, vagas, truncado };
  } catch (e) {
    return { nome, erro: e.message.split('\n')[0] };
  } finally {
    if (KEEP_OPEN) {
      const rl = createInterface({ input: process.stdin, output: process.stdout });
      await rl.question(`\\n${nome}: navegador aberto. Pressione Enter para continuar...`);
      rl.close();
    } else if (PAUSE_MS > 0) {
      await page.waitForTimeout(PAUSE_MS).catch(() => {});
    }
    await context.close().catch(() => {});
  }
}

const browser = await chromium.launch({ channel: 'chrome', headless: !process.env.HEADED });
const resultados = [];
for (const cidade of alvo) {
  const r = await simular(browser, cidade);
  resultados.push(r);
  if (r.erro) {
    console.log(`✗ ${r.nome}: ${r.erro}`);
  } else {
    const c = {};
    for (const v of r.vagas) c[v.modalidade] = (c[v.modalidade] || 0) + 1;
    console.log(`✓ ${r.nome} -> ${r.regiao}`);
    console.log(`    híbridas: ${c['Híbrido'] || 0} | presenciais: ${c['Presencial'] || 0} | não informado: ${c['Não informado'] || 0} | remotas: ${c['Remoto'] || 0}${r.truncado ? ' (lista cortada em MAX_PAGES)' : ''}`);
  }
  // O servidor aceita 6 envios de posição por minuto e por IP.
  await new Promise((ok) => setTimeout(ok, 12000));
}
await browser.close().catch(() => {});

const csv = (v) => `"${String(v ?? '').replace(/^[=+\-@]/, "'$&").replace(/"/g, '""')}"`;
const linhas = [['cidade', 'regiao', 'modalidade', 'local', 'titulo', 'empresa', 'link']];
for (const r of resultados) {
  for (const v of r.vagas || []) {
    if (v.modalidade !== 'Remoto') linhas.push([r.nome, r.regiao, v.modalidade, v.local, v.titulo, v.empresa, v.link]);
  }
}
writeFileSync('vagas-locais.csv', '﻿' + linhas.map((l) => l.map(csv).join(';')).join('\n'));
console.log('\nVagas não remotas salvas em vagas-locais.csv');
