import { spawn } from 'node:child_process';
import { existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = process.cwd();
const outputDir = path.join(root, '.local', 'linkedin-secondary-reports');
const knownPostsFile = path.join(outputDir, 'known-posts.json');
const profileDir = path.join(root, '.local', 'linkedin-secondary-profile');
const storageState = path.join(profileDir, 'storage-state.json');
const timestamp = new Date().toISOString().replace(/[:.]/g, '-');
const jsonFile = path.join(outputDir, `coleta-${timestamp}.json`);
const htmlFile = path.join(outputDir, `coleta-${timestamp}.html`);
const latestHtml = path.join(outputDir, 'ultima-coleta.html');

mkdirSync(outputDir, { recursive: true });

if (!existsSync(storageState)) {
  console.error('Sessão da conta secundária não encontrada. Faça o login local antes da primeira coleta.');
  process.exit(1);
}

if (!existsSync(knownPostsFile)) writeFileSync(knownPostsFile, '[]\n');

const env = {
  ...process.env,
  LINKEDIN_HEADLESS: 'false',
  LINKEDIN_SECONDARY_ACCOUNT_PROFILE: profileDir,
  LINKEDIN_STORAGE_STATE_PATH: storageState,
  LINKEDIN_POSTS_KNOWN_POSTS_FILE: knownPostsFile,
  LINKEDIN_POSTS_LOOKBACK_HOURS: process.env.LINKEDIN_POSTS_LOOKBACK_HOURS ?? '24',
  LINKEDIN_POSTS_TIME_BUDGET_SECONDS: process.env.LINKEDIN_POSTS_TIME_BUDGET_SECONDS ?? '480',
};

console.log('Abrindo o Chromium e iniciando a coleta da conta secundária...');
console.log('A janela do navegador ficará visível durante a raspagem.');

const child = spawn(process.execPath, [
  path.join(root, 'scripts', 'linkedin', 'secondary-account.mjs'),
  'feed',
], { cwd: root, env, stdio: ['ignore', 'pipe', 'inherit'] });

let stdout = '';
child.stdout.setEncoding('utf8');
child.stdout.on('data', chunk => { stdout += chunk; });

const exitCode = await new Promise((resolve, reject) => {
  child.once('error', reject);
  child.once('close', resolve);
});

if (exitCode !== 0) {
  console.error(`A coleta terminou com erro (código ${exitCode}). Nenhum relatório de sucesso foi gerado.`);
  process.exit(exitCode ?? 1);
}

let collection;
try {
  collection = JSON.parse(stdout);
  // Compatibilidade com versões antigas (array) e com a saída atual
  // combinada, que contém publicações do feed e vagas autenticadas.
  if (Array.isArray(collection)) {
    collection = { posts: collection, vacancies: [] };
  }
  if (!collection || typeof collection !== 'object' ||
      !Array.isArray(collection.posts) || !Array.isArray(collection.vacancies)) {
    throw new Error('Formato inesperado: esperava { posts: [], vacancies: [] }.');
  }
} catch (error) {
  console.error('A coleta não retornou JSON válido: ' + error.message);
  process.exit(1);
}

const posts = collection.posts;
const vacancies = collection.vacancies;
const previous = JSON.parse(readFileSync(knownPostsFile, 'utf8'));
const known = new Map((Array.isArray(previous) ? previous : []).map(item => [item.postId || item.postUrl, item]));
for (const post of posts) {
  if (post?.postUrl) known.set(post.postId || post.postUrl, {
    postId: post.postId ?? null,
    postUrl: post.postUrl,
    firstSeenAt: known.get(post.postId || post.postUrl)?.firstSeenAt ?? new Date().toISOString(),
  });
}
writeFileSync(knownPostsFile, JSON.stringify([...known.values()], null, 2) + '\n');

const report = {
  source: 'linkedin-secondary-account',
  collectedAt: new Date().toISOString(),
  lookbackHours: Number(env.LINKEDIN_POSTS_LOOKBACK_HOURS),
  totalPosts: posts.length,
  totalJobs: vacancies.length,
  posts,
  vacancies,
};
writeFileSync(jsonFile, JSON.stringify(report, null, 2) + '\n');

const escapeHtml = value => String(value ?? '').replace(/[&<>"]/g, char => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;',
}[char]));
const postCards = report.posts.map((post, index) => `
  <article class="post">
    <header><strong>${index + 1}. ${escapeHtml(post.title || 'Publicação sem título')}</strong>
    <span>${escapeHtml(post.datePosted || '')}</span></header>
    <p class="author">${escapeHtml(post.authorName || 'Autor não identificado')}</p>
    <p class="body">${escapeHtml(post.text || '').replace(/\n/g, '<br>')}</p>
    <p><a href="${escapeHtml(post.postUrl)}" target="_blank" rel="noopener">Abrir publicação original no LinkedIn</a></p>
    ${(post.links ?? []).length ? '<p>Links encontrados: ' + post.links.map(url => '<a href="' + escapeHtml(url) + '" target="_blank" rel="noopener">' + escapeHtml(url) + '</a>').join(' · ') + '</p>' : ''}
    ${(post.emails ?? []).length ? '<p>E-mails: ' + post.emails.map(escapeHtml).join(', ') + '</p>' : ''}
    <hr>
  </article>`).join('\n');

