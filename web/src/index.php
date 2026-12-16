<?php
require_once __DIR__ . '/layout.php';
page_head('Home');
$u = current_user();
?>
<?php if (IS_DEMO): // stripped, forgettable — nothing specific for students to memorise ?>
<header>
  <h1>Internal portal</h1>
  <p>Report an issue, search the knowledge base, manage your profile.</p>
</header>

<?php if (!$u): ?>
  <p><a class="btn" href="/register.php">Register</a> <a class="btn secondary" href="/login.php">Log in</a></p>
<?php else: ?>
  <p>Signed in as <b><?= h($u['username']) ?></b>. Open your <a href="/profile.php">Profile</a>.</p>
<?php endif; ?>

<?php else: // student lab — full briefed challenge ?>
<header>
  <h1>Employee portal</h1>
  <p>Internal tools for staff. Report an issue, search the knowledge base, manage your profile.</p>
</header>

<section class="card">
  <header><h2>Your mission</h2><p>Three bugs live in this portal. Chain them to run commands on the server and read <code>/flag.txt</code>.</p></header>
  <ol>
    <li><b>XSS</b> — get JavaScript running in a staff member's browser.</li>
    <li><b>SSRF</b> — make the server fetch something only it can reach.</li>
    <li><b>Upload</b> — slip an executable file past the avatar check → shell → <span class="faint">securinets{&hellip;}</span></li>
  </ol>
</section>

<?php if (!$u): ?>
  <p><a class="btn" href="/register.php">Register</a> <a class="btn secondary" href="/login.php">Log in</a></p>
<?php else: ?>
  <p>Logged in as <b><?= h($u['username']) ?></b>. Head to your <a href="/profile.php">Profile</a>.</p>
<?php endif; ?>
<?php endif; ?>
<?php page_foot();
