<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_roles(['bendahara', 'wali_kelas']);

$tahunFilter = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');
if ($tahunFilter < 2000 || $tahunFilter > 2100) {
    $tahunFilter = (int) date('Y');
}

$sql = 'SELECT p.bulan, p.tahun, p.jumlah, p.tanggal_bayar, p.keterangan,
        s.nis, s.nama AS nama_siswa, k.nama_kelas, u.nama_tampilan AS input_oleh
        FROM pembayaran_iuran p
        INNER JOIN siswa s ON s.id = p.siswa_id
        INNER JOIN kelas k ON k.id = s.kelas_id
        INNER JOIN users u ON u.id = p.created_by
        WHERE p.tahun = ?
        ORDER BY p.bulan ASC, s.nama ASC';
$st = $pdo->prepare($sql);
$st->execute([$tahunFilter]);
$rows = $st->fetchAll();

$sum = 0.0;
foreach ($rows as $r) {
    $sum += (float) $r['jumlah'];
}

$pageTitle = 'Laporan Iuran';
require_once __DIR__ . '/includes/header.php';

$tahunIni = (int) date('Y');
$tahunOptions = range($tahunIni - 2, $tahunIni + 1);
?>
<h1 class="page-title">Laporan Iuran (Tahun <?= e((string) $tahunFilter) ?>)</h1>

<div class="card no-print">
  <form method="get" action="" class="actions-inline">
    <label for="tahun">Tahun:</label>
    <select id="tahun" name="tahun" onchange="this.form.submit()">
      <?php foreach ($tahunOptions as $y): ?>
        <option value="<?= $y ?>" <?= $y === $tahunFilter ? 'selected' : '' ?>><?= $y ?></option>
      <?php endforeach; ?>
    </select>
  </form>
  <p style="margin:0.75rem 0 0;font-size:0.9rem;">
    <a class="btn btn-primary" href="<?= e(base_url('export-csv.php?tahun=' . $tahunFilter)) ?>">Unduh Excel (CSV)</a>
    <button type="button" class="btn btn-secondary" onclick="window.print()">Cetak / PDF (lewat browser)</button>
  </p>
  <p style="color:var(--puibu-muted);font-size:0.85rem;margin:0.5rem 0 0;">
    CSV dapat dibuka di Microsoft Excel. Untuk PDF, gunakan &quot;Cetak&quot; lalu pilih &quot;Simpan sebagai PDF&quot; di dialog printer.
  </p>
</div>

<div class="card">
  <p><strong>Total tahun <?= e((string) $tahunFilter) ?>:</strong> Rp <?= number_format($sum, 0, ',', '.') ?></p>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>No</th>
          <th>NIS</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Bulan</th>
          <th>Jumlah</th>
          <th>Tanggal bayar</th>
          <th>Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows === []): ?>
          <tr><td colspan="8">Tidak ada data untuk tahun ini.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td><?= (int) ($i + 1) ?></td>
              <td><?= e($r['nis']) ?></td>
              <td><?= e($r['nama_siswa']) ?></td>
              <td><?= e($r['nama_kelas']) ?></td>
              <td><?= e(nama_bulan((int) $r['bulan'])) ?></td>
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
