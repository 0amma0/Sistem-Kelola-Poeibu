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

$fn = 'puibu_laporan_' . $tahunFilter . '_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $fn . '"');

$out = fopen('php://output', 'w');
if ($out === false) {
    http_response_code(500);
    echo 'Gagal menulis file.';
    exit;
}

// BOM agar Excel membaca UTF-8 dengan benar
fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($out, ['NIS', 'Nama Siswa', 'Kelas', 'Bulan', 'Tahun', 'Jumlah (Rp)', 'Tanggal Bayar', 'Keterangan', 'Input Oleh'], ';');
foreach ($rows as $r) {
    fputcsv($out, [
        $r['nis'],
        $r['nama_siswa'],
        $r['nama_kelas'],
        nama_bulan((int) $r['bulan']),
        (string) $r['tahun'],
        number_format((float) $r['jumlah'], 2, ',', ''),
        $r['tanggal_bayar'],
        $r['keterangan'],
        $r['input_oleh'],
    ], ';');
}
fclose($out);
exit;
