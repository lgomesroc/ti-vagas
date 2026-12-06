import fs from 'node:fs/promises';
import path from 'node:path';

function isProcessAlive(pid) {
  if (!Number.isInteger(pid) || pid <= 0) return false;
  try {
    process.kill(pid, 0);
    return true;
  } catch (error) {
    return error?.code === 'EPERM';
  }
}

async function acquireProfileLock(profileDir) {
  const lockPath = path.join(profileDir, '.ti-vagas-browser.lock');

  for (let attempt = 0; attempt < 2; attempt++) {
    try {
      const handle = await fs.open(lockPath, 'wx', 0o600);
      await handle.writeFile(JSON.stringify({
        pid: process.pid,
        startedAt: new Date().toISOString(),
      }));
      return { handle, lockPath };
    } catch (error) {
      if (error?.code !== 'EEXIST') throw error;

      let lock;
      let stat;
      try {
        [lock, stat] = await Promise.all([
          fs.readFile(lockPath, 'utf8').then(JSON.parse),
          fs.stat(lockPath),
        ]);
      } catch {
        // Arquivo incompleto só é considerado abandonado depois de 2 minutos,
        // evitando remover o lock enquanto outra execução ainda o escreve.
        const ageMs = Date.now() - (stat?.mtimeMs ?? Date.now());
        if (ageMs < 120000) {
          const conflict = new Error('O perfil persistente já está em uso por outra execução (lock ainda não identificado).');
          conflict.code = 'PROFILE_ALREADY_IN_USE';
          throw conflict;
        }
        await fs.rm(lockPath, { force: true });
        continue;
      }

      if (isProcessAlive(Number(lock.pid))) {
        const conflict = new Error(`O perfil persistente já está em uso pelo processo ${lock.pid}, iniciado em ${lock.startedAt ?? 'data desconhecida'}.`);
        conflict.code = 'PROFILE_ALREADY_IN_USE';
        throw conflict;
      }

      // O processo dono não existe mais: lock órfão deixado por encerramento
      // abrupto (por exemplo, Ctrl+C ou fechamento forçado do terminal).
      await fs.rm(lockPath, { force: true });
    }
  }

  const conflict = new Error('Não foi possível adquirir o bloqueio do perfil persistente.');
  conflict.code = 'PROFILE_ALREADY_IN_USE';
  throw conflict;
}

/**
 * Abre um contexto Chromium persistente, exclusivo para uma execução.
 * O lock é recuperado automaticamente quando o processo anterior já morreu.
 */
export async function launchPersistentBrowser({
  chromium,
  profileDir,
  launchOptions = {},
  contextOptions = {},
}) {
  if (!chromium?.launchPersistentContext) {
    throw new TypeError('É necessário fornecer chromium.launchPersistentContext.');
  }

  if (!profileDir || typeof profileDir !== 'string') {
    throw new TypeError('profileDir deve ser um caminho não vazio.');
  }

  const resolvedProfileDir = path.resolve(profileDir);
  await fs.mkdir(resolvedProfileDir, { recursive: true });

  const { handle: lockHandle, lockPath } = await acquireProfileLock(resolvedProfileDir);
  let context;

  try {
    context = await chromium.launchPersistentContext(
      resolvedProfileDir,
      contextOptions,
    );

    let closed = false;

    return {
      context,
      profileDir: resolvedProfileDir,
      async close() {
        if (closed) return;
        closed = true;

        try {
          await context.close();
        } finally {
          await lockHandle.close();
          await fs.rm(lockPath, { force: true });
        }
      },
    };
  } catch (error) {
    await lockHandle.close().catch(() => {});
    await fs.rm(lockPath, { force: true }).catch(() => {});
    throw error;
  }
}
