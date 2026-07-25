<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'create';
    if ($action === 'delete') {
        try {
            $stmt=db()->prepare('DELETE FROM mata_kuliah WHERE id=?'); $stmt->execute([(int)$_POST['id']]);
            flash('success','Mata kuliah dihapus.');
        } catch (PDOException $e) { flash('danger','Data tidak dapat dihapus karena sudah digunakan.'); }
    } else {
        $kode=strtoupper(trim((string)($_POST['kode_mk']??''))); $nama=trim((string)($_POST['nama_mk']??'')); $sks=(int)($_POST['sks']??0); $semester=(int)($_POST['semester']??1);
        if($kode===''||$nama===''||$sks<1){ flash('danger','Lengkapi data mata kuliah.'); }
        else { try{$stmt=db()->prepare('INSERT INTO mata_kuliah(kode_mk,nama_mk,sks,semester) VALUES(?,?,?,?)');$stmt->execute([$kode,$nama,$sks,$semester]);flash('success','Mata kuliah ditambahkan.');}catch(PDOException $e){flash('danger','Kode mata kuliah sudah digunakan.');} }
    }
    redirect('admin/mata_kuliah.php');
}
$rows=db()->query('SELECT * FROM mata_kuliah ORDER BY semester,kode_mk')->fetchAll();
$pageTitle='Mata Kuliah'; require dirname(__DIR__).'/includes/header.php';
?>
<div class="grid grid-2">
<div class="card"><h2>Tambah Mata Kuliah</h2><form method="post"><?= csrf_field() ?><div class="form-grid"><div><label>Kode MK</label><input name="kode_mk" placeholder="IF101" required></div><div><label>SKS</label><input type="number" name="sks" min="1" max="6" value="3" required></div></div><label>Nama Mata Kuliah</label><input name="nama_mk" required><label>Semester Kurikulum</label><input type="number" name="semester" min="1" max="14" value="1" required><div class="form-actions"><button class="btn btn-primary">Simpan</button></div></form></div>
<div class="card"><div class="section-header"><h2>Daftar Mata Kuliah</h2><span class="badge"><?= count($rows) ?> data</span></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama</th><th>SKS</th><th>Semester</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><strong><?= e($row['kode_mk']) ?></strong></td><td><?= e($row['nama_mk']) ?></td><td><?= e($row['sks']) ?></td><td><?= e($row['semester']) ?></td><td><form method="post" data-confirm="Hapus mata kuliah ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-danger">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php require dirname(__DIR__).'/includes/footer.php'; ?>
