<?php
/**
 * Fungsi bantu: escape HTML, audit, backup SQL
 */

declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(): bool
{
    $t = $_POST['csrf'] ?? '';
    return is_string($t) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
}

function nama_bulan(int $b): string
{
    $arr = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    return $arr[$b] ?? (string) $b;
}

/**
 * Catat aktivitas penting (input / hapus / ubah)
 */
function log_audit(PDO $pdo, int $userId, string $aksi, string $tabel, ?int $recordId, string $detail = ''): void
{
    $st = $pdo->prepare(
        'INSERT INTO audit_log (user_id, aksi, tabel, record_id, detail) VALUES (?, ?, ?, ?, ?)'
    );
    $st->execute([$userId, $aksi, $tabel, $recordId, $detail]);
}

/**
 * Ekspor struktur data sederhana ke string SQL (untuk backup tanpa mysqldump)
 */
function export_database_to_sql(PDO $pdo): string
{
    $pdo->exec('SET NAMES utf8mb4');
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $out = "-- PUIBU backup\n-- Generated: " . date('Y-m-d H:i:s') . "\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
        $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_ASSOC);
        $ddl = $create['Create Table'] ?? null;
        if ($ddl === null && is_array($create)) {
            foreach ($create as $v) {
                if (is_string($v) && strpos($v, 'CREATE ') === 0) {
                    $ddl = $v;
                    break;
                }
            }
        }
        if ($ddl === null) {
            continue;
        }
        $out .= $ddl . ";\n\n";

        $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
        if ($rows === []) {
            continue;
        }
        $cols = array_keys($rows[0]);
        $colList = '`' . implode('`,`', $cols) . '`';
        foreach ($rows as $row) {
            $vals = [];
            foreach ($row as $v) {
                if ($v === null) {
                    $vals[] = 'NULL';
                } else {
                    $vals[] = $pdo->quote((string) $v);
                }
            }
            $out .= "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(',', $vals) . ");\n";
        }
        $out .= "\n";
    }

    $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
    return $out;
}
