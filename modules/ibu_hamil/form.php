<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
require_login('bidan');

$patientId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$patient = $patientId ? find_patient($patientId) : null;

if ($patientId && !$patient) {
    set_flash('error', 'Data ibu hamil tidak ditemukan.');
    redirect_to('patients');
}

$portalUser = $patient ? find_user_by_patient_id((int) $patient['id']) : null;

if (is_post()) {
    $input = [
        'nik' => trim((string) ($_POST['nik'] ?? '')),
        'no_kk' => trim((string) ($_POST['no_kk'] ?? '')),
        'nama_lengkap' => trim((string) ($_POST['nama_lengkap'] ?? '')),
        'tempat_lahir' => trim((string) ($_POST['tempat_lahir'] ?? '')),
        'tanggal_lahir' => trim((string) ($_POST['tanggal_lahir'] ?? '')),
        'alamat' => trim((string) ($_POST['alamat'] ?? '')),
        'no_hp' => trim((string) ($_POST['no_hp'] ?? '')),
        'golongan_darah' => trim((string) ($_POST['golongan_darah'] ?? '')),
        'status_pernikahan' => trim((string) ($_POST['status_pernikahan'] ?? '')),
        'pekerjaan' => trim((string) ($_POST['pekerjaan'] ?? '')),
        'hpht' => trim((string) ($_POST['hpht'] ?? '')),
        'hpl' => trim((string) ($_POST['hpl'] ?? '')),
        'status_imunisasi' => trim((string) ($_POST['status_imunisasi'] ?? 'Belum tercatat')),
        'tanggal_imunisasi_terakhir' => trim((string) ($_POST['tanggal_imunisasi_terakhir'] ?? '')),
        'jadwal_imunisasi_berikutnya' => trim((string) ($_POST['jadwal_imunisasi_berikutnya'] ?? '')),
        'catatan_imunisasi' => trim((string) ($_POST['catatan_imunisasi'] ?? '')),
        'is_active' => $_POST['is_active'] ?? '1',
        'portal_username' => trim((string) ($_POST['portal_username'] ?? '')),
        'portal_password' => (string) ($_POST['portal_password'] ?? ''),
    ];

    remember_old_input($input);

    $errors = validation_errors(
        ['nik', 'no_kk', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_hp', 'golongan_darah', 'status_pernikahan', 'pekerjaan'],
        $input,
        ['no_kk' => 'Nomor KK', 'no_hp' => 'Nomor telepon']
    );

    if (patient_has_duplicate_identity($input['nik'], $patientId)) {
        $errors[] = 'NIK sudah terdaftar pada data lain.';
    }

    $mustManagePortal = $input['portal_username'] !== '' || $portalUser !== null;
    if ($mustManagePortal && $input['portal_username'] === '') {
        $errors[] = 'Username portal ibu hamil wajib diisi apabila akun portal digunakan.';
    }

    if ($input['portal_username'] !== '') {
        $exceptUserId = $portalUser ? (int) $portalUser['id'] : null;
        if (username_exists($input['portal_username'], $exceptUserId)) {
            $errors[] = 'Username portal sudah digunakan.';
        }
    }

    if ($errors) {
        set_flash('error', implode(' ', $errors));
        redirect_to('patient-form', $patientId ? ['id' => $patientId] : []);
    }

    $payload = $input;
    $payload['is_active'] = $input['is_active'] === '1';

    if ($patient) {
        update_patient((int) $patient['id'], $payload);
        $savedId = (int) $patient['id'];
        $message = 'Data ibu hamil berhasil diperbarui.';
    } else {
        $savedId = create_patient($payload);
        $message = 'Data ibu hamil berhasil ditambahkan.';
    }

    if ($input['portal_username'] !== '') {
        upsert_patient_portal_user($savedId, $input['nama_lengkap'], $input['portal_username'], $input['portal_password']);
    }

    set_flash('success', $message);
    redirect_to('patient-view', ['id' => $savedId]);
}

$title = $patient ? 'Ubah Data Ibu Hamil' : 'Tambah Data Ibu Hamil';

render($title, __FILE__, compact('patient', 'portalUser'));
return;
?>
<?php endif; ?>
<section class="section-stack">
    <article class="page-header">
        <div class="page-head">
            <div>
                <p class="page-kicker">Form Pendataan</p>
                <h2 class="page-title"><?= e($patient ? 'Ubah Data Ibu Hamil' : 'Tambah Data Ibu Hamil') ?></h2>
                <p class="page-note">Lengkapi identitas pasien, status layanan, data kehamilan, dan pengaturan akun portal ibu hamil.</p>
                <p class="muted" style="margin-top: 8px; font-size: 0.9em;">Tanda <span style="color: var(--danger);" aria-hidden="true">*</span> menunjukkan kolom wajib diisi.</p>
            </div>
            <div class="page-tools">
                <a class="button-link secondary" href="<?= e(route('patients')) ?>">Kembali ke Data Ibu Hamil</a>
            </div>
        </div>
    </article>

    <article class="panel">
    <form method="post">
        <div class="form-grid">
            <div class="field full">
                <h3 class="form-section-title">Identitas Ibu Hamil</h3>
            </div>
            <div class="field">
                <label for="nik">NIK <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="nik" name="nik" type="text" value="<?= e((string) old('nik', $patient['nik'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="no_kk">Nomor KK <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="no_kk" name="no_kk" type="text" value="<?= e((string) old('no_kk', $patient['no_kk'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="nama_lengkap">Nama Lengkap <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="nama_lengkap" name="nama_lengkap" type="text" value="<?= e((string) old('nama_lengkap', $patient['nama_lengkap'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="tempat_lahir">Tempat Lahir <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="tempat_lahir" name="tempat_lahir" type="text" value="<?= e((string) old('tempat_lahir', $patient['tempat_lahir'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="tanggal_lahir">Tanggal Lahir <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="<?= e((string) old('tanggal_lahir', $patient['tanggal_lahir'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="no_hp">Nomor Telepon <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="no_hp" name="no_hp" type="text" value="<?= e((string) old('no_hp', $patient['no_hp'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="golongan_darah">Golongan Darah <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <select id="golongan_darah" name="golongan_darah" required>
                    <?php $selectedBlood = (string) old('golongan_darah', $patient['golongan_darah'] ?? ''); ?>
                    <?php foreach (['A', 'B', 'AB', 'O'] as $blood): ?>
                        <option value="<?= e($blood) ?>" <?= $selectedBlood === $blood ? 'selected' : '' ?>><?= e($blood) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="status_pernikahan">Status Pernikahan <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="status_pernikahan" name="status_pernikahan" type="text" value="<?= e((string) old('status_pernikahan', $patient['status_pernikahan'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="pekerjaan">Pekerjaan <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <input id="pekerjaan" name="pekerjaan" type="text" value="<?= e((string) old('pekerjaan', $patient['pekerjaan'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="is_active">Status Layanan</label>
                <?php $selectedStatus = (string) old('is_active', isset($patient['is_active']) ? (string) $patient['is_active'] : '1'); ?>
                <select id="is_active" name="is_active">
                    <option value="1" <?= $selectedStatus === '1' ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= $selectedStatus === '0' ? 'selected' : '' ?>>Tidak Aktif</option>
                </select>
            </div>
            <div class="field full">
                <h3 class="form-section-title">Data Kehamilan dan Imunisasi</h3>
            </div>
            <div class="field">
                <label for="hpht">HPHT</label>
                <input id="hpht" name="hpht" type="date" value="<?= e((string) old('hpht', $patient['hpht'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="hpl">HPL</label>
                <input id="hpl" name="hpl" type="date" value="<?= e((string) old('hpl', $patient['hpl'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="status_imunisasi">Status Imunisasi</label>
                <input id="status_imunisasi" name="status_imunisasi" type="text" value="<?= e((string) old('status_imunisasi', $patient['status_imunisasi'] ?? 'Belum tercatat')) ?>">
            </div>
            <div class="field">
                <label for="tanggal_imunisasi_terakhir">Tanggal Imunisasi Terakhir</label>
                <input id="tanggal_imunisasi_terakhir" name="tanggal_imunisasi_terakhir" type="date" value="<?= e((string) old('tanggal_imunisasi_terakhir', $patient['tanggal_imunisasi_terakhir'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="jadwal_imunisasi_berikutnya">Jadwal Imunisasi Berikutnya</label>
                <input id="jadwal_imunisasi_berikutnya" name="jadwal_imunisasi_berikutnya" type="date" value="<?= e((string) old('jadwal_imunisasi_berikutnya', $patient['jadwal_imunisasi_berikutnya'] ?? '')) ?>">
            </div>
            <div class="field full">
                <label for="catatan_imunisasi">Catatan Imunisasi</label>
                <textarea id="catatan_imunisasi" name="catatan_imunisasi"><?= e((string) old('catatan_imunisasi', $patient['catatan_imunisasi'] ?? '')) ?></textarea>
            </div>
            <div class="field full">
                <label for="alamat">Alamat <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                <textarea id="alamat" name="alamat" required><?= e((string) old('alamat', $patient['alamat'] ?? '')) ?></textarea>
            </div>
            <div class="field full">
                <h3 class="form-section-title">Akun Portal Ibu Hamil</h3>
            </div>
            <div class="field">
                <label for="portal_username">Username Portal Ibu Hamil</label>
                <input id="portal_username" name="portal_username" type="text" value="<?= e((string) old('portal_username', $portalUser['username'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="portal_password">Password Portal</label>
                <input id="portal_password" name="portal_password" type="password" placeholder="<?= e($portalUser ? 'Kosongkan jika tidak diubah' : 'Isi untuk membuat akun portal') ?>">
            </div>
        </div>
        <div class="form-actions spaced-top">
            <button type="submit"><?= e($patient ? 'Simpan Perubahan' : 'Simpan Data') ?></button>
            <a class="button-link secondary" href="<?= e(route('patients')) ?>">Batal</a>
        </div>
    </form>
    </article>
</section>
