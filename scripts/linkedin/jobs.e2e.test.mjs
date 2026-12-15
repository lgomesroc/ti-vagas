import test from 'node:test';
import assert from 'node:assert/strict';
import http from 'node:http';
import { spawn } from 'node:child_process';
import { existsSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const script = fileURLToPath(new URL('./jobs.mjs', import.meta.url));

/**
 * Sobe um servidor local que imita o endpoint público do LinkedIn e registra
 * as requisições recebidas. handler(req, res, count) decide a resposta.
 */
async function withServer(handler, run) {
  const requests = [];
  const server = http.createServer((req, res) => {
    requests.push(req.url);
    handler(req, res, requests.length);
  });
  await new Promise(resolve => server.listen(0, '127.0.0.1', resolve));
  try {
    return await run(`http://127.0.0.1:${server.address().port}`, requests);
  } finally {
    await new Promise(resolve => server.close(resolve));
  }
}

function runScript(baseUrl, extraEnv = {}) {
  return new Promise(resolve => {
    const child = spawn(process.execPath, [script], {
      env: {
        ...process.env,
        LINKEDIN_JOBS_BASE_URL: baseUrl,
        // Fora do Brasil o geoId vem do typeahead, que os testes simulam.
        LINKEDIN_JOBS_LOCATION: 'Portugal',
        LINKEDIN_JOBS_DELAY_MS: '500',
        LINKEDIN_JOBS_JITTER_MS: '0',
        LINKEDIN_JOBS_MAX_RETRIES: '2',
        LINKEDIN_JOBS_BACKOFF_BASE_MS: '10',
        LINKEDIN_JOBS_BACKOFF_MAX_MS: '100',
        ...extraEnv,
      },
    });
    let stdout = '';
    let stderr = '';
    child.stdout.on('data', chunk => { stdout += chunk; });
    child.stderr.on('data', chunk => { stderr += chunk; });
    child.on('close', code => resolve({ code, stdout, stderr }));
  });
}

test('429 persistente na etapa do geoId: tentativas limitadas, código 75 e marcador', async () => {
  await withServer((req, res) => {
    res.writeHead(429, { 'Retry-After': '0' });
    res.end('Too Many Requests');
  }, async (baseUrl, requests) => {
    const result = await runScript(baseUrl);
    assert.equal(result.code, 75);
    assert.equal(result.stdout, '');
    assert.match(result.stderr, /LINKEDIN_RATE_LIMITED retry_after=0 attempts=3/);
    assert.match(result.stderr, /COLETA INTERROMPIDA/);
    assert.match(result.stderr, /pesquisas concluídas: 0\//);
    assert.equal(requests.length, 3);
    assert.ok(requests.every(url => url.includes('typeaheadHits')));
  });
});

test('Retry-After acima do teto interrompe de imediato, sem esperar nem insistir', async () => {
  await withServer((req, res) => {
    res.writeHead(429, { 'Retry-After': '3600' });
    res.end();
  }, async (baseUrl, requests) => {
    const startedAt = Date.now();
    const result = await runScript(baseUrl);
    assert.equal(result.code, 75);
    assert.match(result.stderr, /LINKEDIN_RATE_LIMITED retry_after=3600/);
    assert.equal(requests.length, 1);
    assert.ok(Date.now() - startedAt < 10000);
  });
});

test('recupera-se de um 429 transitório e conclui a coleta normalmente', async () => {
  await withServer((req, res, count) => {
    if (count === 1) {
      res.writeHead(429, { 'Retry-After': '0' });
      res.end();
      return;
    }
    if (req.url.includes('typeaheadHits')) {
      res.writeHead(200, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify([{ id: '106057199' }]));
      return;
    }
    res.writeHead(200, { 'Content-Type': 'text/html' });
    res.end('<html></html>');
  }, async (baseUrl, requests) => {
    const result = await runScript(baseUrl);
    assert.equal(result.code, 0, result.stderr);
    assert.equal(result.stdout, '[]');
    assert.match(result.stderr, /HTTP 429 em .*typeaheadHits/);
    assert.ok(requests.length > 2);
  });
});

test('erros que não são 429 continuam saindo com código 1', async () => {
  await withServer((req, res) => {
    res.writeHead(500);
    res.end();
  }, async baseUrl => {
    const result = await runScript(baseUrl);
    assert.equal(result.code, 1);
    assert.doesNotMatch(result.stderr, /LINKEDIN_RATE_LIMITED/);
  });
});

test('respeita o intervalo mínimo configurado entre requisições', async () => {
  const stamps = [];
  await withServer((req, res) => {
    stamps.push(Date.now());
    if (req.url.includes('typeaheadHits')) {
      res.writeHead(200, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify([{ id: '1' }]));
      return;
    }
    res.writeHead(200, { 'Content-Type': 'text/html' });
    res.end('<html></html>');
  }, async baseUrl => {
    const result = await runScript(baseUrl, { LINKEDIN_JOBS_DELAY_MS: '700' });
    assert.equal(result.code, 0, result.stderr);
  });
  assert.ok(stamps.length >= 3);
  for (let i = 1; i < stamps.length; i++) {
    assert.ok(stamps[i] - stamps[i - 1] >= 650, 'intervalo entre requisições ' + i);
  }
});

test('anúncio cujo detalhe já foi consultado não gera nova requisição detalhada', async () => {
  const directory = mkdtempSync(path.join(tmpdir(), 'ti-vagas-linkedin-known-'));
  const knownFile = path.join(directory, 'known.json');
  const scanFile = path.join(directory, 'scans.jsonl');
  writeFileSync(knownFile, JSON.stringify(['123456']));
  const card = `<li>
    <div data-entity-urn="urn:li:jobPosting:123456"></div>
    <time datetime="${new Date().toISOString()}"></time>
    <h3 class="base-search-card__title">Desenvolvedor Júnior</h3>
    <h4 class="base-search-card__subtitle">Acme Tecnologia</h4>
    <span class="job-search-card__location">Brasil</span>
  </li>`;

  try {
    await withServer((req, res) => {
      if (req.url.includes('typeaheadHits')) {
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify([{ id: '1' }]));
        return;
      }
      if (req.url.includes('/jobs-guest/jobs/api/seeMoreJobPostings/search')) {
        res.writeHead(200, { 'Content-Type': 'text/html' });
        res.end(card);
        return;
      }
      res.writeHead(500);
      res.end();
    }, async (baseUrl, requests) => {
      const result = await runScript(baseUrl, {
        LINKEDIN_JOBS_KNOWN_IDS_FILE: knownFile,
        LINKEDIN_JOBS_SCAN_LOG_FILE: scanFile,
      });
      assert.equal(result.code, 0, result.stderr);
      assert.equal(result.stdout, '[]');
      assert.equal(requests.filter(url => url.includes('/jobPosting/')).length, 0);
      assert.match(result.stderr, /Detalhes já consultados e ignorados: 1/);
    });
    assert.equal(existsSync(scanFile), false, 'IDs conhecidos não devem gerar registro de nova consulta.');
  } finally {
    rmSync(directory, { recursive: true, force: true });
  }
});

test('registra o ID depois de receber a resposta detalhada mesmo quando a descrição não existe', async () => {
  const directory = mkdtempSync(path.join(tmpdir(), 'ti-vagas-linkedin-scanned-'));
  const scanFile = path.join(directory, 'scans.jsonl');
  const card = `<li>
    <div data-entity-urn="urn:li:jobPosting:654321"></div>
    <time datetime="${new Date().toISOString()}"></time>
    <h3 class="base-search-card__title">Analista de Suporte Júnior</h3>
    <h4 class="base-search-card__subtitle">Acme Tecnologia</h4>
    <span class="job-search-card__location">Brasil</span>
  </li>`;

  try {
    await withServer((req, res) => {
      if (req.url.includes('typeaheadHits')) {
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify([{ id: '1' }]));
        return;
      }
      if (req.url.includes('/jobs-guest/jobs/api/seeMoreJobPostings/search')) {
        res.writeHead(200, { 'Content-Type': 'text/html' });
        res.end(card);
        return;
      }
      if (req.url.includes('/jobs-guest/jobs/api/jobPosting/654321')) {
        res.writeHead(200, { 'Content-Type': 'text/html' });
        res.end('<html><body>Sem descrição disponível</body></html>');
        return;
      }
      res.writeHead(404);
      res.end();
    }, async (baseUrl, requests) => {
      const result = await runScript(baseUrl, { LINKEDIN_JOBS_SCAN_LOG_FILE: scanFile });
      assert.equal(result.code, 0, result.stderr);
      assert.equal(result.stdout, '[]');
      assert.equal(requests.filter(url => url.includes('/jobPosting/654321')).length, 1);
    });
    const records = readFileSync(scanFile, 'utf8').trim().split('\n').map(line => JSON.parse(line));
    assert.equal(records.length, 1);
    assert.equal(records[0].jobId, '654321');
    assert.equal(records[0].httpStatus, 200);
  } finally {
    rmSync(directory, { recursive: true, force: true });
  }
});

