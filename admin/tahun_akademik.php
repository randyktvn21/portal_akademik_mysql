<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'create';
    if ($action === 'activate') {
        $id = (int) ($_POST['id'] ?? 0);
        db()->beginTransaction();
        db()->exec('UPDATE tahun_akademik SET is_active=0');
        $stmt = db()->prepare('UPDATE tahun_akademik SET is_active=1 WHERE id=?');
        $stmt->execute([$id]);
        db()->commit();
        flash('success', 'Tahun akademik berhasil diaktifkan.');
    } else {
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $semester = (string) ($_POST['semester'] ?? 'ganjil');
        if ($nama === '') {
            flash('danger', 'Nama tahun akademik wajib diisi.');
        } else {
            $stmt = db()->prepare('INSERT INTO tahun_akademik (nama,semester,is_active) VALUES (?,?,0)');
            $stmt->execute([$nama, $semester]);
            flash('success', 'Tahun akademik ditambahkan.');
        }
    }
    redirect('admin/tahun_akademik.php');
}
$rows = db()->query('SELECT * FROM tahun_akademik ORDER BY id DESC')->fetchAll();
$pageTitle='Tahun Akademik';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="grid grid-2">
<div class="card"><h2>Tambah Periode</h2><form method="post"><?= csrf_field() ?><label>Tahun Akademik</label><input name="nama" placeholder="Contoh: 2026/2027" required><label>Semester</label><select name="semester"><option value="ganjil">Ganjil</option><option value="genap">Genap</option></select><div class="form-actions"><button class="btn btn-primary">Simpan</button></div></form></div>
<div class="card"><div class="section-header"><h2>Daftar Periode</h2><span class="badge"><?= count($rows) ?> data</span></div><div class="table-wrap"><table><thead><tr><th>Periode</th><th>Semester</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= e($row['nama']) ?></td><td><?= e(ucfirst($row['semester'])) ?></td><td><?= $row['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge">Tidak aktif</span>' ?></td><td><?php if(!$row['is_active']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="activate"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-success">Aktifkan</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
