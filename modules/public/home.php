<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
$title = 'Beranda';
$user = current_user();
render($title, __FILE__, compact('user'));
return;
?>
<?php endif; ?>
<section class="hero-panel">
    <div class="hero-main">
        <p class="eyebrow">Portal Pelayanan Kesehatan Ibu</p>
        <h2>Aplikasi Manajemen Kesehatan Ibu Hamil</h2>
        <p class="hero-intro">
            Aplikasi ini digunakan untuk mendukung pencatatan data ibu hamil, pemeriksaan antenatal care (ANC),
            riwayat layanan, pengingat kunjungan, dan pelaporan pemeriksaan pada
            <strong><?= e(app_config('institution')) ?></strong>.
        </p>
        <div class="hero-actions">
            <?php if ($user): ?>
                <a class="button-link" href="<?= e(route($user['role'] === 'bidan' ? 'dashboard' : 'portal')) ?>">Buka Halaman Utama</a>
            <?php else: ?>
                <a class="button-link" href="<?= e(route('login')) ?>">Masuk Sistem</a>
            <?php endif; ?>
            <a class="text-link" href="<?= e(route('reports')) ?>">Tinjau laporan pelayanan</a>
        </div>
        <div class="hero-highlights">
            <article class="hero-highlight">
                <span class="highlight-label">Fokus Layanan</span>
                <strong>ANC, imunisasi, dan pemantauan ibu hamil</strong>
            </article>
            <article class="hero-highlight">
                <span class="highlight-label">Pengguna Sistem</span>
                <strong>Bidan dan ibu hamil</strong>
            </article>
            <article class="hero-highlight">
                <span class="highlight-label">Wilayah Layanan</span>
                <strong>Kecamatan Walenrang Barat, Kabupaten Luwu</strong>
            </article>
        </div>
        <ul class="hero-list">
            <li>Pencatatan data ibu hamil secara terstruktur dan terintegrasi.</li>
            <li>Pemantauan jadwal kunjungan ANC dan riwayat pemeriksaan.</li>
            <li>Pemantauan jadwal imunisasi dan penyusunan laporan pelayanan per periode.</li>
        </ul>
    </div>
    <aside class="hero-side">
        <div class="info-group">
            <h3>Informasi Instansi</h3>
            <p><strong>Unit Pelaksana</strong><br><?= e(app_config('institution')) ?></p>
            <p><strong>Alamat</strong><br><?= e(app_config('location')) ?></p>
        </div>
        <div class="info-group">
            <h3>Informasi Layanan</h3>
            <p><strong>Jenis Layanan</strong><br>Pelayanan pemeriksaan ibu hamil berbasis website</p>
            <p><strong>Akses Pengguna</strong><br>Bidan dan ibu hamil</p>
        </div>
    </aside>
</section>

<section class="grid-3 feature-grid">
    <article class="notice-card">
        <h3>Pelayanan Pencatatan</h3>
        <p class="muted">Pendataan identitas ibu hamil, status layanan, dan pencarian data pasien dalam satu sistem.</p>
    </article>
    <article class="notice-card">
        <h3>Pemeriksaan ANC</h3>
        <p class="muted">Pencatatan hasil kunjungan, tindakan, catatan medis dasar, dan jadwal kontrol berikutnya.</p>
    </article>
    <article class="notice-card">
        <h3>Imunisasi dan Pelaporan</h3>
        <p class="muted">Pemantauan jadwal imunisasi dan penyusunan laporan layanan sesuai periode pemeriksaan.</p>
    </article>
</section>
