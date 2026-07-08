<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_roles(['bendahara']);

$sql = 'SELECT a.id, a.aksi, a.tabel, a.record_id, a.detail, a.created_at, u.nama_tampilan
        FROM audit_log a
        INNER JOIN users u ON u.id = a.user_id
        ORDER BY a.id DESC
        LIMIT 200';
$rows = $pdo->query($sql)->fetchAll();

$pageTitle = 'Audit Log';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title">Audit Log</h1>

<div class="card">
  <p style="margin-top:0;font-size:0.9rem;color:var(--puibu-muted);">
    Mencatat aktivitas input, ubah, dan hapus data iuran (siapa melakukan dan kapan).
  </p>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Pengguna</th>
          <th>Aksi</th>
          <th>Tabel</th>
          <th>ID Rekam</th>
          <th>Detail</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows === []): ?>
          <tr><td colspan="6">Belum ada log.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= e($r['created_at']) ?></td>
              <td><?= e($r['nama_tampilan']) ?></td>
              <td><?= e($r['aksi']) ?></td>
              <td><?= e($r['tabel']) ?></td>
              <td><?= e((string) ($r['record_id'] ?? '')) ?></td>
              <td><?= e((string) $r['detail']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
