<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
require_login('bidan');

$patientId = (int) ($_GET['id'] ?? 0);
$patient = find_patient($patientId);

if (!$patient) {
    set_flash('error', 'Data ibu hamil tidak ditemukan.');
    redirect_to('patients');
}

$portalUser = find_user_by_patient_id($patientId);
$visits = patient_visits($patientId);
$title = 'Detail Ibu Hamil';

render($title, __FILE__, compact('patient', 'portalUser', 'visits'));
return;
?>
<?php endif; ?>
<section class="section-stack">
    <article class="page-header">
        <div class="page-head">
            <div>
                <p class="page-kicker">Data Pasien</p>
                <h2 class="page-title"><?= e($patient['nama_lengkap']) ?></h2>
                <p class="page-note">NIK <?= e($patient['nik']) ?> | Status layanan <?= e($patient['is_active'] ? 'Aktif' : 'Tidak Aktif') ?></p>
            </div>
            <div class="page-tools">
                <a class="button-link" href="<?= e(route('anc-form', ['patient_id' => $patient['id']])) ?>">Tambah Kunjungan ANC</a>
                <a class="button-link secondary" href="<?= e(route('patient-form', ['id' => $patient['id']])) ?>">Ubah Data</a>
            </div>
        </div>
    </article>

    <article class="panel">
        <div class="detail-grid">
            <div class="detail-card">
                <h3>Identitas</h3>
                <p><strong>TTL:</strong> <?= e($patient['tempat_lahir']) ?>, <?= e(format_date($patient['tanggal_lahir'])) ?></p>
                <p><strong>Usia:</strong> <?= e((string) (calculate_age($patient['tanggal_lahir']) ?? '-')) ?> tahun</p>
                <p><strong>Nomor Telepon:</strong> <?= e($patient['no_hp']) ?></p>
                <p><strong>Alamat:</strong> <?= e($patient['alamat']) ?></p>
            </div>
            <div class="detail-card">
                <h3>Data Kehamilan dan Portal</h3>
                <p><strong>Golongan Darah:</strong> <?= e($patient['golongan_darah']) ?></p>
                <p><strong>HPHT:</strong> <?= e(format_date($patient['hpht'])) ?></p>
                <p><strong>HPL:</strong> <?= e(format_date($patient['hpl'])) ?></p>
                <p><strong>Akun Portal:</strong> <?= e($portalUser['username'] ?? 'Belum dibuat') ?></p>
            </div>
        </div>
        <div class="detail-grid spaced-top">
            <div class="detail-card">
                <h3>Data Imunisasi</h3>
                <p><strong>Status Imunisasi:</strong> <?= e($patient['status_imunisasi'] ?: 'Belum tercatat') ?></p>
                <p><strong>Tanggal Terakhir:</strong> <?= e(format_date($patient['tanggal_imunisasi_terakhir'])) ?></p>
                <p><strong>Jadwal Berikutnya:</strong> <?= e(format_date($patient['jadwal_imunisasi_berikutnya'])) ?></p>
            </div>
            <div class="detail-card">
                <h3>Catatan Imunisasi</h3>
                <p><?= e($patient['catatan_imunisasi'] ?: 'Belum ada catatan imunisasi yang disimpan.') ?></p>
            </div>
        </div>
    </article>

    <article class="table-panel">
        <div class="panel-head">
            <div>
                <p class="eyebrow">Riwayat Pelayanan</p>
                <h2>Riwayat Kunjungan ANC</h2>
            </div>
        </div>
        <?php if ($visits): ?>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Usia Kehamilan</th>
                        <th>Tekanan Darah</th>
                        <th>Tindakan</th>
                        <th>Jadwal Berikutnya</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($visits as $visit): ?>
                    <tr>
                        <td><?= e(format_date($visit['tanggal_kunjungan'])) ?></td>
                        <td><?= e($visit['usia_kehamilan_minggu'] ? $visit['usia_kehamilan_minggu'] . ' minggu' : '-') ?></td>
                        <td><?= e($visit['tekanan_darah']) ?></td>
                        <td><?= e($visit['tindakan']) ?></td>
                        <td><?= e(format_date($visit['jadwal_kunjungan_berikutnya'])) ?></td>
                        <td>
                            <a class="button-link secondary" href="<?= e(route('anc-form', ['id' => $visit['id']])) ?>">Ubah</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p class="meta-subtext" style="color: inherit">Belum ada riwayat kunjungan ANC untuk pasien ini.</p>
                <div class="spaced-top-sm">
                    <a class="button-link secondary" href="<?= e(route('anc-form', ['patient_id' => $patient['id']])) ?>">Tambah Kunjungan ANC</a>
                </div>
            </div>
        <?php endif; ?>
    </article>
</section>
