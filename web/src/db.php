<?php
// SQLite setup + one-time seed. Safe to call on every request.
function db() {
    static $pdo = null;
    if ($pdo) return $pdo;
    $fresh = !file_exists(DB_PATH);
    if ($fresh) { @mkdir(dirname(DB_PATH), 0777, true); }
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    init_schema($pdo);
    return $pdo;
}

function init_schema(PDO $pdo) {
    $pdo->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        is_admin INTEGER NOT NULL DEFAULT 0,
        avatar TEXT DEFAULT ""
    )');
    $pdo->exec('CREATE TABLE IF NOT EXISTS tickets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        subject TEXT NOT NULL,
        body TEXT NOT NULL,
        author TEXT NOT NULL,
        created TEXT NOT NULL
    )');

    // Seed the admin once.
    $st = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
    $st->execute([ADMIN_USER]);
    if ((int)$st->fetchColumn() === 0) {
        $ins = $pdo->prepare('INSERT INTO users (username, password, is_admin) VALUES (?, ?, 1)');
        $ins->execute([ADMIN_USER, ADMIN_PASS]); // plaintext on purpose (weak)
    }

    // Seed one welcome ticket so the admin tickets view is never empty.
    $cnt = (int)$pdo->query('SELECT COUNT(*) FROM tickets')->fetchColumn();
    if ($cnt === 0) {
        $ins = $pdo->prepare('INSERT INTO tickets (subject, body, author, created) VALUES (?,?,?,?)');
        $ins->execute([
            'Welcome to ' . BRAND . ' Support',
            'Staff review new tickets here throughout the day. Describe your issue and we will get back to you.',
            'support-team',
            date('Y-m-d H:i'),
        ]);
    }
}
