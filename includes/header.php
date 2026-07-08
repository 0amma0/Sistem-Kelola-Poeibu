<?php
declare(strict_types=1);
/** @var string $pageTitle */
$cssBase = base_url('css/layout.css');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'PUIBU') ?> — PUIBU</title>
  <link rel="stylesheet" href="<?= e($cssBase) ?>">
</head>
<body>
  <header class="site-header">
    <div class="site-header__inner">
      <div class="site-brand">
        POEIBU
        <small>Program Uang Iuran Bulanan</small>
      </div>
      <nav class="nav" aria-label="Menu utama">
        <?php if (!empty($_SESSION['user_id'])): ?>
          <a href="<?= e(base_url('dashboard.php')) ?>">Beranda</a>
          <?php if (in_array($_SESSION['role'] ?? '', ['bendahara', 'wali_kelas'], true)): ?>
            <a href="<?= e(base_url('pembayaran/index.php')) ?>">Data Pembayaran</a>
            <a href="<?= e(base_url('laporan.php')) ?>">Laporan</a>
          <?php endif; ?>
          <?php if (($_SESSION['role'] ?? '') === 'siswa'): ?>
            <a href="<?= e(base_url('status-saya.php')) ?>">Status Bayar Saya</a>
          <?php endif; ?>
          <?php if (($_SESSION['role'] ?? '') === 'bendahara'): ?>
            <a href="<?= e(base_url('audit.php')) ?>">Riwayat</a>
            <a href="<?= e(base_url('backup.php')) ?>">Backup DB</a>
          <?php endif; ?>
          <span class="nav__user"><?= e($_SESSION['nama_tampilan'] ?? '') ?>
            (<?= e($_SESSION['role'] ?? '') ?>)</span>
          <a href="<?= e(base_url('logout.php')) ?>">Keluar</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main>
