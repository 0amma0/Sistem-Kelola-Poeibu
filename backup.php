<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_roles(['bendahara']);

if (isset($_GET['download']) && $_GET['download'] === '1') {
    log_audit($pdo, current_user_id(), 'BACKUP', 'database', null, 'Unduh backup SQL');
    $sqlDump = export_database_to_sql($pdo);
    $fn = 'puibu_backup_' . date('Ymd_His') . '.sql';
    header('Content-Type: application/sql; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $fn . '"');
    echo $sqlDump;
    exit;
}

$pageTitle = 'Backup Database';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Backup Database</h1>

<div class="card">
  <p style="margin-top:0;">
    Fitur ini hanya untuk <strong>Bendahara</strong>. File berisi struktur tabel dan data (INSERT) yang dapat diimpor kembali lewat phpMyAdmin.
  </p>
  <p>
    <a class="btn btn-primary" href="<?= e(base_url('backup.php?download=1')) ?>">Unduh file .sql</a>
  </p>
  <p style="font-size:0.85rem;color:var(--puibu-muted);">
    Setelah mengunduh, simpan file di tempat aman. Mengimpor ulang akan menimpa data jika tabel sudah ada — gunakan pada database kosong atau sesuaikan di phpMyAdmin.
  </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
