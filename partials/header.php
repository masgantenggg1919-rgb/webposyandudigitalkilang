<?php $currentUser=user() ?? []; $role=$currentUser['role'] ?? 'masyarakat'; $displayName=$currentUser['name'] ?? ($currentUser['username'] ?? 'Pengguna'); $nav=[
['dashboard.php','▦','Dashboard',['admin','kader','masyarakat']],
['my_records.php','♡','Catatan Saya',['masyarakat']],
['participants.php','♧','Data Peserta',['admin','kader']],
['examinations.php','♡','Pemeriksaan',['admin','kader']],
['services.php','✚','Layanan & Imunisasi',['admin','kader']],
['schedules.php','▣','Jadwal Posyandu',['admin','kader','masyarakat']],
['attendance.php','✓','Kehadiran',['admin','kader']],
['announcements.php','▤','Pengumuman',['admin','kader','masyarakat']],
['reports.php','▥','Laporan',['admin','kader']],
['users.php','♙','Manajemen Akun',['admin']],
['profile.php','⚙','Profil Saya',['admin','kader','masyarakat']]
];?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($page_title??APP_NAME)?> · <?=APP_NAME?></title><link rel="stylesheet" href="assets/style.css"></head><body class="app-body"><div class="app-shell"><aside class="sidebar" id="sidebar"><a class="side-brand" href="dashboard.php"><span>✚</span><div>POSYANDU<small>DIGITAL</small></div></a><div class="side-label">MENU UTAMA</div><nav><?php foreach($nav as $n):if(in_array($role,$n[3],true)):?><a class="<?=basename($_SERVER['PHP_SELF'])===$n[0]?'active':''?>" href="<?=e($n[0])?>"><span><?=$n[1]?></span><?=$n[2]?></a><?php endif;endforeach;?></nav><div class="sidebar-bottom"><div class="secure-note"> <span>●</span> Sistem layanan desa</div><a href="logout.php" class="logout-link">↪ Keluar</a></div></aside><div class="main-area"><header class="app-topbar"><button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button><div class="top-title"><?=e($page_title??'Dashboard')?></div><div class="top-user"><div class="avatar"><?=e(strtoupper(substr($displayName,0,1)))?></div><div><b><?=e($displayName)?></b><small><?=e(ucfirst($role))?></small></div></div></header><main class="page-content"><?php if(!empty($_SESSION['flash'])){$f=$_SESSION['flash'];unset($_SESSION['flash']);?><div class="alert alert-<?=e($f['type'])?>"><?=e($f['message'])?></div><?php }?>
