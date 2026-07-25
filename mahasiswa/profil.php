<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('mahasiswa');
$stmt=db()->prepare('SELECT m.*,u.username,u.email FROM mahasiswa m JOIN users u ON u.id=m.user_id WHERE m.user_id=?');$stmt->execute([current_user()['id']]);$mhs=$stmt->fetch();
$pageTitle='Profil Mahasiswa';require dirname(__DIR__).'/includes/header.php';
?>
<div class="grid grid-3"><div class="card" style="text-align:center"><span class="avatar" style="width:90px;height:90px;font-size:32px;margin:0 auto 16px"><?=e(strtoupper(substr($mhs['nama'],0,1)))?></span><h2><?=e($mhs['nama'])?></h2><span class="badge badge-success">Mahasiswa Aktif</span></div><div class="card" style="grid-column:span 2"><h2>Data Akademik</h2><div class="table-wrap"><table><tbody><tr><th>NIM</th><td><?=e($mhs['nim'])?></td></tr><tr><th>Program Studi</th><td><?=e($mhs['prodi'])?></td></tr><tr><th>Angkatan</th><td><?=e($mhs['angkatan'])?></td></tr><tr><th>Jenis Kelamin</th><td><?=e($mhs['jk']==='L'?'Laki-laki':'Perempuan')?></td></tr><tr><th>Username</th><td><?=e($mhs['username'])?></td></tr><tr><th>Email</th><td><?=e($mhs['email']??'-')?></td></tr></tbody></table></div></div></div>
<?php require dirname(__DIR__).'/includes/footer.php';?>