const jobCards = report.vacancies.map((job, index) => `
  <article class="post">
    <header><strong>${index + 1}. ${escapeHtml(job.title || job.jobTitle || 'Vaga sem título')}</strong></header>
    <p class="author">${escapeHtml(job.companyName || job.company || '')}</p>
    <p class="body">${escapeHtml(job.description || job.text || '').replace(/\n/g, '<br>')}</p>
    ${job.jobUrl || job.url ? '<p><a href="' + escapeHtml(job.jobUrl || job.url) + '" target="_blank" rel="noopener">Abrir vaga no LinkedIn</a></p>' : ''}
    <hr>
  </article>`).join('\\n');

const html = `<!doctype html>
<html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Revisão da coleta LinkedIn</title>
<style>
body{font:16px/1.55 system-ui,sans-serif;max-width:1000px;margin:36px auto;padding:0 20px;color:#202124}
h1{font-size:1.6rem}.meta{color:#5f6368}.post{padding:18px 0}.post header{display:flex;justify-content:space-between;gap:16px}.post header span,.author{color:#5f6368;font-size:.9rem}.body{white-space:normal;overflow-wrap:anywhere}a{color:#145dbf}hr{border:0;border-top:1px solid #ddd}
</style>
<h1>Publicações coletadas — conta secundária</h1>
<p class="meta">Coleta: ${escapeHtml(report.collectedAt)} · Janela: últimas ${report.lookbackHours} horas · Publicações: ${report.totalPosts} · Vagas: ${report.totalJobs}</p>
<p>Revise cada publicação e decida manualmente quais oportunidades devem seguir para validação no TI Vagas. Esta coleta não cadastra nem publica vagas automaticamente.</p>
<h2>Publicações do feed</h2>\n${postCards || '<p>Nenhuma publicação nova foi encontrada nesta execução.</p>'}\n<h2>Vagas da área Vagas</h2>\n${jobCards || '<p>Nenhuma vaga foi encontrada nesta execução.</p>'}
</html>`;
writeFileSync(htmlFile, html);
writeFileSync(latestHtml, html);

console.log(`Coleta concluída: ${report.totalPosts} publicação(ões) no feed e ${report.totalJobs} vaga(s) na área Vagas.`);
console.log('Relatório HTML: ' + htmlFile);
console.log('Dados JSON: ' + jsonFile);

const opener = spawn('xdg-open', [latestHtml], { detached: true, stdio: 'ignore' });
opener.unref();
