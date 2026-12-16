<?php
require_once __DIR__ . '/layout.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u === '' || $p === '') {
        $err = 'Pick a username and password.';
    } else {
        try {
            $st = db()->prepare('INSERT INTO users (username, password, is_admin) VALUES (?, ?, 0)');
            $st->execute([$u, $p]);
            $_SESSION['uid'] = (int)db()->lastInsertId();
            header('Location: profile.php'); exit;
        } catch (PDOException $e) {
            $err = 'That username is taken.';
        }
    }
}
page_head('Register');
?>
<form method="post" class="card auth">
  <header><h1>Create an account</h1><p>Anyone can self-register for the portal.</p></header>
  <div class="field">
    <label for="u">Username</label>
    <input id="u" type="text" name="username" autocomplete="username" autofocus<?= $err ? ' aria-invalid="true"' : '' ?>>
    <?php if ($err) echo '<p class="msg err">' . h($err) . '</p>'; ?>
  </div>
  <div class="field">
    <label for="p">Password</label>
    <input id="p" type="password" name="password" autocomplete="new-password">
  </div>
  <button type="submit">Register</button>
  <footer><span>Already have an account? <a href="login.php">Log in</a></span></footer>
</form>
<?php page_foot();
