<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_roles(['bendahara']);

$siswaList = $pdo->query('SELECT s.id, s.nis, s.nama, k.nama_kelas FROM siswa s INNER JOIN kelas k ON k.id = s.kelas_id ORDER BY k.nama_kelas, s.nama')->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Sesi tidak valid. Ulangi dari halaman ini.';
    } else {
        $siswaId = (int) ($_POST['siswa_id'] ?? 0);
        $bulan = (int) ($_POST['bulan'] ?? 0);
        $tahun = (int) ($_POST['tahun'] ?? 0);
        $jumlah = (float) str_replace(',', '.', (string) ($_POST['jumlah'] ?? '0'));
        $tanggalBayar = trim((string) ($_POST['tanggal_bayar'] ?? ''));
        $keterangan = trim((string) ($_POST['keterangan'] ?? ''));

        if ($siswaId < 1 || $bulan < 1 || $bulan > 12 || $tahun < 2000 || $tahun > 2100 || $jumlah <= 0 || $tanggalBayar === '') {
            $error = 'Data tidak lengkap atau tidak valid.';
        } else {
            try {
                $st = $pdo->prepare(
                    'INSERT INTO pembayaran_iuran (siswa_id, bulan, tahun, jumlah, tanggal_bayar, keterangan, created_by)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $st->execute([$siswaId, $bulan, $tahun, $jumlah, $tanggalBayar, $keterangan, current_user_id()]);
                $newId = (int) $pdo->lastInsertId();
                $uid = current_user_id();
                log_audit($pdo, $uid, 'INSERT', 'pembayaran_iuran', $newId, 'Input iuran periode ' . $bulan . '/' . $tahun);
                $_SESSION['flash_ok'] = 'Data iuran berhasil disimpan.';
                redirect('pembayaran/index.php');
            } catch (PDOException $e) {
                if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                    $error = 'Siswa ini sudah punya pembayaran untuk bulan dan tahun yang sama.';
                } else {
                    $error = 'Gagal menyimpan: ' . $e->getMessage();
                }
            }
        }
    }
}

$pageTitle = 'Input Iuran';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1 class="page-title">Input Iuran Baru</h1>

<div class="card" style="max-width:520px;">
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
  <?php endif; ?>
  <form method="post" action="">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="form-group">
      <label for="siswa_id">Siswa</label>
      <select id="siswa_id" name="siswa_id" required>
        <option value="">— Pilih —</option>
        <?php foreach ($siswaList as $s): ?>
          <option value="<?= (int) $s['id'] ?>" <?= (isset($_POST['siswa_id']) && (int) $_POST['siswa_id'] === (int) $s['id']) ? 'selected' : '' ?>>
            <?= e($s['nama_kelas']) ?> — <?= e($s['nama']) ?> (<?= e($s['nis']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="bulan">Bulan</label>
      <?php $bulanPilih = isset($_POST['bulan']) ? (int) $_POST['bulan'] : (int) date('n'); ?>
      <select id="bulan" name="bulan" required>
        <?php for ($m = 1; $m <= 12; $m++): ?>
          <option value="<?= $m ?>" <?= $m === $bulanPilih ? 'selected' : '' ?>><?= e(nama_bulan($m)) ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="form-group">
      <label for="tahun">Tahun</label>
      <input type="number" id="tahun" name="tahun" min="2020" max="2100" required value="<?= e((string) ($_POST['tahun'] ?? date('Y'))) ?>">
    </div>
    <div class="form-group">
      <label for="jumlah">Jumlah (Rp)</label>
      <input type="number" id="jumlah" name="jumlah" min="1" step="1" required value="<?= e((string) ($_POST['jumlah'] ?? '')) ?>">
    </div>
    <div class="form-group">
      <label for="tanggal_bayar">Tanggal bayar</label>
      <input type="date" id="tanggal_bayar" name="tanggal_bayar" required value="<?= e((string) ($_POST['tanggal_bayar'] ?? date('Y-m-d'))) ?>">
    </div>
    <div class="form-group">
      <label for="keterangan">Keterangan</label>
      <input type="text" id="keterangan" name="keterangan" maxlength="255" value="<?= e((string) ($_POST['keterangan'] ?? '')) ?>">
    </div>
    <div class="actions-inline">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a class="btn btn-outline" href="<?= e(base_url('pembayaran/index.php')) ?>">Batal</a>
    </div>
  </form>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
