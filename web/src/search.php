<?php
require_once __DIR__ . '/layout.php';
page_head('Search');
$q = $_GET['q'] ?? '';
?>
<header><h1>Knowledge base search</h1></header>

<form method="get" class="card">
  <div class="field">
    <label for="q">Search articles</label>
    <input id="q" type="text" name="q" value="<?= h($q) ?>" autofocus>
  </div>
  <button type="submit">Search</button>
</form>

<?php if ($q !== ''): ?>
  <?php // VULN: reflected XSS — the query is echoed back without encoding. ?>
  <p class="muted">No articles found for: <?= $q ?></p>
  <?php hint('The text after the colon is printed raw. Try <code>&lt;script&gt;alert(1)&lt;/script&gt;</code>, or put it in the <code>?q=</code> parameter.'); ?>
<?php endif; ?>
<?php page_foot();
