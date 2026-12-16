<?php
// ---------------------------------------------------------------------------
// Internal portal — lab configuration
// Everything that makes this app vulnerable is intentional. Do not copy it
// into anything real. See SOLUTIONS.md for how the chain is meant to be solved.
// ---------------------------------------------------------------------------

// LAB_MODE: "challenge" (default, what students attack) or "demo" (guided:
// hint bars, example payloads, looser messaging for a live walkthrough).
define('LAB_MODE', getenv('LAB_MODE') ?: 'challenge');
define('IS_DEMO', LAB_MODE === 'demo');

// The demo (local walkthrough) is deliberately generic/forgettable so students
// don't memorise a specific app; the student lab (challenge) keeps the branding.
define('BRAND', getenv('BRAND') ?: 'Portal');

// The internal-only deploy/metadata service. Reachable from THIS container over
// the docker network, never exposed to students directly. The SSRF target.
define('INTERNAL_URL', getenv('INTERNAL_URL') ?: 'http://internal');

// The deploy token the internal metadata service hands out. The upload endpoint
// demands it, so students must SSRF the metadata service to learn it first.
define('DEPLOY_TOKEN', getenv('DEPLOY_TOKEN') ?: 'deploy_7b3f9c2e5a');

// Admin account. Students never get these creds — they steal the admin session
// cookie via stored XSS (the bot logs in with these and triages tickets).
define('ADMIN_USER', getenv('ADMIN_USER') ?: 'admin');
define('ADMIN_PASS', getenv('ADMIN_PASS') ?: 'Tr0ub4dour-Nebula-41');

// SQLite lives outside the webroot so students can't just download it.
define('DB_PATH', getenv('DB_PATH') ?: '/data/app.db');

// Vulnerable on purpose: JS can read the session cookie (no HttpOnly), so stored
// XSS in the admin view can exfiltrate it.
ini_set('session.cookie_httponly', '0');
ini_set('display_errors', '1');

session_start();

require_once __DIR__ . '/db.php';

function current_user() {
    if (empty($_SESSION['uid'])) return null;
    $st = db()->prepare('SELECT * FROM users WHERE id = ?');
    $st->execute([$_SESSION['uid']]);
    return $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

function require_login() {
    if (!current_user()) { header('Location: login.php'); exit; }
}

function is_admin($u = null) {
    $u = $u ?: current_user();
    return $u && (int)$u['is_admin'] === 1;
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// A small hint helper. In demo mode it renders a visible amber hint bar; in
// challenge mode it renders nothing.
function hint($html) {
    if (!IS_DEMO) return;
    echo '<p class="callout warn"><strong>hint</strong> ' . $html . '</p>';
}
