<?php
require_once 'config.php';
require_roles(['admin','kader']);
$page_title = 'Pemeriksaan';
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? 'create';

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $q = $pdo->prepare("DELETE FROM examinations WHERE id=?");
        $q->execute([$id]);
        if ($q->rowCount()) {
            log_activity($pdo, 'Menghapus catatan pemeriksaan ID '.$id);
            flash('success', 'Catatan pemeriksaan berhasil dihapus.');
        } else {
            flash('danger', 'Catatan pemeriksaan tidak ditemukan.');
        }
        go('examinations.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    $pid = (int)($_POST['participant_id'] ?? 0);
    $check = $pdo->prepare("SELECT id FROM participants WHERE id=?");
    $check->execute([$pid]);
    if (!$check->fetch()) {
        flash('danger', 'Peserta tidak ditemukan.');
        go('examinations.php');
    }

    $examDate = $_POST['exam_date'] ?? '';
    if ($examDate === '') {
        flash('danger', 'Tanggal pemeriksaan wajib diisi.');
        go('examinations.php');
    }
    $values = [
        $pid,
        $examDate,
        ($_POST['weight'] ?? '') !== '' ? $_POST['weight'] : null,
        ($_POST['height'] ?? '') !== '' ? $_POST['height'] : null,
        ($_POST['head_circumference'] ?? '') !== '' ? $_POST['head_circumference'] : null,
        trim($_POST['blood_pressure'] ?? ''),
        ($_POST['temperature'] ?? '') !== '' ? $_POST['temperature'] : null,
        trim($_POST['notes'] ?? '')
    ];

    if ($action === 'update') {
        $q = $pdo->prepare("UPDATE examinations SET participant_id=?,exam_date=?,weight=?,height=?,head_circumference=?,blood_pressure=?,temperature=?,notes=? WHERE id=?");
        $q->execute([...$values, $id]);
        log_activity($pdo, 'Memperbarui catatan pemeriksaan ID '.$id);
        flash('success', 'Catatan pemeriksaan berhasil diperbarui.');
    } else {
        $q = $pdo->prepare("INSERT INTO examinations(participant_id,exam_date,weight,height,head_circumference,blood_pressure,temperature,notes,recorded_by) VALUES(?,?,?,?,?,?,?,?,?)");
        $q->execute([...$values, user()['id']]);
        log_activity($pdo, 'Mencatat pemeriksaan peserta ID '.$pid);
        flash('success', 'Hasil pemeriksaan berhasil dicatat.');
    }
    go('examinations.php');
}

if (isset($_GET['edit'])) {
    $q = $pdo->prepare("SELECT * FROM examinations WHERE id=?");
    $q->execute([(int)$_GET['edit']]);
    $editing = $q->fetch();
    if (!$editing) {
        flash('danger', 'Catatan pemeriksaan tidak ditemukan.');
        go('examinations.php');
    }
}

$people = $pdo->query("SELECT id,name,category FROM participants ORDER BY name")->fetchAll();
$rows = $pdo->query("SELECT e.*,p.name,p.category FROM examinations e JOIN participants p ON p.id=e.participant_id ORDER BY e.exam_date DESC,e.id DESC LIMIT 100")->fetchAll();
require 'partials/header.php';
?>
<div class="page-heading"><div><span class="eyebrow">CATATAN KESEHATAN</span><h1>Pemeriksaan Peserta</h1><p>Catat hasil pengukuran dan pemantauan peserta Posyandu.</p></div></div>
<div class="panel form-panel"><div class="panel-head"><div><span class="eyebrow"><?= $editing ? 'PERBARUI CATATAN' : 'CATATAN KESEHATAN' ?></span><h2><?= $editing ? 'Edit pemeriksaan' : 'Input pemeriksaan baru' ?></h2><p><?= $editing ? 'Ubah data pemeriksaan lalu simpan perubahan.' : 'Isi hanya parameter yang diukur pada kunjungan ini.' ?></p></div></div>
<form method="post" class="form-grid">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
<?php if ($editing): ?><input type="hidden" name="id" value="<?=(int)$editing['id']?>"><?php endif; ?>
<label class="span-2">Peserta<select name="participant_id" required><option value="">Pilih peserta</option><?php foreach($people as $p):?><option value="<?=$p['id']?>" <?=((int)($editing['participant_id'] ?? 0)===(int)$p['id'])?'selected':''?>><?=e($p['name'])?> — <?=e(ucwords(str_replace('_',' ',$p['category'])))?></option><?php endforeach;?></select></label>
<label>Tanggal pemeriksaan<input type="date" name="exam_date" value="<?=e($editing['exam_date'] ?? date('Y-m-d'))?>" required></label>
<label>Berat badan (kg)<input type="number" step=".01" min="0" name="weight" value="<?=e($editing['weight'] ?? '')?>"></label>
<label>Tinggi / panjang badan (cm)<input type="number" step=".01" min="0" name="height" value="<?=e($editing['height'] ?? '')?>"></label>
<label>Lingkar kepala (cm)<input type="number" step=".01" min="0" name="head_circumference" value="<?=e($editing['head_circumference'] ?? '')?>"></label>
<label>Tekanan darah<input name="blood_pressure" placeholder="Contoh: 120/80" value="<?=e($editing['blood_pressure'] ?? '')?>"></label>
<label>Suhu tubuh (°C)<input type="number" step=".1" min="30" max="45" name="temperature" value="<?=e($editing['temperature'] ?? '')?>"></label>
<label class="span-2">Catatan petugas<textarea name="notes" rows="2"><?=e($editing['notes'] ?? '')?></textarea></label>
<div class="span-2 form-actions"><button class="btn btn-primary" type="submit"><?= $editing ? '✓ Simpan perubahan' : 'Simpan pemeriksaan' ?></button><?php if ($editing): ?><a class="btn btn-outline" href="examinations.php">Batal</a><?php endif; ?></div>
</form></div>
<section class="panel"><div class="panel-head"><div><h2>Riwayat pemeriksaan</h2><p>Maksimal 100 catatan terbaru.</p></div></div><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Peserta</th><th>Kategori</th><th>BB (kg)</th><th>TB (cm)</th><th>TD</th><th>Catatan</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=fmt_date($r['exam_date'])?></td><td><b><?=e($r['name'])?></b></td><td><?=e(ucwords(str_replace('_',' ',$r['category'])))?></td><td><?=e($r['weight']??'-')?></td><td><?=e($r['height']??'-')?></td><td><?=e($r['blood_pressure']?:'-')?></td><td><?=e($r['notes']?:'-')?></td><td><div class="announcement-actions"><a class="btn btn-edit" href="examinations.php?edit=<?=(int)$r['id']?>">✎ EDIT</a><form method="post" onsubmit="return confirm('Yakin ingin menghapus catatan pemeriksaan ini? Tindakan ini tidak dapat dibatalkan.');"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn btn-delete" type="submit">⌫ HAPUS</button></form></div></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="8" class="empty">Belum ada catatan pemeriksaan.</td></tr><?php endif;?></tbody></table></div></section>
<?php require 'partials/footer.php'; ?>
