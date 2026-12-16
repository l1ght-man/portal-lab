<?php
require_once __DIR__ . '/layout.php';
page_head('Collected beacons');
$log = @file_get_contents('/data/collected.log') ?: '';
$lines = array_filter(explode("\n", trim($log)));
$lines = array_reverse($lines);
?>
<header>
  <h1>Collected beacons</h1>
  <p>Anything your XSS payload sends to <code>/collect.php</code> shows up here, newest first.</p>
</header>

<?php hint('When the staff bot loads your ticket, its cookie lands here. Copy the <code>PHPSESSID</code> value, set it as your own cookie, then open <a href="/admin/tickets.php">admin/tickets.php</a>.'); ?>

<figure class="output">
  <figcaption>collect.php <span><?= count($lines) ?> hit<?= count($lines) === 1 ? '' : 's' ?></span></figcaption>
  <pre data-empty="Nothing yet. Submit a ticket with a beacon payload and wait ~20s for staff to review it."><?php
    foreach ($lines as $l) echo h($l) . "\n";
  ?></pre>
</figure>
<?php page_foot();