test('orçamento de tempo esgotado devolve resultado parcial (código 0), mais recentes primeiro', async () => {
  const hour = 3600 * 1000;
  // ids 1001..1008; quanto maior o id, mais antigo o anúncio.
  const cards = Array.from({ length: 8 }, (_, index) => `<li>
    <div data-entity-urn="urn:li:jobPosting:${1001 + index}"></div>
    <time datetime="${new Date(Date.now() - (index + 1) * hour).toISOString()}"></time>
    <h3 class="base-search-card__title">Desenvolvedor Júnior ${index}</h3>
    <h4 class="base-search-card__subtitle">Acme Tecnologia</h4>
    <span class="job-search-card__location">Brasil</span>
  </li>`).join('\n');
  const detail = '<div class="show-more-less-html__markup">Descrição completa da vaga para desenvolvedor júnior com mais de trinta caracteres.</div></section>';

  await withServer((req, res) => {
    if (req.url.includes('typeaheadHits')) {
      res.writeHead(200, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify([{ id: '1' }]));
      return;
    }
    if (req.url.includes('/jobs-guest/jobs/api/seeMoreJobPostings/search')) {
      res.writeHead(200, { 'Content-Type': 'text/html' });
      res.end(cards);
      return;
    }
    res.writeHead(200, { 'Content-Type': 'text/html' });
    res.end(detail);
  }, async (baseUrl, requests) => {
    const startedAt = Date.now();
    const result = await runScript(baseUrl, {
      LINKEDIN_JOBS_TIME_BUDGET_SECONDS: '3',
      LINKEDIN_JOBS_DELAY_MS: '500',
    });

    assert.equal(result.code, 0, result.stderr);
    assert.match(result.stderr, /Orçamento de tempo esgotado/);
    assert.ok(Date.now() - startedAt < 8000, 'deve terminar logo após o orçamento, sem varrer todas as vagas');

    const vacancies = JSON.parse(result.stdout);
    assert.ok(vacancies.length >= 1 && vacancies.length < 8, 'resultado parcial: ' + vacancies.length);

    const detailIds = requests
      .filter(url => url.includes('/jobPosting/'))
      .map(url => Number(url.split('/jobPosting/')[1]));
    assert.ok(detailIds.length < 8);
    assert.deepEqual(detailIds, [...detailIds].sort((a, b) => a - b), 'detalhes das vagas mais recentes primeiro');
  });
});

