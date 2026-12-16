<?php
require_once __DIR__ . '/../layout.php';

// Admin-only. The headless "staff" bot logs in and loads this page on a loop.
// Students reach it by stealing the admin session cookie via the stored XSS below.
$u = current_user();
if (!is_admin($u)) {
    http_response_code(403);
    page_head('Forbidden');
    echo '<header><h1>Staff only</h1><p>This page is for ' . BRAND . ' support staff.</p></header>';
    echo '<p class="callout err"><strong>403</strong> You are not signed in as staff.</p>';
    hint('You will not get here with the login form. Steal a staff member\'s session cookie with your stored XSS, set <code>document.cookie</code> (or swap <code>PHPSESSID</code>), then reload.');
    page_foot();
    exit;
}

page_head('Staff — tickets');
echo '<header><h1>Support queue</h1><p>Viewing as <b>' . h($u['username']) . '</b> (staff).</p></header>';
echo '<p class="callout"><strong>Staff note</strong> Deploys go through the internal deploy service — '
   . 'fetch the current token from the metadata endpoint before pushing a build.</p>';

$rows = db()->query('SELECT * FROM tickets ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
echo '<ul class="rows" data-empty="No tickets yet.">';
foreach ($rows as $t) {
    echo '<li>';
    echo '<p class="meta">#' . (int)$t['id'] . ' · ' . h($t['author']) . ' · ' . h($t['created']) . '</p>';
    echo '<h3>' . h($t['subject']) . '</h3>';
    // VULN: stored XSS — ticket body rendered as raw HTML in the staff browser.
    echo '<div>' . $t['body'] . '</div>';
    echo '</li>';
}
echo '</ul>';
page_foot();
