<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_roles(['bendahara', 'wali_kelas']);

$sql = 'SELECT p.id, p.bulan, p.tahun, p.jumlah, p.tanggal_bayar, p.keterangan,
        s.nis, s.nama AS nama_siswa, k.nama_kelas, u.nama_tampilan AS input_oleh
        FROM pembayaran_iuran p
        INNER JOIN siswa s ON s.id = p.siswa_id
        INNER JOIN kelas k ON k.id = s.kelas_id
        INNER JOIN users u ON u.id = p.created_by
        ORDER BY p.tahun DESC, p.bulan DESC, p.id DESC';
$rows = $pdo->query($sql)->fetchAll();

$pageTitle = 'Data Iuran';
require_once dirname(__DIR__) . '/includes/header.php';

$canEdit = is_bendahara();
?>
<h1 class="page-title">Riwayat Iuran Bulanan</h1>

<div class="card no-print">
  <div class="actions-inline">
    <?php if ($canEdit): ?>
      <a class="btn btn-primary" href="<?= e(base_url('pembayaran/tambah.php')) ?>">Input iuran baru</a>
    <?php endif; ?>
    <a class="btn btn-secondary" href="<?= e(base_url('laporan.php')) ?>">Laporan &amp; CSV</a>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Siswa</th>
          <th>Kelas</th>
          <th>Periode</th>
          <th>Jumlah</th>
          <th>Tanggal bayar</th>
          <th>Input oleh</th>
          <?php if ($canEdit): ?>
            <th>Aksi</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows === []): ?>
          <tr><td colspan="<?= $canEdit ? 8 : 7 ?>">Belum ada data.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td><?= (int) ($i + 1) ?></td>
              <td><?= e($r['nama_siswa']) ?> (<?= e($r['nis']) ?>)</td>
              <td><?= e($r['nama_kelas']) ?></td>
              <td><?= e(nama_bulan((int) $r['bulan'])) ?> <?= e((string) $r['tahun']) ?></td>
              <td>Rp <?= number_format((float) $r['jumlah'], 0, ',', '.') ?></td>
              <td><?= e($r['tanggal_bayar']) ?></td>
              <td><?= e($r['input_oleh']) ?></td>
              <?php if ($canEdit): ?>
                <td class="actions-inline">
                  <a class="btn btn-outline" style="padding:0.25rem 0.5rem;font-size:0.8rem;" href="<?= e(base_url('pembayaran/edit.php?id=' . (int) $r['id'])) ?>">Edit</a>
                  <form method="post" action="<?= e(base_url('pembayaran/hapus.php')) ?>" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <button type="submit" class="btn btn-danger" style="padding:0.25rem 0.5rem;font-size:0.8rem;">Hapus</button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
