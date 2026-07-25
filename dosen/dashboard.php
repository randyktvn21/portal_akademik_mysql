<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('dosen');
$stmt=db()->prepare('SELECT * FROM dosen WHERE user_id=? LIMIT 1');$stmt->execute([current_user()['id']]);$dosen=$stmt->fetch();
if(!$dosen){exit('Profil dosen tidak ditemukan.');}
$active=active_academic_year();
$stmt=db()->prepare('SELECT COUNT(*) FROM pengampu WHERE dosen_id=?');$stmt->execute([$dosen['id']]);$kelas=(int)$stmt->fetchColumn();
$stmt=db()->prepare('SELECT COUNT(DISTINCT kd.id) FROM krs_detail kd JOIN pengampu p ON p.id=kd.pengampu_id WHERE p.dosen_id=?');$stmt->execute([$dosen['id']]);$peserta=(int)$stmt->fetchColumn();
$stmt=db()->prepare('SELECT COUNT(*) FROM krs_detail kd JOIN pengampu p ON p.id=kd.pengampu_id WHERE p.dosen_id=? AND kd.nilai_angka IS NULL');$stmt->execute([$dosen['id']]);$belum=(int)$stmt->fetchColumn();
$stmt=db()->prepare('SELECT p.id,mk.kode_mk,mk.nama_mk,mk.sks,p.kelas,ta.nama,ta.semester,COUNT(kd.id) peserta FROM pengampu p JOIN mata_kuliah mk ON mk.id=p.mata_kuliah_id JOIN tahun_akademik ta ON ta.id=p.tahun_akademik_id LEFT JOIN krs_detail kd ON kd.pengampu_id=p.id WHERE p.dosen_id=? GROUP BY p.id,mk.kode_mk,mk.nama_mk,mk.sks,p.kelas,ta.nama,ta.semester ORDER BY p.id DESC');$stmt->execute([$dosen['id']]);$courses=$stmt->fetchAll();
$pageTitle='Dashboard Dosen';require dirname(__DIR__).'/includes/header.php';
?>
<div class="card hero-card"><h2>Selamat datang, <?=e($dosen['nama'].' '.$dosen['gelar'])?></h2><p class="muted">Periode aktif: <?= $active?e(academic_label($active)):'Belum diatur' ?></p><a class="btn btn-secondary" href="<?=url('dosen/nilai.php')?>">Mulai Isi Nilai</a></div>
<div class="grid grid-3" style="margin-top:18px"><div class="card stat-card"><div><div class="stat-label">Kelas Diampu</div><div class="stat-value"><?=$kelas?></div></div><div class="stat-icon">▤</div></div><div class="card stat-card"><div><div class="stat-label">Total Peserta</div><div class="stat-value"><?=$peserta?></div></div><div class="stat-icon">♙</div></div><div class="card stat-card"><div><div class="stat-label">Nilai Belum Diisi</div><div class="stat-value"><?=$belum?></div></div><div class="stat-icon">!</div></div></div>
<div class="card" style="margin-top:18px"><div class="section-header"><h2>Mata Kuliah Diampu</h2><span class="badge"><?=count($courses)?> kelas</span></div><div class="table-wrap"><table><thead><tr><th>Periode</th><th>Kode</th><th>Mata Kuliah</th><th>Kelas</th><th>SKS</th><th>Peserta</th><th>Aksi</th></tr></thead><tbody><?php foreach($courses as $c):?><tr><td><?=e($c['nama'].' '.ucfirst($c['semester']))?></td><td><strong><?=e($c['kode_mk'])?></strong></td><td><?=e($c['nama_mk'])?></td><td><span class="badge badge-primary"><?=e($c['kelas'])?></span></td><td><?=e($c['sks'])?></td><td><?=e($c['peserta'])?></td><td><a class="btn btn-sm btn-primary" href="<?=url('dosen/nilai.php?pengampu_id='.$c['id'])?>">Isi Nilai</a></td></tr><?php endforeach;?></tbody></table></div></div>
<?php require dirname(__DIR__).'/includes/footer.php';?>
