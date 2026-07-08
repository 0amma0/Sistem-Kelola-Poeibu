<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/header.php';

if (!empty($_SESSION['flash_error'])) {
    echo '<div class="alert alert-error">' . e($_SESSION['flash_error']) . '</div>';
    unset($_SESSION['flash_error']);
}
if (!empty($_SESSION['flash_ok'])) {
    echo '<div class="alert alert-success">' . e($_SESSION['flash_ok']) . '</div>';
    unset($_SESSION['flash_ok']);
}

$role = $_SESSION['role'] ?? '';
?>
<h1 class="page-title">Selamat datang, <?= e($_SESSION['nama_tampilan'] ?? '') ?></h1>

<div class="card">
  <p style="margin-top:0;">Anda masuk sebagai
    <?php if ($role === 'bendahara'): ?>
      <span class="badge badge-bendahara">Bendahara</span> — kelola poeibu, riwayat, dan backup database.
    <?php elseif ($role === 'wali_kelas'): ?>
      <span class="badge badge-wali">Wali Kelas</span> — lihat data poeibu dan cetak / unduh laporan.
    <?php else: ?>
      <span class="badge badge-siswa">Siswa</span> — lihat status pembayaran Anda.
    <?php endif; ?>
  </p>
  <div class="actions-inline no-print">
    <?php if (in_array($role, ['bendahara', 'wali_kelas'], true)): ?>
      <a class="btn btn-primary" href="<?= e(base_url('pembayaran/index.php')) ?>">Data iuran</a>
      <a class="btn btn-secondary" href="<?= e(base_url('laporan.php')) ?>">Laporan &amp; ekspor</a>
    <?php endif; ?>
    <?php if ($role === 'siswa'): ?>
      <a class="btn btn-primary" href="<?= e(base_url('status-saya.php')) ?>">Status pembayaran saya</a>
    <?php endif; ?>
    <?php if ($role === 'bendahara'): ?>
      <a class="btn btn-outline" href="<?= e(base_url('audit.php')) ?>">Riwayat</a>
      <a class="btn btn-outline" href="<?= e(base_url('backup.php')) ?>">Backup database</a>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
