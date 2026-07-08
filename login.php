<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $st = $pdo->prepare('SELECT id, username, password_hash, nama_tampilan, role, siswa_id FROM users WHERE username = ? LIMIT 1');
        $st->execute([$username]);
        $user = $st->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_tampilan'] = $user['nama_tampilan'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['siswa_id'] = $user['siswa_id'] !== null ? (int) $user['siswa_id'] : null;
            redirect('dashboard.php');
        }
        $error = 'Login gagal. Periksa username dan password.';
    }
}

$pageTitle = 'Masuk';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — PUIBU</title>
  <link rel="stylesheet" href="<?= e(base_url('css/layout.css')) ?>">
</head>
<body>
  <main style="max-width:420px;margin:3rem auto;padding:1rem;">
    <div class="card">
      <h1 class="page-title" style="margin-top:0;">PUIBU</h1>
      <p style="color:var(--puibu-muted);font-size:0.9rem;">Program Uang Iuran Bulanan — silakan masuk.</p>
      <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
      <?php endif; ?>
      <form method="post" action="">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary">Masuk</button>
      </form>
    </div>
  </main>
</body>
</html>
