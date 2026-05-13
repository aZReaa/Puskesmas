<?php if (!($GLOBALS['__render_view'] ?? false)): ?>
<?php
if (is_logged_in()) {
    $user = current_user();
    redirect_to($user['role'] === 'bidan' ? 'dashboard' : 'portal');
}

if (is_post()) {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    remember_old_input(['username' => $username]);

    if ($username === '' || $password === '') {
        set_flash('error', 'Username dan password wajib diisi.');
        redirect_to('login');
    }

    $user = find_user_by_username($username);

    if ($user === null || !password_verify($password, $user['password_hash'])) {
        set_flash('error', 'Username atau password tidak sesuai.');
        redirect_to('login');
    }

    login_user($user);
    set_flash('success', 'Login berhasil.');
    redirect_to($user['role'] === 'bidan' ? 'dashboard' : 'portal');
}

$title = 'Login Sistem';
render($title, __FILE__);
return;
?>
<?php endif; ?>
<section class="grid-2">
    <article class="panel">
        <p class="page-kicker">Akses Pengguna</p>
        <h2 class="page-title">Masuk ke Sistem Pelayanan</h2>
        <p class="muted">
            Silakan gunakan akun yang telah terdaftar untuk mengakses data pemeriksaan ibu hamil pada
            <?= e(app_config('institution')) ?>.
        </p>
        <ul class="hero-list">
            <li>Akun bidan untuk pengelolaan data pasien, kunjungan ANC, dan laporan.</li>
            <li>Akun ibu hamil untuk melihat data diri, riwayat pemeriksaan, dan jadwal kontrol.</li>
            <li>Setiap pengguna hanya dapat mengakses data sesuai kewenangannya.</li>
        </ul>
    </article>
    <article class="panel">
        <h2>Form Login</h2>
        <form method="post">
            <div class="form-grid">
                <div class="field full">
                    <label for="username">Username <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                    <input id="username" name="username" type="text" value="<?= e((string) old('username')) ?>" required>
                </div>
                <div class="field full">
                    <label for="password">Password <span style="color: var(--danger);" aria-hidden="true" title="Wajib diisi">*</span></label>
                    <input id="password" name="password" type="password" required>
                </div>
            </div>
            <div class="form-actions spaced-top">
                <button type="submit">Masuk</button>
                <a class="button-link secondary" href="<?= e(route('home')) ?>">Kembali</a>
            </div>
        </form>
        <p class="muted spaced-top">Hubungi petugas pengelola apabila memerlukan akun atau perubahan data pengguna.</p>
    </article>
</section>
