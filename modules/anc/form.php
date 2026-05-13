<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
require_login('bidan');

$visitId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$visit = $visitId ? find_visit($visitId) : null;

if ($visitId && !$visit) {
    set_flash('error', 'Data kunjungan ANC tidak ditemukan.');
    redirect_to('patients');
}

$patientId = $visit ? (int) $visit['ibu_hamil_id'] : (int) ($_GET['patient_id'] ?? 0);
$patient = find_patient($patientId);

if (!$patient) {
    set_flash('error', 'Data ibu hamil tidak ditemukan.');
    redirect_to('patients');
}

if (is_post()) {
    $input = [
        'ibu_hamil_id' => $patientId,
        'tanggal_kunjungan' => trim((string) ($_POST['tanggal_kunjungan'] ?? '')),
        'usia_kehamilan_minggu' => trim((string) ($_POST['usia_kehamilan_minggu'] ?? '')),
        'keluhan' => trim((string) ($_POST['keluhan'] ?? '')),
        'tekanan_darah' => trim((string) ($_POST['tekanan_darah'] ?? '')),
        'berat_badan' => trim((string) ($_POST['berat_badan'] ?? '')),
        'tinggi_fundus' => trim((string) ($_POST['tinggi_fundus'] ?? '')),
        'detak_jantung_janin' => trim((string) ($_POST['detak_jantung_janin'] ?? '')),
        'tindakan' => trim((string) ($_POST['tindakan'] ?? '')),
        'catatan' => trim((string) ($_POST['catatan'] ?? '')),
        'jadwal_kunjungan_berikutnya' => trim((string) ($_POST['jadwal_kunjungan_berikutnya'] ?? '')),
    ];

    remember_old_input($input);

    $errors = validation_errors(
        ['tanggal_kunjungan', 'keluhan', 'tekanan_darah', 'tinggi_fundus', 'detak_jantung_janin', 'tindakan', 'catatan'],
        $input
    );

    if ($errors) {
        set_flash('error', implode(' ', $errors));
        redirect_to('anc-form', $visit ? ['id' => $visitId] : ['patient_id' => $patientId]);
    }

    if ($visit) {
        update_visit($visitId, $input);
        set_flash('success', 'Data kunjungan ANC berhasil diperbarui.');
    } else {
        create_visit($input);
        set_flash('success', 'Data kunjungan ANC berhasil ditambahkan.');
    }

    redirect_to('patient-view', ['id' => $patientId]);
}

$title = $visit ? 'Ubah Kunjungan ANC' : 'Tambah Kunjungan ANC';

render($title, __FILE__, compact('visit', 'patient'));
return;
?>
<?php endif; ?>
<section class="section-stack">
    <article class="page-header">
        <div class="page-head">
            <div>
                <p class="page-kicker">Pemeriksaan Antenatal Care</p>
                <h2 class="page-title"><?= e($visit ? 'Ubah Kunjungan ANC' : 'Tambah Kunjungan ANC') ?></h2>
                <p class="page-note">Pasien: <?= e($patient['nama_lengkap']) ?></p>
                <p class="muted" style="margin-top: 8px; font-size: 0.9em;">Tanda <span style="color: var(--danger);" aria-hidden="true">*</span> menunjukkan kolom wajib diisi.</p>
            </div>
            <div class="page-tools">
                <a class="button-link secondary" href="<?= e(route('patient-view', ['id' => $patient['id']])) ?>">Kembali ke Detail Pasien</a>
            </div>
        </div>
    </article>

    <article class="panel">
    <form method="post">
        <div class="form-grid">
            <div class="field">
                <label for="tanggal_kunjungan">Tanggal Kunjungan <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="tanggal_kunjungan" name="tanggal_kunjungan" type="date" value="<?= e((string) old('tanggal_kunjungan', $visit['tanggal_kunjungan'] ?? date('Y-m-d'))) ?>" required>
            </div>
            <div class="field">
                <label for="usia_kehamilan_minggu">Usia Kehamilan (minggu)</label>
                <input id="usia_kehamilan_minggu" name="usia_kehamilan_minggu" type="number" min="1" value="<?= e((string) old('usia_kehamilan_minggu', $visit['usia_kehamilan_minggu'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="tekanan_darah">Tekanan Darah <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="tekanan_darah" name="tekanan_darah" type="text" value="<?= e((string) old('tekanan_darah', $visit['tekanan_darah'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="berat_badan">Berat Badan (kg)</label>
                <input id="berat_badan" name="berat_badan" type="number" step="0.01" min="1" value="<?= e((string) old('berat_badan', $visit['berat_badan'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="tinggi_fundus">Tinggi Fundus <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="tinggi_fundus" name="tinggi_fundus" type="text" value="<?= e((string) old('tinggi_fundus', $visit['tinggi_fundus'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="detak_jantung_janin">Detak Jantung Janin <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="detak_jantung_janin" name="detak_jantung_janin" type="text" value="<?= e((string) old('detak_jantung_janin', $visit['detak_jantung_janin'] ?? '')) ?>" required>
            </div>
            <div class="field full">
                <label for="keluhan">Keluhan <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <textarea id="keluhan" name="keluhan" required><?= e((string) old('keluhan', $visit['keluhan'] ?? '')) ?></textarea>
            </div>
            <div class="field full">
                <label for="tindakan">Tindakan <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <textarea id="tindakan" name="tindakan" required><?= e((string) old('tindakan', $visit['tindakan'] ?? '')) ?></textarea>
            </div>
            <div class="field full">
                <label for="catatan">Catatan <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <textarea id="catatan" name="catatan" required><?= e((string) old('catatan', $visit['catatan'] ?? '')) ?></textarea>
            </div>
            <div class="field">
                <label for="jadwal_kunjungan_berikutnya">Jadwal Kunjungan Berikutnya</label>
                <input id="jadwal_kunjungan_berikutnya" name="jadwal_kunjungan_berikutnya" type="date" value="<?= e((string) old('jadwal_kunjungan_berikutnya', $visit['jadwal_kunjungan_berikutnya'] ?? '')) ?>">
            </div>
        </div>
        <div class="form-actions spaced-top">
            <button type="submit"><?= e($visit ? 'Simpan Perubahan' : 'Simpan Kunjungan') ?></button>
            <a class="button-link secondary" href="<?= e(route('patient-view', ['id' => $patient['id']])) ?>">Batal</a>
        </div>
    </form>
    </article>
</section>
