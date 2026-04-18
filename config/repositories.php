<?php

declare(strict_types=1);

function find_user_by_username(string $username): ?array
{
    $statement = db()->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
    $statement->execute(['username' => $username]);
    $user = $statement->fetch();

    return $user ?: null;
}

function find_user_by_patient_id(int $patientId): ?array
{
    $statement = db()->prepare('SELECT * FROM users WHERE ibu_hamil_id = :patient_id LIMIT 1');
    $statement->execute(['patient_id' => $patientId]);
    $user = $statement->fetch();

    return $user ?: null;
}

function username_exists(string $username, ?int $exceptUserId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM users WHERE username = :username';
    $params = ['username' => $username];

    if ($exceptUserId !== null) {
        $sql .= ' AND id != :id';
        $params['id'] = $exceptUserId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function portal_patient(int $ibuHamilId): ?array
{
    return find_patient($ibuHamilId);
}

function dashboard_stats(): array
{
    $totals = [
        'total_ibu_hamil' => (int) db()->query('SELECT COUNT(*) FROM ibu_hamil WHERE is_active = 1')->fetchColumn(),
        'total_kunjungan' => (int) db()->query('SELECT COUNT(*) FROM kunjungan_anc')->fetchColumn(),
        'kunjungan_bulan_ini' => 0,
    ];

    $statement = db()->prepare('SELECT COUNT(*) FROM kunjungan_anc WHERE DATE_FORMAT(tanggal_kunjungan, "%Y-%m") = :bulan');
    $statement->execute(['bulan' => date('Y-m')]);
    $totals['kunjungan_bulan_ini'] = (int) $statement->fetchColumn();

    return $totals;
}

function recent_visits(int $limit = 5): array
{
    $statement = db()->prepare(
        'SELECT ka.*, ih.nama_lengkap
         FROM kunjungan_anc ka
         INNER JOIN ibu_hamil ih ON ih.id = ka.ibu_hamil_id
         ORDER BY ka.tanggal_kunjungan DESC, ka.id DESC
         LIMIT :limit'
    );
    $statement->bindValue('limit', $limit, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

function due_reminders(): array
{
    $statement = db()->prepare(
        'SELECT ka.id, ka.ibu_hamil_id, ka.jadwal_kunjungan_berikutnya, ih.nama_lengkap, ih.no_hp
         FROM kunjungan_anc ka
         INNER JOIN (
            SELECT ibu_hamil_id, MAX(jadwal_kunjungan_berikutnya) AS tanggal_terakhir
            FROM kunjungan_anc
            WHERE jadwal_kunjungan_berikutnya IS NOT NULL
            GROUP BY ibu_hamil_id
         ) latest ON latest.ibu_hamil_id = ka.ibu_hamil_id AND latest.tanggal_terakhir = ka.jadwal_kunjungan_berikutnya
         INNER JOIN ibu_hamil ih ON ih.id = ka.ibu_hamil_id
         WHERE ih.is_active = 1
           AND ka.jadwal_kunjungan_berikutnya <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
         ORDER BY ka.jadwal_kunjungan_berikutnya ASC'
    );
    $statement->execute();

    return $statement->fetchAll();
}

function due_immunization_reminders(): array
{
    $statement = db()->prepare(
        'SELECT id, nama_lengkap, no_hp, status_imunisasi, jadwal_imunisasi_berikutnya
         FROM ibu_hamil
         WHERE is_active = 1
           AND jadwal_imunisasi_berikutnya IS NOT NULL
           AND jadwal_imunisasi_berikutnya <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
         ORDER BY jadwal_imunisasi_berikutnya ASC, nama_lengkap ASC'
    );
    $statement->execute();

    return $statement->fetchAll();
}

function patient_search(string $keyword = ''): array
{
    if ($keyword === '') {
        $statement = db()->query(
            'SELECT ih.*,
                    (
                        SELECT MAX(tanggal_kunjungan)
                        FROM kunjungan_anc ka
                        WHERE ka.ibu_hamil_id = ih.id
                    ) AS kunjungan_terakhir
             FROM ibu_hamil ih
             ORDER BY ih.created_at DESC'
        );

        return $statement->fetchAll();
    }

    $statement = db()->prepare(
        'SELECT ih.*,
                (
                    SELECT MAX(tanggal_kunjungan)
                    FROM kunjungan_anc ka
                    WHERE ka.ibu_hamil_id = ih.id
                ) AS kunjungan_terakhir
         FROM ibu_hamil ih
         WHERE ih.nama_lengkap LIKE :keyword
            OR ih.nik LIKE :keyword
            OR ih.no_hp LIKE :keyword
         ORDER BY ih.created_at DESC'
    );
    $statement->execute(['keyword' => '%' . $keyword . '%']);

    return $statement->fetchAll();
}

function find_patient(int $id): ?array
{
    $statement = db()->prepare('SELECT * FROM ibu_hamil WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $patient = $statement->fetch();

    return $patient ?: null;
}

function create_patient(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO ibu_hamil
        (nik, no_kk, nama_lengkap, tempat_lahir, tanggal_lahir, alamat, no_hp, golongan_darah, status_pernikahan, pekerjaan, hpht, hpl, status_imunisasi, tanggal_imunisasi_terakhir, jadwal_imunisasi_berikutnya, catatan_imunisasi, is_active, created_at, updated_at)
        VALUES
        (:nik, :no_kk, :nama_lengkap, :tempat_lahir, :tanggal_lahir, :alamat, :no_hp, :golongan_darah, :status_pernikahan, :pekerjaan, :hpht, :hpl, :status_imunisasi, :tanggal_imunisasi_terakhir, :jadwal_imunisasi_berikutnya, :catatan_imunisasi, :is_active, NOW(), NOW())'
    );
    $statement->execute([
        'nik' => $data['nik'],
        'no_kk' => $data['no_kk'],
        'nama_lengkap' => $data['nama_lengkap'],
        'tempat_lahir' => $data['tempat_lahir'],
        'tanggal_lahir' => $data['tanggal_lahir'],
        'alamat' => $data['alamat'],
        'no_hp' => $data['no_hp'],
        'golongan_darah' => $data['golongan_darah'],
        'status_pernikahan' => $data['status_pernikahan'],
        'pekerjaan' => $data['pekerjaan'],
        'hpht' => $data['hpht'] ?: null,
        'hpl' => $data['hpl'] ?: null,
        'status_imunisasi' => $data['status_imunisasi'],
        'tanggal_imunisasi_terakhir' => $data['tanggal_imunisasi_terakhir'] ?: null,
        'jadwal_imunisasi_berikutnya' => $data['jadwal_imunisasi_berikutnya'] ?: null,
        'catatan_imunisasi' => $data['catatan_imunisasi'] ?: null,
        'is_active' => !empty($data['is_active']) ? 1 : 0,
    ]);

    return (int) db()->lastInsertId();
}

function update_patient(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE ibu_hamil
         SET nik = :nik,
             no_kk = :no_kk,
             nama_lengkap = :nama_lengkap,
             tempat_lahir = :tempat_lahir,
             tanggal_lahir = :tanggal_lahir,
             alamat = :alamat,
             no_hp = :no_hp,
             golongan_darah = :golongan_darah,
             status_pernikahan = :status_pernikahan,
             pekerjaan = :pekerjaan,
             hpht = :hpht,
             hpl = :hpl,
             status_imunisasi = :status_imunisasi,
             tanggal_imunisasi_terakhir = :tanggal_imunisasi_terakhir,
             jadwal_imunisasi_berikutnya = :jadwal_imunisasi_berikutnya,
             catatan_imunisasi = :catatan_imunisasi,
             is_active = :is_active,
             updated_at = NOW()
         WHERE id = :id'
    );
    $statement->execute([
        'id' => $id,
        'nik' => $data['nik'],
        'no_kk' => $data['no_kk'],
        'nama_lengkap' => $data['nama_lengkap'],
        'tempat_lahir' => $data['tempat_lahir'],
        'tanggal_lahir' => $data['tanggal_lahir'],
        'alamat' => $data['alamat'],
        'no_hp' => $data['no_hp'],
        'golongan_darah' => $data['golongan_darah'],
        'status_pernikahan' => $data['status_pernikahan'],
        'pekerjaan' => $data['pekerjaan'],
        'hpht' => $data['hpht'] ?: null,
        'hpl' => $data['hpl'] ?: null,
        'status_imunisasi' => $data['status_imunisasi'],
        'tanggal_imunisasi_terakhir' => $data['tanggal_imunisasi_terakhir'] ?: null,
        'jadwal_imunisasi_berikutnya' => $data['jadwal_imunisasi_berikutnya'] ?: null,
        'catatan_imunisasi' => $data['catatan_imunisasi'] ?: null,
        'is_active' => !empty($data['is_active']) ? 1 : 0,
    ]);
}

function patient_has_duplicate_identity(string $nik, ?int $exceptId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM ibu_hamil WHERE nik = :nik';
    $params = ['nik' => $nik];

    if ($exceptId !== null) {
        $sql .= ' AND id != :id';
        $params['id'] = $exceptId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function update_patient_status(int $id, bool $isActive): void
{
    $statement = db()->prepare('UPDATE ibu_hamil SET is_active = :is_active, updated_at = NOW() WHERE id = :id');
    $statement->execute([
        'id' => $id,
        'is_active' => $isActive ? 1 : 0,
    ]);
}

function patient_visits(int $patientId): array
{
    $statement = db()->prepare(
        'SELECT *
         FROM kunjungan_anc
         WHERE ibu_hamil_id = :patient_id
         ORDER BY tanggal_kunjungan DESC, id DESC'
    );
    $statement->execute(['patient_id' => $patientId]);

    return $statement->fetchAll();
}

function find_visit(int $id): ?array
{
    $statement = db()->prepare('SELECT * FROM kunjungan_anc WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $visit = $statement->fetch();

    return $visit ?: null;
}

function create_visit(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO kunjungan_anc
        (ibu_hamil_id, tanggal_kunjungan, usia_kehamilan_minggu, keluhan, tekanan_darah, berat_badan, tinggi_fundus, detak_jantung_janin, tindakan, catatan, jadwal_kunjungan_berikutnya, created_at, updated_at)
        VALUES
        (:ibu_hamil_id, :tanggal_kunjungan, :usia_kehamilan_minggu, :keluhan, :tekanan_darah, :berat_badan, :tinggi_fundus, :detak_jantung_janin, :tindakan, :catatan, :jadwal_kunjungan_berikutnya, NOW(), NOW())'
    );
    $statement->execute([
        'ibu_hamil_id' => $data['ibu_hamil_id'],
        'tanggal_kunjungan' => $data['tanggal_kunjungan'],
        'usia_kehamilan_minggu' => $data['usia_kehamilan_minggu'] ?: null,
        'keluhan' => $data['keluhan'],
        'tekanan_darah' => $data['tekanan_darah'],
        'berat_badan' => $data['berat_badan'] ?: null,
        'tinggi_fundus' => $data['tinggi_fundus'],
        'detak_jantung_janin' => $data['detak_jantung_janin'],
        'tindakan' => $data['tindakan'],
        'catatan' => $data['catatan'],
        'jadwal_kunjungan_berikutnya' => $data['jadwal_kunjungan_berikutnya'] ?: null,
    ]);

    return (int) db()->lastInsertId();
}

function update_visit(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE kunjungan_anc
         SET tanggal_kunjungan = :tanggal_kunjungan,
             usia_kehamilan_minggu = :usia_kehamilan_minggu,
             keluhan = :keluhan,
             tekanan_darah = :tekanan_darah,
             berat_badan = :berat_badan,
             tinggi_fundus = :tinggi_fundus,
             detak_jantung_janin = :detak_jantung_janin,
             tindakan = :tindakan,
             catatan = :catatan,
             jadwal_kunjungan_berikutnya = :jadwal_kunjungan_berikutnya,
             updated_at = NOW()
         WHERE id = :id'
    );
    $statement->execute([
        'id' => $id,
        'tanggal_kunjungan' => $data['tanggal_kunjungan'],
        'usia_kehamilan_minggu' => $data['usia_kehamilan_minggu'] ?: null,
        'keluhan' => $data['keluhan'],
        'tekanan_darah' => $data['tekanan_darah'],
        'berat_badan' => $data['berat_badan'] ?: null,
        'tinggi_fundus' => $data['tinggi_fundus'],
        'detak_jantung_janin' => $data['detak_jantung_janin'],
        'tindakan' => $data['tindakan'],
        'catatan' => $data['catatan'],
        'jadwal_kunjungan_berikutnya' => $data['jadwal_kunjungan_berikutnya'] ?: null,
    ]);
}

function report_visits(string $from, string $to): array
{
    $statement = db()->prepare(
        'SELECT ka.*, ih.nama_lengkap, ih.nik, ih.no_hp, ih.status_imunisasi, ih.jadwal_imunisasi_berikutnya
         FROM kunjungan_anc ka
         INNER JOIN ibu_hamil ih ON ih.id = ka.ibu_hamil_id
         WHERE ka.tanggal_kunjungan BETWEEN :from AND :to
         ORDER BY ka.tanggal_kunjungan DESC, ih.nama_lengkap ASC'
    );
    $statement->execute(['from' => $from, 'to' => $to]);

    return $statement->fetchAll();
}

function upsert_patient_portal_user(int $patientId, string $name, string $username, ?string $password): void
{
    $existing = find_user_by_patient_id($patientId);

    if ($existing) {
        $sql = 'UPDATE users SET nama_lengkap = :nama_lengkap, username = :username, updated_at = NOW()';
        $params = [
            'nama_lengkap' => $name,
            'username' => $username,
            'id' => $existing['id'],
        ];

        if ($password !== null && $password !== '') {
            $sql .= ', password_hash = :password_hash';
            $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $sql .= ' WHERE id = :id';
        $statement = db()->prepare($sql);
        $statement->execute($params);
        return;
    }

    $statement = db()->prepare(
        'INSERT INTO users (ibu_hamil_id, nama_lengkap, username, password_hash, role, created_at, updated_at)
         VALUES (:ibu_hamil_id, :nama_lengkap, :username, :password_hash, "ibu_hamil", NOW(), NOW())'
    );
    $statement->execute([
        'ibu_hamil_id' => $patientId,
        'nama_lengkap' => $name,
        'username' => $username,
        'password_hash' => password_hash($password ?: 'ibuhamil123', PASSWORD_DEFAULT),
    ]);
}
