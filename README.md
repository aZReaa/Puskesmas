# Aplikasi Manajemen Kesehatan Ibu Hamil

Aplikasi web `PHP native + MySQL` untuk pencatatan pemeriksaan ibu hamil, kunjungan ANC, pengingat imunisasi, laporan, dan portal ibu hamil pada `UPT Puskesmas Walenrang Barat`.

## Kebutuhan

- PHP 8.2 atau lebih baru
- MySQL / MariaDB
- Web server lokal seperti Laragon / Apache

## Konfigurasi database

Default koneksi aplikasi disimpan di [config/app.php](/C:/laragon/www/ProjectNurtiana/config/app.php).

- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=project_nurtiana`
- `DB_USERNAME=root`
- `DB_PASSWORD=`

## Inisialisasi database

1. Buat database dan tabel menggunakan [database/schema.sql](/C:/laragon/www/ProjectNurtiana/database/schema.sql).
2. Isi data awal menggunakan [database/seed.sql](/C:/laragon/www/ProjectNurtiana/database/seed.sql).
3. Alternatif CLI:

```bash
php database/init.php
```

## Akun awal

- Bidan: `bidan` / `bidan123`
- Ibu hamil: `rahmawati` / `ibuhamil123`

## Dokumen pengujian

- [docs/blackbox-testing.md](/C:/laragon/www/ProjectNurtiana/docs/blackbox-testing.md)
- [docs/usability-testing.md](/C:/laragon/www/ProjectNurtiana/docs/usability-testing.md)
