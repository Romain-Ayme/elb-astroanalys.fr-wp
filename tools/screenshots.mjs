// Visual regression helper: node tools/screenshots.mjs <outDir>
// Env: BASE (default http://localhost:8891), PLAYWRIGHT_PATH (dir containing node_modules/playwright, if not installed locally)
import { createRequire } from 'node:module';
import { mkdirSync, statSync } from 'node:fs';
import path from 'node:path';

const BASE = (process.env.BASE || 'http://localhost:8891').replace(/\/$/, '');
const outDir = process.argv[2];
if (!outDir) {
  console.error('Usage: node tools/screenshots.mjs <outDir>');
  process.exit(1);
}

// Paths verified against the restored test site (permalinks: /%year%/%monthnum%/%day%/%postname%/).
// optional: skipped when the page does not exist (404) on the target site.
const PAGES = {
  accueil: { path: '/' },
  blog: { path: '/dernieres-publications/' },
  article: { path: '/2026/07/09/historique/' },
  archive: { path: '/category/categorie-3/' },
  mentions: { path: '/mentions-legales/', optional: true },
  '404': { path: '/introuvable/', expect404: true },
};

const VIEWPORTS = {
  desktop: { width: 1440, height: 900 },
  mobile: { width: 390, height: 844 },
};

const require = createRequire(path.join(process.env.PLAYWRIGHT_PATH || process.cwd(), 'noop.js'));
const { chromium } = require('playwright');

mkdirSync(outDir, { recursive: true });
const browser = await chromium.launch();
const written = [];
let failures = 0;
for (const [vpName, viewport] of Object.entries(VIEWPORTS)) {
  const context = await browser.newContext({ viewport });
  const page = await context.newPage();
  for (const [name, def] of Object.entries(PAGES)) {
    const res = await page.goto(BASE + def.path, { waitUntil: 'networkidle' });
    const status = res ? res.status() : 0;
    if (def.optional && status === 404) {
      console.log(`skip ${name}-${vpName} (404 ${def.path})`);
      continue;
    }
    const expected = def.expect404 ? 404 : 200;
    if (status !== expected) {
      failures++;
      console.error(`ERROR ${name}-${vpName}: HTTP ${status}, expected ${expected}`);
    }
    const file = path.join(outDir, `${name}-${vpName}.png`);
    await page.screenshot({ path: file, fullPage: true, animations: 'disabled' });
    written.push(file);
    console.log(`${file} [${status}] ${statSync(file).size} bytes`);
  }
  await context.close();
}
await browser.close();
console.log(`${written.length} screenshots written`);
if (failures) process.exit(1);
