<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nim=trim((string)($_POST['nim']??'')); $nama=trim((string)($_POST['nama']??'')); $prodi=trim((string)($_POST['prodi']??'')); $angkatan=(int)($_POST['angkatan']??date('Y'));
    $username=trim((string)($_POST['username']??$nim)); $email=trim((string)($_POST['email']??''));
    if($nim===''||$nama===''||$prodi===''||$username===''){ flash('danger','Lengkapi data mahasiswa.'); }
    else {
        try {
            db()->beginTransaction();
            $stmt=db()->prepare('INSERT INTO users(username,email,password,role,status) VALUES(?,?,?,?,?)');
            $stmt->execute([$username,$email,password_hash('Password123!',PASSWORD_DEFAULT),'mahasiswa','aktif']);
            $userId=(int)db()->lastInsertId();
            $stmt=db()->prepare('INSERT INTO mahasiswa(user_id,nim,nama,jk,prodi,angkatan) VALUES(?,?,?,?,?,?)');
            $stmt->execute([$userId,$nim,$nama,$_POST['jk']??'L',$prodi,$angkatan]);
            db()->commit(); flash('success','Mahasiswa ditambahkan. Password awal: Password123!');
        } catch(PDOException $e){ if(db()->inTransaction())db()->rollBack(); flash('danger','NIM, username, atau email sudah digunakan.'); }
    }
    redirect('admin/mahasiswa.php');
}
$rows=db()->query('SELECT m.*,u.username,u.email,u.status FROM mahasiswa m JOIN users u ON u.id=m.user_id ORDER BY m.nim')->fetchAll();
$pageTitle='Data Mahasiswa'; require dirname(__DIR__).'/includes/header.php';
?>
<div class="grid grid-2">
<div class="card"><h2>Tambah Mahasiswa</h2><form method="post"><?= csrf_field() ?><div class="form-grid"><div><label>NIM</label><input name="nim" required></div><div><label>Nama</label><input name="nama" required></div><div><label>Jenis Kelamin</label><select name="jk"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div><div><label>Angkatan</label><input type="number" name="angkatan" value="<?= date('Y') ?>" required></div><div><label>Program Studi</label><input name="prodi" value="Teknik Informatika" required></div><div><label>Username</label><input name="username" placeholder="Disarankan sama dengan NIM" required></div></div><label>Email</label><input type="email" name="email"><div class="form-actions"><button class="btn btn-primary">Simpan Mahasiswa</button></div></form></div>
<div class="card"><div class="section-header"><h2>Daftar Mahasiswa</h2><span class="badge"><?= count($rows) ?> data</span></div><div class="table-wrap"><table><thead><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Angkatan</th><th>Akun</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><strong><?= e($row['nim']) ?></strong></td><td><?= e($row['nama']) ?></td><td><?= e($row['prodi']) ?></td><td><?= e($row['angkatan']) ?></td><td><span class="badge badge-success"><?= e($row['username']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php require dirname(__DIR__).'/includes/footer.php'; ?>
