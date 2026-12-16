// Staff member: logs in as admin and opens the support queue on a
// loop. Any stored XSS in a ticket runs in this admin browser -- which is how a
// student's beacon captures the admin session cookie.
const puppeteer = require('puppeteer');

const BASE = process.env.BASE_URL || 'http://web';
const USER = process.env.ADMIN_USER || 'admin';
const PASS = process.env.ADMIN_PASS || 'admin';
const EVERY = parseInt(process.env.INTERVAL_MS || '20000', 10);
const EXEC = process.env.PUPPETEER_EXECUTABLE_PATH || undefined;

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function triage() {
  const browser = await puppeteer.launch({
    headless: 'new',
    executablePath: EXEC,
    args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
  });
  try {
    const page = await browser.newPage();
    // log in
    await page.goto(`${BASE}/login.php`, { waitUntil: 'domcontentloaded', timeout: 15000 });
    await page.type('input[name="username"]', USER);
    await page.type('input[name="password"]', PASS);
    await Promise.all([
      page.click('button[type="submit"]'),
      page.waitForNavigation({ waitUntil: 'domcontentloaded', timeout: 15000 }).catch(() => {}),
    ]);
    // view the queue -- stored XSS fires here
    await page.goto(`${BASE}/admin/tickets.php`, { waitUntil: 'networkidle2', timeout: 15000 });
    // give async beacons (onerror/new Image()) time to leave
    await sleep(3000);
    console.log(`[bot] triaged the queue at ${new Date().toISOString()}`);
  } catch (e) {
    console.log('[bot] error:', e.message);
  } finally {
    await browser.close();
  }
}

(async () => {
  console.log(`[bot] staff bot starting; reviewing ${BASE}/admin/tickets.php every ${EVERY}ms`);
  // wait for the web service to be reachable
  for (let i = 0; i < 30; i++) {
    try {
      const r = await fetch(`${BASE}/login.php`);
      if (r.ok) break;
    } catch (_) {}
    await sleep(2000);
  }
  // eslint-disable-next-line no-constant-condition
  while (true) {
    await triage();
    await sleep(EVERY);
  }
})();
