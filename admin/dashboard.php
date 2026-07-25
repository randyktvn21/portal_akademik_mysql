<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_role('admin');

$counts = [];
foreach (['mahasiswa', 'dosen', 'mata_kuliah', 'pengampu'] as $table) {
    $counts[$table] = (int) db()->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
}
$active = active_academic_year();
$recent = db()->query("SELECT k.id, m.nim, m.nama, ta.nama AS tahun, ta.semester, k.tanggal, k.status,
    COALESCE(SUM(mk.sks),0) AS total_sks
    FROM krs k
    JOIN mahasiswa m ON m.id=k.mahasiswa_id
    JOIN tahun_akademik ta ON ta.id=k.tahun_akademik_id
    LEFT JOIN krs_detail kd ON kd.krs_id=k.id
    LEFT JOIN pengampu p ON p.id=kd.pengampu_id
    LEFT JOIN mata_kuliah mk ON mk.id=p.mata_kuliah_id
    GROUP BY k.id, m.nim, m.nama, ta.nama, ta.semester, k.tanggal, k.status
    ORDER BY k.id DESC LIMIT 6")->fetchAll();
$pageTitle = 'Dashboard Admin';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="card hero-card">
    <div class="section-header">
        <div><span class="eyebrow" style="color:#dce4ff">Periode Aktif</span><h2><?= $active ? e(academic_label($active)) : 'Belum ada tahun akademik aktif' ?></h2><p class="muted">Kelola seluruh data akademik dari panel administrator.</p></div>
        <a class="btn btn-secondary" href="<?= url('admin/tahun_akademik.php') ?>">Atur Periode</a>
    </div>
</div>
<div class="grid grid-4" style="margin-top:18px">
    <?php foreach ([['Mahasiswa',$counts['mahasiswa'],'♙'],['Dosen',$counts['dosen'],'♟'],['Mata Kuliah',$counts['mata_kuliah'],'▤'],['Kelas Pengampu',$counts['pengampu'],'⌘']] as $item): ?>
    <div class="card stat-card"><div><div class="stat-label"><?= e($item[0]) ?></div><div class="stat-value"><?= e($item[1]) ?></div><small class="muted">Data tersimpan</small></div><div class="stat-icon"><?= e($item[2]) ?></div></div>
    <?php endforeach; ?>
</div>
<div class="card" style="margin-top:18px">
    <div class="section-header"><h2>KRS Terbaru</h2><span class="badge badge-primary"><?= count($recent) ?> data</span></div>
    <div class="table-wrap"><table><thead><tr><th>NIM</th><th>Mahasiswa</th><th>Periode</th><th>SKS</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>
    <?php if (!$recent): ?><tr><td colspan="6" class="empty-state">Belum ada pengisian KRS.</td></tr><?php endif; ?>
    <?php foreach ($recent as $row): ?><tr><td><?= e($row['nim']) ?></td><td><?= e($row['nama']) ?></td><td><?= e($row['tahun'].' '.ucfirst($row['semester'])) ?></td><td><strong><?= e($row['total_sks']) ?></strong></td><td><?= e(date('d-m-Y', strtotime($row['tanggal']))) ?></td><td><span class="badge badge-success"><?= e(ucfirst($row['status'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
