<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
require_login('bidan');

if (is_post() && ($_POST['action'] ?? '') === 'toggle_status') {
    $patientId = (int) ($_POST['patient_id'] ?? 0);
    $patient = find_patient($patientId);

    if ($patient) {
        update_patient_status($patientId, !$patient['is_active']);
        set_flash('success', 'Status data ibu hamil berhasil diperbarui.');
    }

    redirect_to('patients');
}

$keyword = trim((string) ($_GET['q'] ?? ''));
$patients = patient_search($keyword);
$title = 'Data Ibu Hamil';

render($title, __FILE__, compact('patients', 'keyword'));
return;
?>
<?php endif; ?>
<section class="section-stack">
    <article class="page-header">
        <div class="page-head">
            <div>
                <p class="page-kicker">Pendataan Pasien</p>
                <h2 class="page-title">Data Ibu Hamil</h2>
                <p class="page-note">Gunakan halaman ini untuk pencarian, perubahan data, serta pengaktifan atau penonaktifan status layanan.</p>
            </div>
            <div class="page-tools">
                <a class="button-link" href="<?= e(route('patient-form')) ?>">Tambah Data Ibu Hamil</a>
            </div>
        </div>
    </article>

    <article class="panel">
        <form method="get" class="search-row">
            <input type="hidden" name="page" value="patients">
            <div class="field">
                <label for="q">Pencarian</label>
                <input id="q" name="q" type="text" value="<?= e($keyword) ?>" placeholder="Cari berdasarkan nama, NIK, atau nomor telepon">
            </div>
            <button type="submit">Tampilkan</button>
            <a class="button-link secondary" href="<?= e(route('patients')) ?>">Reset</a>
        </form>
    </article>

    <article class="table-panel">
        <?php if ($patients): ?>
            <table>
                <thead>
                    <tr>
                        <th>Identitas</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Kunjungan Terakhir</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td>
                            <strong><?= e($patient['nama_lengkap']) ?></strong><br>
                            NIK: <?= e($patient['nik']) ?><br>
                            TTL: <?= e($patient['tempat_lahir']) ?>, <?= e(format_date($patient['tanggal_lahir'])) ?>
                        </td>
                        <td>
                            <?= e($patient['no_hp']) ?><br>
                            <span class="muted"><?= e($patient['alamat']) ?></span>
                        </td>
                        <td>
                            <span class="status-pill <?= $patient['is_active'] ? '' : 'inactive' ?>">
                                <?= e($patient['is_active'] ? 'Aktif' : 'Tidak Aktif') ?>
                            </span>
                        </td>
                        <td><?= e(format_date($patient['kunjungan_terakhir'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="button-link secondary" href="<?= e(route('patient-view', ['id' => $patient['id']])) ?>">Detail</a>
                                <a class="button-link secondary" href="<?= e(route('patient-form', ['id' => $patient['id']])) ?>">Ubah</a>
                                <form method="post" class="inline">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="patient_id" value="<?= e((string) $patient['id']) ?>">
                                    <button type="submit" class="warn"><?= e($patient['is_active'] ? 'Nonaktifkan' : 'Aktifkan') ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <?php if ($keyword !== ''): ?>
                    <p class="meta-subtext" style="color: inherit">Tidak ada data ibu hamil yang sesuai dengan kata kunci "<?= e($keyword) ?>".</p>
                    <div class="spaced-top-sm">
                        <a class="button-link secondary" href="<?= e(route('patients')) ?>">Reset Pencarian</a>
                    </div>
                <?php else: ?>
                    <p class="meta-subtext" style="color: inherit">Belum ada data ibu hamil yang tercatat dalam sistem.</p>
                    <div class="spaced-top-sm">
                        <a class="button-link secondary" href="<?= e(route('patient-form')) ?>">Tambah Data Ibu Hamil</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </article>
</section>
