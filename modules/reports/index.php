<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
require_login('bidan');

$from = (string) ($_GET['from'] ?? date('Y-m-01'));
$to = (string) ($_GET['to'] ?? date('Y-m-t'));
$rows = report_visits($from, $to);
$title = 'Laporan Pemeriksaan';

render($title, __FILE__, compact('rows', 'from', 'to'));
return;
?>
<?php endif; ?>
<section class="section-stack">
    <article class="page-header">
        <div class="page-head">
            <div>
                <p class="page-kicker">Pelaporan Layanan</p>
                <h2 class="page-title">Laporan Pemeriksaan Ibu Hamil</h2>
                <p class="page-note">Filter laporan berdasarkan periode kunjungan ANC, lalu gunakan cetak laporan untuk dokumentasi pelayanan.</p>
            </div>
            <div class="page-tools">
                <button type="button" onclick="window.print()">Cetak Laporan</button>
            </div>
        </div>
    </article>

    <article class="panel">
        <form method="get" class="search-row">
            <input type="hidden" name="page" value="reports">
            <div class="field">
                <label for="from">Tanggal Mulai</label>
                <input id="from" name="from" type="date" value="<?= e($from) ?>">
            </div>
            <div class="field">
                <label for="to">Tanggal Selesai</label>
                <input id="to" name="to" type="date" value="<?= e($to) ?>">
            </div>
            <button type="submit">Tampilkan Laporan</button>
        </form>
    </article>

    <article class="table-panel">
        <div class="detail-grid detail-grid--single">
            <div class="detail-card">
                <h3>Ringkasan Laporan</h3>
                <p><strong>Instansi:</strong> <?= e(app_config('institution')) ?></p>
                <p><strong>Periode:</strong> <?= e(format_date($from)) ?> s.d. <?= e(format_date($to)) ?></p>
                <p><strong>Jumlah Data:</strong> <?= e((string) count($rows)) ?> kunjungan</p>
            </div>
        </div>
        <?php if ($rows): ?>
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Ibu Hamil</th>
                        <th>NIK</th>
                        <th>Status Imunisasi</th>
                        <th>Tekanan Darah</th>
                        <th>Tindakan</th>
                        <th>Jadwal Berikutnya</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(format_date($row['tanggal_kunjungan'])) ?></td>
                        <td><?= e($row['nama_lengkap']) ?></td>
                        <td><?= e($row['nik']) ?></td>
                        <td><?= e($row['status_imunisasi']) ?></td>
                        <td><?= e($row['tekanan_darah']) ?></td>
                        <td><?= e($row['tindakan']) ?></td>
                        <td><?= e(format_date($row['jadwal_kunjungan_berikutnya'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">Tidak ada data kunjungan ANC pada periode yang dipilih.</div>
        <?php endif; ?>
    </article>
</section>