/** Imita o LinkedIn para a busca dedicada a uma empresa. */
function companyServer({ typeahead, cardsFor }) {
  return (req, res) => {
    const url = new URL(req.url, 'http://local');
    if (url.pathname.endsWith('/typeaheadHits')) {
      res.writeHead(200, { 'Content-Type': 'application/json' });
      return res.end(JSON.stringify(url.searchParams.get('typeaheadType') === 'GEO' ? [{ id: '1' }] : typeahead));
    }
    res.writeHead(200, { 'Content-Type': 'text/html' });
    if (url.pathname.endsWith('/search')) return res.end(cardsFor(url.searchParams));
    res.end('<div class="show-more-less-html__markup">Descrição completa da vaga para pessoa desenvolvedora júnior.</div></section>');
  };
}

const companyCard = (id, title, company, publishedAt = new Date()) => `<li>
  <div data-entity-urn="urn:li:jobPosting:${id}"></div>
  <time datetime="${publishedAt.toISOString()}"></time>
  <h3 class="base-search-card__title">${title}</h3>
  <h4 class="base-search-card__subtitle">${company}</h4>
  <span class="job-search-card__location">Brasil</span>
</li>`;

test('com o ID da empresa informado, pesquisa por ele e não gasta detalhe com vaga sênior', async () => {
  await withServer(companyServer({
    typeahead: [],
    cardsFor: () => companyCard(1, 'Desenvolvedor Júnior', 'CAST group')
      + companyCard(2, 'Desenvolvedor Sênior', 'CAST group')
      + companyCard(3, 'Desenvolvedor Júnior', 'Castrol'),
  }), async (baseUrl, requests) => {
    const result = await runScript(baseUrl, { LINKEDIN_JOBS_COMPANY_FILTER: 'CAST', LINKEDIN_JOBS_COMPANY_IDS: '42' });
    assert.equal(result.code, 0, result.stderr);
    assert.deepEqual(JSON.parse(result.stdout).map(job => job.external_id), ['linkedin-jobs:1']);

    const searches = requests.filter(url => url.includes('/search'));
    assert.equal(searches.length, 1, 'uma única pesquisa, em vez de uma por termo');
    assert.match(searches[0], /f_C=42(&|$)/);
    assert.equal(requests.filter(url => url.includes('/jobPosting/')).length, 1);
  });
});

