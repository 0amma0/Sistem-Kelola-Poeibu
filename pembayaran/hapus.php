<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
require_roles(['bendahara']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pembayaran/index.php');
}

if (!csrf_verify()) {
    $_SESSION['flash_error'] = 'Permintaan tidak valid.';
    redirect('pembayaran/index.php');
}

$id = (int) ($_POST['id'] ?? 0);
if ($id < 1) {
    redirect('pembayaran/index.php');
}

$st = $pdo->prepare('DELETE FROM pembayaran_iuran WHERE id = ?');
$st->execute([$id]);
if ($st->rowCount() > 0) {
    log_audit($pdo, current_user_id(), 'DELETE', 'pembayaran_iuran', $id, 'Menghapus data iuran id ' . $id);
    $_SESSION['flash_ok'] = 'Data iuran dihapus.';
} else {
    $_SESSION['flash_error'] = 'Data tidak ditemukan.';
}

redirect('pembayaran/index.php');
