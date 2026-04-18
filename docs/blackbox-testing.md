# Pengujian Black-Box

Dokumen ini disusun untuk menyesuaikan metode pengujian pada proposal penelitian aplikasi manajemen kesehatan ibu hamil di UPT Puskesmas Walenrang Barat.

## Tujuan

Memastikan setiap fungsi utama aplikasi berjalan sesuai kebutuhan tanpa memeriksa struktur kode program secara internal.

## Skenario Uji

| No | Modul | Skenario Uji | Data Uji | Hasil yang Diharapkan |
| --- | --- | --- | --- | --- |
| 1 | Login | Login bidan berhasil | `bidan / bidan123` | Sistem mengarahkan pengguna ke dashboard bidan |
| 2 | Login | Login ibu hamil berhasil | `rahmawati / ibuhamil123` | Sistem mengarahkan pengguna ke portal ibu hamil |
| 3 | Login | Login gagal | Username/password salah | Sistem menampilkan pesan kesalahan |
| 4 | Data Ibu Hamil | Tambah data ibu hamil | Seluruh field wajib diisi | Data tersimpan dan tampil di daftar pasien |
| 5 | Data Ibu Hamil | Validasi NIK duplikat | NIK yang sudah ada | Sistem menolak penyimpanan data |
| 6 | Data Ibu Hamil | Ubah data imunisasi | Status imunisasi dan jadwal baru | Perubahan tampil di detail pasien dan dashboard |
| 7 | ANC | Tambah kunjungan ANC | Data kunjungan valid | Riwayat kunjungan bertambah |
| 8 | ANC | Ubah kunjungan ANC | Data kunjungan diperbarui | Riwayat kunjungan menampilkan data terbaru |
| 9 | Reminder | Reminder ANC | Jadwal kunjungan berikutnya <= 7 hari | Data tampil pada pengingat ANC di dashboard |
| 10 | Reminder | Reminder imunisasi | Jadwal imunisasi berikutnya <= 7 hari | Data tampil pada pengingat imunisasi di dashboard |
| 11 | Portal Ibu Hamil | Akses data pribadi | Akun ibu hamil login | Hanya data sendiri yang tampil |
| 12 | Laporan | Filter laporan periode | `from` dan `to` valid | Sistem menampilkan laporan kunjungan sesuai periode |
| 13 | Laporan | Cetak laporan | Klik tombol cetak | Halaman siap dicetak sesuai tampilan laporan |

## Kriteria Keberhasilan

- Semua fungsi utama dapat dijalankan tanpa error.
- Data yang disimpan tampil kembali pada halaman terkait.
- Hak akses bidan dan ibu hamil berjalan sesuai use case.
- Reminder ANC dan imunisasi muncul berdasarkan tanggal jadwal yang tersimpan.
