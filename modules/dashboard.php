<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
require_login('bidan');

$title = 'Dashboard Bidan';
$stats = dashboard_stats();
$recentVisits = recent_visits();
$reminders = due_reminders();
$immunizationReminders = due_immunization_reminders();

render($title, __FILE__, compact('stats', 'recentVisits', 'reminders', 'immunizationReminders'));
return;
?>
<?php endif; ?>
<section class="section-stack">
    <article class="page-header">
        <div class="page-head">
            <div>
                <p class="page-kicker">Pemantauan Layanan</p>
                <h2 class="page-title">Dashboard Bidan</h2>
                <p class="page-note">Ringkasan ini menampilkan status layanan ibu hamil, pengingat jadwal kunjungan ANC, dan pengingat imunisasi yang perlu ditindaklanjuti.</p>
                </div>
            <div class="page-tools">
                <a class="button-link secondary" href="<?= e(route('patients')) ?>">Kelola Data Ibu Hamil</a>
                <a class="button-link secondary" href="<?= e(route('reports')) ?>">Buka Laporan</a>
                </div>
        </div>
    </article>

    <section class="stats-grid">
        <article class="stats-card">
            <span class="muted">Total Ibu Hamil Aktif</span>
            <span class="value"><?= e((string) $stats['total_ibu_hamil']) ?></span>
        </article>
        <article class="stats-card">
            <span class="muted">Total Kunjungan ANC</span>
            <span class="value"><?= e((string) $stats['total_kunjungan']) ?></span>
        </article>
        <article class="stats-card">
            <span class="muted">Kunjungan Bulan Ini</span>
            <span class="value"><?= e((string) $stats['kunjungan_bulan_ini']) ?></span>
        </article>
    </section>

    <section class="grid-2">
        <article class="table-panel">
            <div class="panel-head">
                <div>
                    <p class="eyebrow">Pemantauan</p>
                    <h2>Pengingat Kunjungan ANC</h2>
                    </div>
                <a class="button-link secondary" href="<?= e(route('patients')) ?>">Kelola Data Pasien</a>
                </div>
            <?php if ($reminders): ?>
                <div class="table-responsive">
                    <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Ibu Hamil</th>
                            <th>Jadwal Berikutnya</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($reminders as $reminder): ?>
                        <tr>
                            <td>
                                <strong><?= e($reminder['nama_lengkap']) ?></strong><br>
                                <span class="status-pill due">Perlu dipantau</span>
                            </td>
                            <td><?= e(format_date($reminder['jadwal_kunjungan_berikutnya'])) ?></td>
                            <td><?= e($reminder['no_hp']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">Belum ada jadwal kunjungan yang mendekati batas waktu pemantauan.</div>
            <?php endif; ?>
        </article>

        <article class="table-panel">
            <div class="panel-head">
                <div>
                    <p class="eyebrow">Pemantauan Imunisasi</p>
                    <h2>Pengingat Imunisasi</h2>
                    </div>
                <a class="button-link secondary" href="<?= e(route('patients')) ?>">Perbarui Data Imunisasi</a>
                </div>
            <?php if ($immunizationReminders): ?>
                <div class="table-responsive">
                    <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Ibu Hamil</th>
                            <th>Status Imunisasi</th>
                            <th>Jadwal Berikutnya</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($immunizationReminders as $reminder): ?>
                        <tr>
                            <td>
                                <strong><?= e($reminder['nama_lengkap']) ?></strong><br>
                                <span class="muted"><?= e($reminder['no_hp']) ?></span>
                            </td>
                            <td><?= e($reminder['status_imunisasi']) ?></td>
                            <td><span class="status-pill due"><?= e(format_date($reminder['jadwal_imunisasi_berikutnya'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">Belum ada jadwal imunisasi yang mendekati batas waktu pemantauan.</div>
            <?php endif; ?>
        </article>
    </section>

    <section>
        <article class="table-panel">
            <div class="panel-head">
                <div>
                    <p class="eyebrow">Kegiatan Terbaru</p>
                    <h2>Kunjungan ANC Terakhir</h2>
                    </div>
                <a class="button-link secondary" href="<?= e(route('reports')) ?>">Buka Laporan</a>
                </div>
            <?php if ($recentVisits): ?>
                <div class="table-responsive">
                    <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Tekanan Darah</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentVisits as $visit): ?>
                        <tr>
                            <td><strong><?= e($visit['nama_lengkap']) ?></strong></td>
                            <td><?= e(format_date($visit['tanggal_kunjungan'])) ?></td>
                            <td><?= e($visit['tekanan_darah']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">Belum ada data kunjungan ANC yang tercatat.</div>
            <?php endif; ?>
        </article>
    </section>
</section>
