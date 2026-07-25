<?php
require_once __DIR__ . '/includes/auth.php';
if (current_user()) { redirect(role_home(current_user()['role'])); }
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (attempt_login($username, $password)) {
        flash('success', 'Login berhasil. Selamat datang di KAMPUSKU!');
        redirect(role_home(current_user()['role']));
    } else {
        $error = 'Username atau password tidak sesuai.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body class="auth-page">
<main class="auth-frame">
    <section class="auth-form-panel">
        <a class="auth-logo" href="#"><span>K</span><div><strong>KAMPUSKU</strong><small>Academic Portal</small></div></a>
        <div class="auth-copy">
            <span class="auth-kicker">Selamat datang kembali</span>
            <h1>Masuk ke ruang akademik Anda</h1>
            <p>Akses KRS, penilaian, dan informasi studi melalui satu portal terintegrasi.</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger auth-alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" autocomplete="off" class="auth-form">
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <div class="input-shell"><span>@</span><input id="username" type="text" name="username" placeholder="contoh: mhs001" required autofocus></div>
            <label for="password">Password</label>
            <div class="input-shell"><span>●</span><input id="password" type="password" name="password" placeholder="Masukkan password" required></div>
            <button type="submit" class="btn btn-primary btn-block">Masuk ke Dashboard <b>→</b></button>
        </form>
        <div class="auth-demo">
            <span>Akun demo</span>
            <code>admin</code><code>dosen001</code><code>mhs001</code>
            <small>Password seluruh akun: <b>Password123!</b></small>
        </div>
    </section>
    <section class="auth-visual-panel">
        <div class="visual-grid"></div>
        <div class="visual-badge">Sistem Akademik Berbasis Web</div>
        <div class="visual-content">
            <span class="visual-number">01</span>
            <h2>Belajar lebih terarah, data lebih tertata.</h2>
            <p>Portal multi-role untuk administrator, dosen, dan mahasiswa yang dibangun dengan PHP native dan MySQL.</p>
            <div class="visual-stats"><div><strong>3</strong><small>Role pengguna</small></div><div><strong>24</strong><small>Batas SKS</small></div><div><strong>4.00</strong><small>Skala IPK</small></div></div>
        </div>
    </section>
</main>
</body>
</html>
