<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_roles(['siswa']);

$sid = $_SESSION['siswa_id'] ?? null;
if ($sid === null || $sid < 1) {
    $pageTitle = 'Status Pembayaran';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-error">Akun Anda belum dihubungkan ke data siswa. Hubungi bendahara.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$st = $pdo->prepare(
    'SELECT s.nis, s.nama, k.nama_kelas FROM siswa s INNER JOIN kelas k ON k.id = s.kelas_id WHERE s.id = ?'
);
$st->execute([(int) $sid]);
$profil = $st->fetch();
if (!$profil) {
    $pageTitle = 'Status Pembayaran';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-error">Data siswa tidak ditemukan.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$st2 = $pdo->prepare(
    'SELECT bulan, tahun, jumlah, tanggal_bayar, keterangan FROM pembayaran_iuran WHERE siswa_id = ? ORDER BY tahun DESC, bulan DESC'
);
$st2->execute([(int) $sid]);
$rows = $st2->fetchAll();

$pageTitle = 'Status Pembayaran Saya';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Status Pembayaran Iuran</h1>

<div class="card">
  <p style="margin-top:0;">
    <strong><?= e($profil['nama']) ?></strong> — NIS <?= e($profil['nis']) ?> — Kelas <?= e($profil['nama_kelas']) ?>
  </p>
  <p style="font-size:0.9rem;color:var(--puibu-muted);">Anda hanya dapat melihat riwayat pembayaran sendiri.</p>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Periode</th>
          <th>Jumlah</th>
          <th>Tanggal bayar</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows === []): ?>
          <tr><td colspan="5">Belum ada pembayaran tercatat.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td><?= (int) ($i + 1) ?></td>
              <td><?= e(nama_bulan((int) $r['bulan'])) ?> <?= e((string) $r['tahun']) ?></td>
              <td>Rp <?= number_format((float) $r['jumlah'], 0, ',', '.') ?></td>
              <td><?= e($r['tanggal_bayar']) ?></td>
              <td><?= e($r['keterangan']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
