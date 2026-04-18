<?php

declare(strict_types=1);

$config = require __DIR__ . '/../config/app.php';

if (PHP_SAPI !== 'cli') {
    exit("Jalankan melalui CLI: php database/init.php\n");
}

$db = $config['db'];
$dsn = sprintf('mysql:host=%s;port=%s;charset=%s', $db['host'], $db['port'], $db['charset']);
$pdo = new PDO($dsn, $db['username'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

function run_sql_file(PDO $pdo, string $path): void
{
    $sql = file_get_contents($path);
    if ($sql === false) {
        throw new RuntimeException("Gagal membaca file SQL: {$path}");
    }

    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }
}

function column_exists(PDO $pdo, string $table, string $column): bool
{
    $statement = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND COLUMN_NAME = :column_name'
    );
    $statement->execute([
        'table_name' => $table,
        'column_name' => $column,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function ensure_patient_immunization_columns(PDO $pdo): void
{
    $columns = [
        'status_imunisasi' => "ALTER TABLE ibu_hamil ADD COLUMN status_imunisasi VARCHAR(100) NOT NULL DEFAULT 'Belum tercatat' AFTER hpl",
        'tanggal_imunisasi_terakhir' => 'ALTER TABLE ibu_hamil ADD COLUMN tanggal_imunisasi_terakhir DATE NULL AFTER status_imunisasi',
        'jadwal_imunisasi_berikutnya' => 'ALTER TABLE ibu_hamil ADD COLUMN jadwal_imunisasi_berikutnya DATE NULL AFTER tanggal_imunisasi_terakhir',
        'catatan_imunisasi' => 'ALTER TABLE ibu_hamil ADD COLUMN catatan_imunisasi TEXT NULL AFTER jadwal_imunisasi_berikutnya',
    ];

    foreach ($columns as $name => $sql) {
        if (!column_exists($pdo, 'ibu_hamil', $name)) {
            $pdo->exec($sql);
        }
    }
}

run_sql_file($pdo, __DIR__ . '/schema.sql');
ensure_patient_immunization_columns($pdo);
run_sql_file($pdo, __DIR__ . '/seed.sql');

echo "Inisialisasi database selesai.\n";
