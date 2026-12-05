<?php
require_once 'config.php';
require_login();
$page_title = 'Pengumuman';
$isManager = in_array(user()['role'], ['admin', 'kader'], true);
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    require_roles(['admin', 'kader']);
    $action = $_POST['action'] ?? 'create';

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $q = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
        $q->execute([$id]);
        flash('success', 'Pengumuman berhasil dihapus.');
        go('announcements.php');
    }

    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $publishedAt = $_POST['published_at'] ?? '';

    if ($title === '' || $body === '' || $publishedAt === '') {
        flash('danger', 'Judul, isi, dan tanggal publikasi wajib diisi.');
        go('announcements.php');
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $q = $pdo->prepare("UPDATE announcements SET title=?, body=?, published_at=? WHERE id=?");
        $q->execute([$title, $body, $publishedAt, $id]);
        flash('success', 'Pengumuman berhasil diperbarui.');
    } else {
        $q = $pdo->prepare("INSERT INTO announcements(title,body,published_at,created_by) VALUES(?,?,?,?)");
        $q->execute([$title, $body, $publishedAt, user()['id']]);
        flash('success', 'Pengumuman diterbitkan.');
    }
    go('announcements.php');
}

if ($isManager && isset($_GET['edit'])) {
    $q = $pdo->prepare("SELECT * FROM announcements WHERE id=?");
    $q->execute([(int)$_GET['edit']]);
    $editing = $q->fetch();
}
$rows = $pdo->query("SELECT a.*,u.name creator FROM announcements a LEFT JOIN users u ON u.id=a.created_by ORDER BY published_at DESC, a.id DESC")->fetchAll();
require 'partials/header.php';
?>
<div class="page-heading"><div><span class="eyebrow">INFORMASI PUBLIK</span><h1>Pengumuman</h1><p>Bagikan informasi penting kepada masyarakat.</p></div></div>

<?php if ($isManager): ?>
<div class="panel form-panel">
  <div class="panel-head"><div><span class="eyebrow"><?= $editing ? 'PERBARUI INFORMASI' : 'KELOLA INFORMASI' ?></span><h2><?= $editing ? 'Edit pengumuman' : 'Buat pengumuman' ?></h2><p><?= $editing ? 'Ubah informasi lalu simpan perubahan.' : 'Gunakan bahasa yang jelas dan mudah dipahami.' ?></p></div></div>
  <form method="post" class="form-grid">
    <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?=(int)$editing['id']?>"><?php endif; ?>
    <label class="span-2">Judul<input name="title" maxlength="180" required value="<?=e($editing['title'] ?? '')?>" placeholder="Contoh: Informasi Jadwal Posyandu"></label>
    <label>Tanggal publikasi<input type="date" name="published_at" value="<?=e($editing['published_at'] ?? date('Y-m-d'))?>" required></label>
    <label class="span-2">Isi pengumuman<textarea name="body" rows="4" required placeholder="Tuliskan informasi pengumuman..."><?=e($editing['body'] ?? '')?></textarea></label>
    <div class="span-2 form-actions"><button class="btn btn-primary" type="submit"><?= $editing ? '✓ Simpan perubahan' : '＋ Terbitkan' ?></button><?php if ($editing): ?><a class="btn btn-outline" href="announcements.php">Batal</a><?php endif; ?></div>
  </form>
</div>
<?php endif; ?>

<div class="news-list">
  <?php foreach ($rows as $r): ?>
  <article class="panel news-item">
    <small><?=e(fmt_date($r['published_at']))?><?=!empty($r['creator'])?' · Oleh '.e($r['creator']):''?></small>
    <h2><?=e($r['title'])?></h2>
    <p><?=nl2br(e($r['body']))?></p>
    <?php if ($isManager): ?>
    <div class="announcement-actions">
      <a class="btn btn-edit" href="announcements.php?edit=<?=(int)$r['id']?>">✎ EDIT</a>
      <form method="post" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini? Tindakan ini tidak dapat dibatalkan.');">
        <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?=(int)$r['id']?>">
        <button class="btn btn-delete" type="submit">⌫ HAPUS</button>
      </form>
    </div>
    <?php endif; ?>
  </article>
  <?php endforeach; ?>
  <?php if (!$rows): ?><div class="panel empty">Belum ada pengumuman.</div><?php endif; ?>
</div>
<?php require 'partials/footer.php'; ?>
