<?php
require_once 'config.php';
require_login();
$page_title = 'Jadwal Posyandu';
$currentRole = strtolower(trim((string)(user()['role'] ?? '')));
$isManager = in_array($currentRole, ['admin', 'kader'], true);
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    require_roles(['admin','kader']);
    $action = $_POST['action'] ?? 'create';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        if ($id < 1) { flash('danger', 'Jadwal tidak valid.'); go('schedules.php'); }
        $q = $pdo->prepare('SELECT title FROM schedules WHERE id = ?');
        $q->execute([$id]);
        $old = $q->fetch();
        if (!$old) { flash('danger', 'Jadwal tidak ditemukan.'); go('schedules.php'); }
        $q = $pdo->prepare('DELETE FROM schedules WHERE id = ?');
        $q->execute([$id]);
        log_activity($pdo, 'Menghapus jadwal: '.$old['title']);
        flash('success', 'Jadwal berhasil dihapus.');
        go('schedules.php');
    }

    $title = trim($_POST['title'] ?? '');
    $eventDate = $_POST['event_date'] ?? '';
    $eventTime = trim($_POST['event_time'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $dateValid = DateTime::createFromFormat('Y-m-d', $eventDate);
    if ($title === '' || !$dateValid || $dateValid->format('Y-m-d') !== $eventDate) {
        flash('danger', 'Nama kegiatan dan tanggal yang valid wajib diisi.');
        go($action === 'update' && $id ? 'schedules.php?edit='.$id : 'schedules.php');
    }

    if ($action === 'update' && $id > 0) {
        $q = $pdo->prepare('UPDATE schedules SET title=?, event_date=?, event_time=?, location=?, description=? WHERE id=?');
        $q->execute([$title, $eventDate, $eventTime !== '' ? $eventTime : null, $location, $description, $id]);
        log_activity($pdo, 'Mengubah jadwal: '.$title);
        flash('success', 'Perubahan jadwal berhasil disimpan.');
    } else {
        $q = $pdo->prepare('INSERT INTO schedules(title,event_date,event_time,location,description,created_by) VALUES(?,?,?,?,?,?)');
        $q->execute([$title, $eventDate, $eventTime !== '' ? $eventTime : null, $location, $description, user()['id']]);
        log_activity($pdo, 'Menambahkan jadwal: '.$title);
        flash('success', 'Jadwal berhasil ditambahkan.');
    }
    go('schedules.php');
}

if ($editId > 0 && $isManager) {
    $q = $pdo->prepare('SELECT * FROM schedules WHERE id = ?');
    $q->execute([$editId]);
    $editing = $q->fetch();
    if (!$editing) { flash('danger', 'Jadwal yang ingin diedit tidak ditemukan.'); go('schedules.php'); }
}
$rows = $pdo->query("SELECT s.*,u.name creator FROM schedules s LEFT JOIN users u ON u.id=s.created_by ORDER BY s.event_date DESC, s.event_time DESC, s.id DESC")->fetchAll();
$upcoming = $pdo->query("SELECT * FROM schedules WHERE event_date >= CURDATE() ORDER BY event_date ASC, event_time ASC LIMIT 1")->fetch();
require 'partials/header.php';
?>
<div class="page-heading">
  <div><span class="eyebrow">AGENDA KEGIATAN</span><h1>Jadwal Posyandu</h1><p>Kelola agenda dan informasikan waktu kegiatan kepada masyarakat.</p></div>
  <div class="today">▦ <?=e(date('d F Y'))?></div>
</div>
<?php if ($upcoming): ?>
<section class="schedule-highlight">
  <div class="schedule-highlight-icon">▣</div>
  <div class="schedule-highlight-copy"><span class="eyebrow">AGENDA BERIKUTNYA</span><h2><?=e($upcoming['title'])?></h2><p><?=e(fmt_date($upcoming['event_date']))?><?=!empty($upcoming['event_time'])?' · '.e(substr($upcoming['event_time'],0,5)) : ''?><?=!empty($upcoming['location'])?' · '.e($upcoming['location']):''?></p></div>
  <div class="schedule-highlight-badge">Jadwal mendatang</div>
</section>
<?php endif; ?>
<?php if (!$isManager): ?>
<div class="alert alert-info">Fitur tambah, edit, dan hapus jadwal hanya tersedia untuk akun <b>Admin</b> atau <b>Kader</b>. Saat ini Anda masuk sebagai <b><?=e(ucfirst($currentRole ?: 'pengguna'))?></b>. Silakan keluar, lalu masuk menggunakan akun Admin atau Kader.</div>
<?php endif; ?>
<?php if ($isManager): ?>
<div class="panel form-panel schedule-form-panel">
  <div class="panel-head"><div><span class="eyebrow"><?= $editing ? 'PERBARUI AGENDA' : 'KELOLA AGENDA' ?></span><h2><?= $editing ? 'Edit jadwal kegiatan' : 'Tambah jadwal kegiatan' ?></h2><p><?= $editing ? 'Ubah informasi kegiatan lalu simpan perubahan.' : 'Buat jadwal agar dapat dilihat oleh kader dan masyarakat.' ?></p></div><span class="panel-head-icon">＋</span></div>
  <form method="post" class="form-grid">
    <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$editing['id'] ?>"><?php endif; ?>
    <label class="span-2">Nama kegiatan<input name="title" required maxlength="160" value="<?=e($editing['title'] ?? '')?>" placeholder="Contoh: Posyandu Melati - Penimbangan Balita"></label>
    <label>Tanggal kegiatan<input type="date" name="event_date" required value="<?=e($editing['event_date'] ?? '')?>"></label>
    <label>Waktu kegiatan<input type="time" name="event_time" value="<?=e(isset($editing['event_time']) ? substr((string)$editing['event_time'],0,5) : '')?>"></label>
    <label class="span-2">Lokasi<input name="location" maxlength="180" value="<?=e($editing['location'] ?? '')?>" placeholder="Contoh: Posyandu Dusun Kilang"></label>
    <label class="span-2">Keterangan<textarea name="description" rows="3" placeholder="Informasi tambahan untuk peserta"><?=e($editing['description'] ?? '')?></textarea></label>
    <div class="span-2 form-actions"><button class="btn btn-primary" type="submit"><?= $editing ? '✓ Simpan perubahan' : '＋ Terbitkan jadwal' ?></button><?php if ($editing): ?><a class="btn btn-outline" href="schedules.php">Batal</a><?php endif; ?></div>
  </form>
</div>
<?php endif; ?>
<section class="panel">
  <div class="panel-head"><div><span class="eyebrow">DAFTAR AGENDA</span><h2>Semua jadwal kegiatan</h2><p><?=count($rows)?> agenda tercatat dalam sistem.</p></div><span class="count-pill"><?=count($rows)?> Jadwal</span></div>
  <div class="table-wrap"><table><thead><tr><th>KEGIATAN</th><th>TANGGAL</th><th>WAKTU</th><th>LOKASI</th><th>KETERANGAN</th><?php if($isManager):?><th style="min-width:170px">AKSI JADWAL</th><?php endif;?></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
  <tr><td><b><?=e($r['title'])?></b><small><?=!empty($r['creator'])?'Dibuat oleh '.e($r['creator']):'Agenda Posyandu'?></small></td><td><?=e(fmt_date($r['event_date']))?></td><td><?=e(substr((string)$r['event_time'],0,5) ?: '-')?></td><td><?=e($r['location'] ?: '-')?></td><td><?=e($r['description'] ?: '-')?></td>
  <?php if($isManager): ?><td><div class="schedule-actions"><a class="btn btn-edit" href="schedules.php?edit=<?=(int)$r['id']?>">✎ EDIT</a><form method="post" onsubmit="return confirm('Yakin ingin menghapus jadwal ini? Tindakan ini tidak dapat dibatalkan.');"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn btn-delete" type="submit">⌫ HAPUS</button></form></div></td><?php endif; ?></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="<?= $isManager ? 6 : 5 ?>" class="empty">Belum ada jadwal Posyandu.<?= $isManager ? ' Tambahkan agenda pertama melalui formulir di atas.' : '' ?></td></tr><?php endif; ?>
  </tbody></table></div>
</section>
<?php require 'partials/footer.php'; ?>
