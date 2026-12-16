<?php
require_once __DIR__ . '/layout.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $st = db()->prepare('SELECT * FROM users WHERE username = ?');
    $st->execute([$u]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if ($row && hash_equals($row['password'], $p)) {
        $_SESSION['uid'] = (int)$row['id'];
        header('Location: profile.php'); exit;
    }
    $err = 'Wrong username or password.';
}
page_head('Login');
?>
<form method="post" class="card auth">
  <header><h1>Log in</h1><p>Use your <?= BRAND ?> account.</p></header>
  <div class="field">
    <label for="u">Username</label>
    <input id="u" type="text" name="username" autocomplete="username" autofocus<?= $err ? ' aria-invalid="true"' : '' ?>>
  </div>
  <div class="field">
    <label for="p">Password</label>
    <input id="p" type="password" name="password" autocomplete="current-password"<?= $err ? ' aria-invalid="true"' : '' ?>>
    <?php if ($err) echo '<p class="msg err">' . h($err) . '</p>'; ?>
  </div>
  <button type="submit">Log in</button>
  <footer><span>No account? <a href="register.php">Register</a></span></footer>
</form>
<?php page_foot();
