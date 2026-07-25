<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $nidn=trim((string)($_POST['nidn']??''));$nama=trim((string)($_POST['nama']??''));$gelar=trim((string)($_POST['gelar']??''));$username=trim((string)($_POST['username']??$nidn));$email=trim((string)($_POST['email']??''));
 if($nidn===''||$nama===''||$username===''){flash('danger','Lengkapi data dosen.');}
 else{try{db()->beginTransaction();$stmt=db()->prepare('INSERT INTO users(username,email,password,role,status) VALUES(?,?,?,?,?)');$stmt->execute([$username,$email,password_hash('Password123!',PASSWORD_DEFAULT),'dosen','aktif']);$uid=(int)db()->lastInsertId();$stmt=db()->prepare('INSERT INTO dosen(user_id,nidn,nama,gelar) VALUES(?,?,?,?)');$stmt->execute([$uid,$nidn,$nama,$gelar]);db()->commit();flash('success','Dosen ditambahkan. Password awal: Password123!');}catch(PDOException $e){if(db()->inTransaction())db()->rollBack();flash('danger','NIDN, username, atau email sudah digunakan.');}}
 redirect('admin/dosen.php');
}
$rows=db()->query('SELECT d.*,u.username,u.email FROM dosen d JOIN users u ON u.id=d.user_id ORDER BY d.nama')->fetchAll();
$pageTitle='Data Dosen';require dirname(__DIR__).'/includes/header.php';
?>
<div class="grid grid-2"><div class="card"><h2>Tambah Dosen</h2><form method="post"><?= csrf_field() ?><div class="form-grid"><div><label>NIDN</label><input name="nidn" required></div><div><label>Nama</label><input name="nama" required></div><div><label>Gelar</label><input name="gelar" placeholder="S.Kom., M.Kom."></div><div><label>Username</label><input name="username" required></div></div><label>Email</label><input type="email" name="email"><div class="form-actions"><button class="btn btn-primary">Simpan Dosen</button></div></form></div><div class="card"><div class="section-header"><h2>Daftar Dosen</h2><span class="badge"><?= count($rows) ?> data</span></div><div class="table-wrap"><table><thead><tr><th>NIDN</th><th>Nama</th><th>Gelar</th><th>Akun</th></tr></thead><tbody><?php foreach($rows as $row):?><tr><td><strong><?=e($row['nidn'])?></strong></td><td><?=e($row['nama'])?></td><td><?=e($row['gelar'])?></td><td><span class="badge badge-success"><?=e($row['username'])?></span></td></tr><?php endforeach;?></tbody></table></div></div></div>
<?php require dirname(__DIR__).'/includes/footer.php';?>
