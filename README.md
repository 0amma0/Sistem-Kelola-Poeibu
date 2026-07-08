# PUIBU — Program Uang Iuran Bulanan

Aplikasi web sederhana untuk **manajemen uang kas / iuran bulanan sekolah** (PHP + MySQL). Cocok untuk dijalankan di **XAMPP** atau stack LAMP/WAMP serupa.

## Struktur folder

```
puibu/
├── config/
│   ├── config.php      # Session, BASE_URL, helper redirect
│   └── database.php    # Koneksi PDO ke MySQL
├── css/
│   ├── theme.css       # Variabel warna tema (biru)
│   └── layout.css      # Mengimpor theme.css + gaya halaman
├── includes/
│   ├── auth.php        # require_login(), require_roles()
│   ├── functions.php   # Escape HTML, audit log, backup SQL
│   ├── header.php
│   └── footer.php
├── pembayaran/
│   ├── index.php       # Daftar iuran
│   ├── tambah.php
│   ├── edit.php
│   └── hapus.php
├── sql/
│   └── schema.sql      # Buat database + data contoh
├── audit.php           # Log aktivitas (Bendahara)
├── backup.php          # Ekspor .sql (Bendahara)
├── dashboard.php
├── export-csv.php      # Ekspor laporan CSV / Excel
├── index.php           # Redirect ke login atau dashboard
├── laporan.php
├── login.php
├── logout.php
├── status-saya.php     # Siswa: status bayar sendiri
└── README.md
```

## Cara menjalankan

1. **Letakkan folder** `puibu` di dalam `htdocs` (XAMPP), misalnya: `C:\xampp\htdocs\puibu`.

2. **Buat database**  
   - Buka phpMyAdmin → tab **Import** → pilih file `sql/schema.sql`, atau  
   - Jalankan di terminal: `mysql -u root -p < sql/schema.sql` (sesuaikan user/password).

3. **Sesuaikan koneksi database** di `config/database.php` (`$dbUser`, `$dbPass`, dll.) jika MySQL Anda bukan `root` tanpa password.

4. **Sesuaikan BASE_URL** di `config/config.php`:
   - Jika alamat aplikasi adalah `http://localhost/puibu/`, biarkan: `define('BASE_URL', '/puibu');`
   - Jika aplikasi di root (`http://localhost/`), ganti menjadi: `define('BASE_URL', '');`

5. **Buka browser** ke `http://localhost/puibu/` (sesuaikan path).

## Akun demo (setelah import `schema.sql`)

| Username   | Password | Peran        |
|-----------|----------|--------------|
| bendahara | password | Bendahara    |
| wali      | password | Wali kelas   |
| siswa     | password | Siswa (contoh) |

> Password hash di database menggunakan `password_hash()` PHP; untuk demo semua akun memakai kata sandi yang sama: **`password`**.

## Peran (role)

- **bendahara**: CRUD iuran, lihat audit log, backup database (.sql).
- **wali_kelas**: Lihat data iuran, laporan, cetak, unduh CSV (tanpa ubah/hapus).
- **siswa**: Hanya melihat status pembayaran sendiri (diikat lewat kolom `siswa_id` pada tabel `users`).

## Keamanan (ringkas)

- Setiap halaman sensitif memanggil `require_login()` atau `require_roles()` agar tidak bisa dibuka langsung lewat URL tanpa session.
- Password disimpan dengan **bcrypt** (`password_verify`).
- Form hapus memakai **POST** + token **CSRF** sederhana.

## Ekspor laporan

- **CSV**: tombol di halaman Laporan — file bisa dibuka di Microsoft Excel (pemisah `;`, UTF-8 dengan BOM).
- **PDF**: gunakan **Cetak** di browser lalu pilih **Simpan sebagai PDF** (tanpa library PHP tambahan).

## Presentasi (alur yang mudah dijelaskan)

1. Login sebagai **bendahara** → input iuran → lihat daftar.  
2. Tunjukkan **audit log** setelah input/hapus.  
3. Login sebagai **wali** → laporan + unduh CSV + cetak.  
4. Login sebagai **siswa** → hanya status pribadi.  
5. **Backup** (.sql) hanya dari akun bendahara.

Semoga lancar ujian akhirnya.
