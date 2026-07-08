<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_roles(['bendahara']);

$id = (int) ($_GET['id'] ?? 0);
if ($id < 1) {
    $_SESSION['flash_error'] = 'Data tidak ditemukan.';
    redirect('pembayaran/index.php');
}

$st = $pdo->prepare('SELECT * FROM pembayaran_iuran WHERE id = ?');
$st->execute([$id]);
$row = $st->fetch();
if (!$row) {
    $_SESSION['flash_error'] = 'Data tidak ditemukan.';
    redirect('pembayaran/index.php');
}

$siswaList = $pdo->query('SELECT s.id, s.nis, s.nama, k.nama_kelas FROM siswa s INNER JOIN kelas k ON k.id = s.kelas_id ORDER BY k.nama_kelas, s.nama')->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Sesi tidak valid.';
    } else {
        $siswaId = (int) ($_POST['siswa_id'] ?? 0);
        $bulan = (int) ($_POST['bulan'] ?? 0);
        $tahun = (int) ($_POST['tahun'] ?? 0);
        $jumlah = (float) str_replace(',', '.', (string) ($_POST['jumlah'] ?? '0'));
        $tanggalBayar = trim((string) ($_POST['tanggal_bayar'] ?? ''));
        $keterangan = trim((string) ($_POST['keterangan'] ?? ''));

        if ($siswaId < 1 || $bulan < 1 || $bulan > 12 || $tahun < 2000 || $jumlah <= 0 || $tanggalBayar === '') {
            $error = 'Data tidak valid.';
        } else {
            try {
                $up = $pdo->prepare(
                    'UPDATE pembayaran_iuran SET siswa_id=?, bulan=?, tahun=?, jumlah=?, tanggal_bayar=?, keterangan=? WHERE id=?'
                );
                $up->execute([$siswaId, $bulan, $tahun, $jumlah, $tanggalBayar, $keterangan, $id]);
                log_audit($pdo, current_user_id(), 'UPDATE', 'pembayaran_iuran', $id, 'Ubah data iuran id ' . $id);
                $_SESSION['flash_ok'] = 'Data berhasil diperbarui.';
                redirect('pembayaran/index.php');
            } catch (PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                    $error = 'Kombinasi siswa, bulan, dan tahun bentrok dengan data lain.';
                } else {
                    $error = 'Gagal menyimpan: ' . $e->getMessage();
                }
            }
        }
    }
}

$pageTitle = 'Edit Iuran';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1 class="page-title">Edit Iuran</h1>

<div class="card" style="max-width:520px;">
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
  <?php endif; ?>
  <form method="post" action="">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="form-group">
      <label for="siswa_id">Siswa</label>
      <select id="siswa_id" name="siswa_id" required>
        <?php foreach ($siswaList as $s): ?>
          <?php $sid = (int) $s['id']; ?>
          <option value="<?= $sid ?>" <?= (int) $row['siswa_id'] === $sid ? 'selected' : '' ?>>
            <?= e($s['nama_kelas']) ?> — <?= e($s['nama']) ?> (<?= e($s['nis']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="bulan">Bulan</label>
      <select id="bulan" name="bulan" required>
        <?php for ($m = 1; $m <= 12; $m++): ?>
          <option value="<?= $m ?>" <?= (int) $row['bulan'] === $m ? 'selected' : '' ?>><?= e(nama_bulan($m)) ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="tahun">Tahun</label>
      <input type="number" id="tahun" name="tahun" min="2020" max="2100" required value="<?= e((string) $row['tahun']) ?>">
    </div>
    <div class="form-group">
      <label for="jumlah">Jumlah (Rp)</label>
      <input type="number" id="jumlah" name="jumlah" min="1" step="1" required value="<?= e((string) (float) $row['jumlah']) ?>">
    </div>
    <div class="form-group">
      <label for="tanggal_bayar">Tanggal bayar</label>
      <input type="date" id="tanggal_bayar" name="tanggal_bayar" required value="<?= e((string) $row['tanggal_bayar']) ?>">
    </div>
    <div class="form-group">
      <label for="keterangan">Keterangan</label>
      <input type="text" id="keterangan" name="keterangan" maxlength="255" value="<?= e((string) $row['keterangan']) ?>">
    </div>
    <div class="actions-inline">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a class="btn btn-outline" href="<?= e(base_url('pembayaran/index.php')) ?>">Batal</a>
    </div>
  </form>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
