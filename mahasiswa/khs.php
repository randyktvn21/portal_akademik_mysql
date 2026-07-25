<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('mahasiswa');
$stmt=db()->prepare('SELECT * FROM mahasiswa WHERE user_id=?');$stmt->execute([current_user()['id']]);$mhs=$stmt->fetch();
$stmt=db()->prepare('SELECT ta.id,ta.nama,ta.semester,mk.kode_mk,mk.nama_mk,mk.sks,kd.nilai_angka,kd.nilai_huruf,kd.bobot FROM krs k JOIN tahun_akademik ta ON ta.id=k.tahun_akademik_id JOIN krs_detail kd ON kd.krs_id=k.id JOIN pengampu p ON p.id=kd.pengampu_id JOIN mata_kuliah mk ON mk.id=p.mata_kuliah_id WHERE k.mahasiswa_id=? ORDER BY ta.id DESC,mk.kode_mk');$stmt->execute([$mhs['id']]);$rows=$stmt->fetchAll();
$groups=[];foreach($rows as $r){$key=$r['id'];$groups[$key]['period']=$r['nama'].' '.ucfirst($r['semester']);$groups[$key]['rows'][]=$r;}
$ipk=calculate_gpa($rows);$earned=0;foreach($rows as $r){if($r['nilai_huruf']!==null)$earned+=(int)$r['sks'];}
$pageTitle='KHS dan IPK';require dirname(__DIR__).'/includes/header.php';
?>
<div class="grid grid-3"><div class="card hero-card" style="grid-column:span 2"><span class="eyebrow" style="color:#dce4ff">Rekap Akademik</span><h2><?=e($mhs['nama'])?></h2><p class="muted"><?=e($mhs['nim'].' · '.$mhs['prodi'])?></p></div><div class="card"><div class="stat-label">IPK Kumulatif</div><div class="kpi"><?=number_format($ipk,2)?></div><small class="muted"><?=$earned?> SKS telah dinilai</small></div></div>
<?php if(!$groups):?><div class="card empty-state" style="margin-top:18px">Belum ada nilai akademik.</div><?php endif;?>
<?php foreach($groups as $group):$ips=calculate_gpa($group['rows']);$sks=array_sum(array_map(fn($x)=>(int)$x['sks'],$group['rows']));?><div class="card" style="margin-top:18px"><div class="section-header"><div><h2><?=e($group['period'])?></h2><small class="muted"><?=$sks?> SKS diambil</small></div><span class="badge badge-primary">IPS <?=number_format($ips,2)?></span></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai Angka</th><th>Huruf</th><th>Bobot</th><th>Mutu</th></tr></thead><tbody><?php foreach($group['rows'] as $r):?><tr><td><strong><?=e($r['kode_mk'])?></strong></td><td><?=e($r['nama_mk'])?></td><td><?=e($r['sks'])?></td><td><?=e($r['nilai_angka']??'-')?></td><td><span class="badge <?=$r['nilai_huruf']?'badge-success':''?>"><?=e($r['nilai_huruf']??'-')?></span></td><td><?=e($r['bobot']??'-')?></td><td><?= $r['bobot']!==null?number_format((float)$r['bobot']*(int)$r['sks'],2):'-' ?></td></tr><?php endforeach;?></tbody></table></div></div><?php endforeach;?>
<?php require dirname(__DIR__).'/includes/footer.php';?>
