<aside class="side-panel" id="sidebar">
    <a class="side-brand" href="<?= url(role_home($user['role'])) ?>">
        <span class="logo-orbit"><b>K</b></span>
        <span><strong>KAMPUSKU</strong><small>Academic Portal</small></span>
    </a>
    <div class="side-account">
        <span class="account-label">Masuk sebagai</span>
        <strong><?= e(ucfirst($user['role'])) ?></strong>
    </div>
    <nav class="side-nav">
        <div class="nav-section">Menu Utama</div>
        <?php if ($user['role'] === 'admin'): ?>
            <a href="<?= url('admin/dashboard.php') ?>"><span class="nav-icon">01</span><span>Ringkasan</span></a>
            <div class="nav-section">Data Akademik</div>
            <a href="<?= url('admin/tahun_akademik.php') ?>"><span class="nav-icon">02</span><span>Periode Akademik</span></a>
            <a href="<?= url('admin/mata_kuliah.php') ?>"><span class="nav-icon">03</span><span>Mata Kuliah</span></a>
            <a href="<?= url('admin/mahasiswa.php') ?>"><span class="nav-icon">04</span><span>Mahasiswa</span></a>
            <a href="<?= url('admin/dosen.php') ?>"><span class="nav-icon">05</span><span>Dosen</span></a>
            <a href="<?= url('admin/pengampu.php') ?>"><span class="nav-icon">06</span><span>Kelas Pengampu</span></a>
        <?php elseif ($user['role'] === 'dosen'): ?>
            <a href="<?= url('dosen/dashboard.php') ?>"><span class="nav-icon">01</span><span>Ringkasan</span></a>
            <a href="<?= url('dosen/nilai.php') ?>"><span class="nav-icon">02</span><span>Penilaian</span></a>
        <?php else: ?>
            <a href="<?= url('mahasiswa/dashboard.php') ?>"><span class="nav-icon">01</span><span>Ringkasan</span></a>
            <a href="<?= url('mahasiswa/krs.php') ?>"><span class="nav-icon">02</span><span>Rencana Studi</span></a>
            <a href="<?= url('mahasiswa/khs.php') ?>"><span class="nav-icon">03</span><span>Hasil Studi</span></a>
            <a href="<?= url('mahasiswa/profil.php') ?>"><span class="nav-icon">04</span><span>Profil Mahasiswa</span></a>
        <?php endif; ?>
    </nav>
    <div class="side-help">
        <strong>Butuh bantuan?</strong>
        <small>Gunakan akun demo pada README untuk mencoba setiap role.</small>
    </div>
    <a class="signout-link" href="<?= url('logout.php') ?>"><span>Keluar dari aplikasi</span><b>→</b></a>
</aside>