test('sem ID, pesquisa o nome da empresa e não consulta o typeahead', async () => {
  await withServer(companyServer({
    typeahead: [],
    cardsFor: () => companyCard(7, 'Analista de Suporte Júnior', 'Mercado Eletronico'),
  }), async (baseUrl, requests) => {
    const result = await runScript(baseUrl, { LINKEDIN_JOBS_COMPANY_FILTER: 'Mercado Eletrônico', LINKEDIN_JOBS_LOCATION: 'Brasil' });
    assert.equal(result.code, 0, result.stderr);
    assert.equal(JSON.parse(result.stdout).length, 1);
    assert.equal(requests.filter(url => url.includes('typeaheadHits')).length, 0);

    const searches = requests.filter(url => url.includes('/search'));
    assert.equal(searches.length, 1);
    const params = new URL(searches[0], baseUrl).searchParams;
    assert.equal(params.get('keywords'), 'Mercado Eletrônico');
    assert.equal(params.get('geoId'), '106057199');
  });
});

test('429 no meio dos detalhes entrega as vagas já lidas, em vez de perdê-las', async () => {
  // A ordenação de produção é da publicação mais recente para a mais antiga.
  // Fixamos as datas para garantir que a vaga 11 seja detalhada antes da 12.
  const now = Date.now();
  const firstPublishedAt = new Date(now + 60_000);
  const secondPublishedAt = new Date(now);

  const serve = companyServer({
    typeahead: [],
    cardsFor: () => companyCard(11, 'Desenvolvedor Júnior', 'BRQ', firstPublishedAt)
      + companyCard(12, 'Programador Júnior', 'BRQ', secondPublishedAt),
  });

  await withServer((req, res) => {
    if (req.url.includes('/jobPosting/12')) {
      res.writeHead(429, { 'Retry-After': '0' });
      return res.end();
    }
    serve(req, res);
  }, async (baseUrl, requests) => {
    const result = await runScript(baseUrl, { LINKEDIN_JOBS_COMPANY_FILTER: 'BRQ' });
    assert.equal(result.code, 0, result.stderr);
    assert.deepEqual(JSON.parse(result.stdout).map(job => job.external_id), ['linkedin-jobs:11']);

    const detailRequests = requests.filter(url => url.includes('/jobPosting/'));
    assert.deepEqual(detailRequests, [
      '/jobs-guest/jobs/api/jobPosting/11',
      '/jobs-guest/jobs/api/jobPosting/12',
      '/jobs-guest/jobs/api/jobPosting/12',
      '/jobs-guest/jobs/api/jobPosting/12',
    ]);
  });
});
