USE project_nurtiana;

INSERT INTO ibu_hamil
    (id, nik, no_kk, nama_lengkap, tempat_lahir, tanggal_lahir, alamat, no_hp, golongan_darah, status_pernikahan, pekerjaan, hpht, hpl, status_imunisasi, tanggal_imunisasi_terakhir, jadwal_imunisasi_berikutnya, catatan_imunisasi, is_active, created_at, updated_at)
VALUES
    (1, '7322010101900001', '7322010101900001', 'Rahmawati', 'Luwu', '1998-07-11', 'Desa Ilanbatu, Kecamatan Walenrang Barat, Kabupaten Luwu', '081234567890', 'O', 'Menikah', 'Ibu Rumah Tangga', '2026-01-10', '2026-10-17', 'Imunisasi TT 1', '2026-03-20', '2026-04-18', 'Pemantauan imunisasi tetanus toksoid pada kehamilan berjalan.', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE
    nama_lengkap = VALUES(nama_lengkap),
    status_imunisasi = VALUES(status_imunisasi),
    tanggal_imunisasi_terakhir = VALUES(tanggal_imunisasi_terakhir),
    jadwal_imunisasi_berikutnya = VALUES(jadwal_imunisasi_berikutnya),
    catatan_imunisasi = VALUES(catatan_imunisasi),
    updated_at = NOW();

INSERT INTO users
    (ibu_hamil_id, nama_lengkap, username, password_hash, role, created_at, updated_at)
VALUES
    (NULL, 'Bidan Puskesmas', 'bidan', '$2y$10$pqEWXUJJcU.d9zBTqVybt.bo8ffZ2jBjpz9r8y8U8PZtl1pYav73S', 'bidan', NOW(), NOW()),
    (1, 'Rahmawati', 'rahmawati', '$2y$10$m8R/fdZBwKGpDlorXirnGugS5cIJOnsd0lIa6b533GWfC/zd74YNO', 'ibu_hamil', NOW(), NOW())
ON DUPLICATE KEY UPDATE
    nama_lengkap = VALUES(nama_lengkap),
    updated_at = NOW();

INSERT INTO kunjungan_anc
    (ibu_hamil_id, tanggal_kunjungan, usia_kehamilan_minggu, keluhan, tekanan_darah, berat_badan, tinggi_fundus, detak_jantung_janin, tindakan, catatan, jadwal_kunjungan_berikutnya, created_at, updated_at)
SELECT
    1, '2026-04-05', 14, 'Mual ringan pada pagi hari', '110/70', 52.50, 'Normal', '148 bpm', 'Pemeriksaan rutin ANC dan edukasi gizi', 'Kondisi stabil, anjurkan kontrol sesuai jadwal berikutnya.', '2026-04-19', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1
    FROM kunjungan_anc
    WHERE ibu_hamil_id = 1
      AND tanggal_kunjungan = '2026-04-05'
      AND tindakan = 'Pemeriksaan rutin ANC dan edukasi gizi'
);
