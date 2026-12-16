<?php
require_once __DIR__ . '/layout.php';
require_login();
$u = current_user();

$ssrf_out = null; $ssrf_err = null;
$up_msg = null; $up_err = null; $up_link = null;

// ---- SSRF: "fetch avatar from a URL" -------------------------------------
// VULN: fetches any URL with no allow-list and no block on internal addresses,
// then prints the response back.
if (isset($_POST['fetch_url'])) {
    $url = trim($_POST['avatar_url'] ?? '');
    if ($url === '') {
        $ssrf_err = 'Enter a URL.';
    } else {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 5,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        $body = curl_exec($ch);
        if ($body === false) {
            $ssrf_err = 'Could not fetch that URL: ' . curl_error($ch);
        } else {
            $ssrf_out = substr($body, 0, 4000);
        }
        curl_close($ch);
    }
}

// ---- Upload: avatar file --------------------------------------------------
// VULN 1: extension blocklist misses .phtml (which Apache runs as PHP).
// VULN 2: no content inspection. Gated by the deploy token (reachable via SSRF).
if (isset($_POST['do_upload'])) {
    $token = $_POST['deploy_token'] ?? '';
    if (!is_admin($u)) {
        $up_err = 'Deploys are staff-only. Sign in as a staff account to push a build.';
    } elseif (!hash_equals(DEPLOY_TOKEN, $token)) {
        $up_err = 'Invalid deploy token. Uploads are disabled until you supply the current token.';
    } elseif (empty($_FILES['avatar']['name'])) {
        $up_err = 'Choose a file.';
    } else {
        $name = $_FILES['avatar']['name'];
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $blocked = ['php','php3','php4','php5','php7','phps','phar','pht','htaccess'];
        if (in_array($ext, $blocked, true)) {
            $up_err = 'That file type is not allowed. Please upload an image (.jpg, .png, .gif).';
        } else {
            $safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($name));
            $dest = __DIR__ . '/uploads/' . uniqid() . '_' . $safe;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $dest)) {
                $rel = 'uploads/' . basename($dest);
                db()->prepare('UPDATE users SET avatar = ? WHERE id = ?')->execute([$rel, $u['id']]);
                $up_link = $rel;
                $up_msg = 'Uploaded.';
            } else {
                $up_err = 'Upload failed (server).';
            }
        }
    }
    $u = current_user();
}

page_head('Profile');
?>
<header>
  <h1>Your profile</h1>
  <p>Signed in as <b><?= h($u['username']) ?></b><?= is_admin($u) ? ' · staff' : '' ?>.</p>
</header>

<?php if (!empty($u['avatar'])): ?>
  <p class="muted">Current avatar: <a href="/<?= h($u['avatar']) ?>"><?= h($u['avatar']) ?></a></p>
<?php endif; ?>

<form method="post" class="card">
  <header><h2>Set avatar from a URL</h2><p>Paste a link to an image and we'll fetch it for you.</p></header>
  <div class="field">
    <label for="url">Image URL</label>
    <input id="url" type="text" name="avatar_url" placeholder="https://example.com/me.png" value="<?= h($_POST['avatar_url'] ?? '') ?>"<?= $ssrf_err ? ' aria-invalid="true"' : '' ?>>
    <?php if ($ssrf_err) echo '<p class="msg err">' . h($ssrf_err) . '</p>'; ?>
  </div>
  <button type="submit" name="fetch_url" value="1">Fetch</button>
</form>
<?php hint('This fetch runs server-side with no restrictions. Point it inward: <code>http://internal/</code>, then <code>http://internal/latest/meta-data/</code>, and dig to <code>iam/security-credentials/deploy</code>.'); ?>

<?php if ($ssrf_out !== null): ?>
  <figure class="output">
    <figcaption>server response <span><?= strlen($ssrf_out) ?> bytes</span></figcaption>
    <pre><?= h($ssrf_out) ?></pre>
  </figure>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card">
  <header><h2>Upload an avatar</h2><p>Staff only. Image files; a build push also needs the current deploy token.</p></header>
  <?php if ($up_err) echo '<p class="callout err"><strong>Error</strong> ' . h($up_err) . '</p>'; ?>
  <?php if ($up_msg) echo '<p class="callout ok"><strong>Uploaded</strong> <a href="/' . h($up_link) . '">' . h($up_link) . '</a></p>'; ?>
  <div class="field">
    <label for="tok">Deploy token</label>
    <input id="tok" type="text" name="deploy_token" placeholder="deploy_..." value="<?= h($_POST['deploy_token'] ?? '') ?>">
  </div>
  <div class="field">
    <label for="file">Avatar file</label>
    <input id="file" type="file" name="avatar">
  </div>
  <button type="submit" name="do_upload" value="1">Upload</button>
</form>
<?php hint('This deploy is <b>staff-only</b> — grab the admin session first (steal it with the stored XSS). Then the blocklist forgets one PHP-executable extension: <code>.phtml</code>. Upload <code>shell.phtml</code> containing <code>&lt;?php system($_GET["c"]); ?&gt;</code> with the token from the SSRF step, then open it with <code>?c=id</code>.'); ?>
<?php page_foot();
