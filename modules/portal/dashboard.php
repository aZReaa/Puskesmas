<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
require_login('ibu_hamil');

$user = current_user();
$patient = $user['ibu_hamil_id'] ? portal_patient($user['ibu_hamil_id']) : null;

if (!$patient) {
    set_flash('error', 'Akun portal belum terhubung dengan data ibu hamil.');
    logout_user();
    redirect_to('login');
}

$visits = patient_visits((int) $patient['id']);
$latestVisit = $visits[0] ?? null;
$title = 'Portal Ibu Hamil';

render($title, __FILE__, compact('patient', 'visits', 'latestVisit'));
return;
?>
<?php endif; ?>
<section class="section-stack">
    <article class="page-header">
        <div class="page-head">
            <div>
                <p class="page-kicker">Portal Pemeriksaan</p>
                <h2 class="page-title"><?= e($patient['nama_lengkap']) ?></h2>
                <p class="page-note">Akun ini digunakan untuk melihat data diri, riwayat kunjungan ANC, serta jadwal kontrol dan imunisasi berikutnya.</p>
            </div>
        </div>
    </article>

    <article class="panel">
        <div class="detail-grid">
            <div class="detail-card">
                <h3>Data Diri</h3>
                <p><strong>NIK:</strong> <?= e($patient['nik']) ?></p>
                <p><strong>Nomor Telepon:</strong> <?= e($patient['no_hp']) ?></p>
                <p><strong>Alamat:</strong> <?= e($patient['alamat']) ?></p>
            </div>
            <div class="detail-card">
                <h3>Informasi Kehamilan</h3>
                <p><strong>HPHT:</strong> <?= e(format_date($patient['hpht'])) ?></p>
                <p><strong>HPL:</strong> <?= e(format_date($patient['hpl'])) ?></p>
                <p><strong>Jadwal Kontrol Berikutnya:</strong> <?= e(format_date($latestVisit['jadwal_kunjungan_berikutnya'] ?? null)) ?></p>
                <p><strong>Status Imunisasi:</strong> <?= e($patient['status_imunisasi'] ?: 'Belum tercatat') ?></p>
                <p><strong>Jadwal Imunisasi Berikutnya:</strong> <?= e(format_date($patient['jadwal_imunisasi_berikutnya'])) ?></p>
            </div>
        </div>
    </article>

    <article class="table-panel">
        <p class="eyebrow">Riwayat Pemeriksaan</p>
        <h2>Riwayat Kunjungan ANC</h2>
        <?php if ($visits): ?>
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Usia Kehamilan</th>
                        <th>Tekanan Darah</th>
                        <th>Tindakan</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($visits as $visit): ?>
                    <tr>
                        <td><?= e(format_date($visit['tanggal_kunjungan'])) ?></td>
                        <td><?= e($visit['usia_kehamilan_minggu'] ? $visit['usia_kehamilan_minggu'] . ' minggu' : '-') ?></td>
                        <td><?= e($visit['tekanan_darah']) ?></td>
                        <td><?= e($visit['tindakan']) ?></td>
                        <td><?= e($visit['catatan']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">Belum ada riwayat pemeriksaan yang dapat ditampilkan.</div>
        <?php endif; ?>
    </article>
</section>
