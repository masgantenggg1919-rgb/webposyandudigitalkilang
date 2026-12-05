<?php
require_once 'config.php';
if(user()) go('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    $name=trim($_POST['name']??'');
    $username=trim($_POST['username']??'');
    $password=$_POST['password']??'';
    $confirm=$_POST['confirm_password']??'';
    $phone=trim($_POST['phone']??'');
    $address=trim($_POST['address']??'');
    $category=$_POST['category']??'';
    $participantName=trim($_POST['participant_name']??'');
    $nik=trim($_POST['nik']??'');
    $gender=$_POST['gender']??'';
    $birthDate=$_POST['birth_date']??'';
    $parentName=trim($_POST['parent_name']??'');
    $dusun=trim($_POST['dusun']??'');
    if($name===''||$username===''||$participantName===''||$address===''||!in_array($category,['balita','ibu_hamil','lansia'],true)||strlen($password)<8||$password!==$confirm){
        $error='Periksa kembali data. Kata sandi minimal 8 karakter dan kedua kata sandi harus sama.';
    } elseif($gender!==''&&!in_array($gender,['L','P'],true)){
        $error='Pilihan jenis kelamin tidak valid.';
    } else {
        try{
            $pdo->beginTransaction();
            $q=$pdo->prepare("INSERT INTO users(name,username,password,role,phone,address) VALUES(?,?,?,'masyarakat',?,?)");
            $q->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT),$phone,$address]);
            $userId=(int)$pdo->lastInsertId();
            $q=$pdo->prepare("INSERT INTO participants(user_id,category,nik,name,gender,birth_date,parent_name,phone,address,dusun) VALUES(?,?,?,?,?,?,?,?,?,?)");
            $q->execute([$userId,$category,$nik?:null,$participantName,$gender?:null,$birthDate?:null,$parentName?:null,$phone,$address,$dusun?:null]);
            $pdo->commit();
            flash('success','Pendaftaran berhasil. Silakan masuk menggunakan username dan kata sandi yang dibuat.');
            go('login.php');
        }catch(PDOException $e){
            if($pdo->inTransaction())$pdo->rollBack();
            $error=$e->getCode()==='23000'?'Username sudah digunakan. Silakan pilih username lain.':'Pendaftaran belum berhasil. Periksa data lalu coba kembali.';
        }
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Daftar Akun · <?=APP_NAME?></title><link rel="stylesheet" href="assets/style.css"></head><body class="login-page"><div class="login-side"><a class="brand brand-white" href="index.php">✚ POSYANDU DIGITAL</a><div><span class="eyebrow">PENDAFTARAN MASYARAKAT</span><h1>Daftar untuk<br><em>layanan Posyandu.</em></h1><p>Buat akun masyarakat untuk melihat jadwal, pengumuman, dan catatan Posyandu yang terhubung dengan data peserta.</p></div><small>Data pendaftaran akan tercatat dalam sistem Posyandu.</small></div><div class="login-main"><form class="login-box" method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><div class="brand-mark">✚</div><span class="eyebrow">BUAT AKUN BARU</span><h2>Registrasi warga</h2><p class="muted">Isi data akun dan data peserta Posyandu.</p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<label>Nama lengkap pendaftar</label><input name="name" required maxlength="120" value="<?=e($_POST['name']??'')?>" autocomplete="name">
<label>Username</label><input name="username" required maxlength="60" value="<?=e($_POST['username']??'')?>" autocomplete="username">
<label>Kata sandi (minimal 8 karakter)</label><input type="password" name="password" required minlength="8" autocomplete="new-password">
<label>Ulangi kata sandi</label><input type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
<label>Nomor HP</label><input name="phone" maxlength="25" value="<?=e($_POST['phone']??'')?>" autocomplete="tel">
<label>Alamat</label><input name="address" required value="<?=e($_POST['address']??'')?>" autocomplete="street-address">
<label>Dusun</label><input name="dusun" value="<?=e($_POST['dusun']??'')?>">
<hr style="width:100%;border:0;border-top:1px solid var(--line);margin:18px 0 5px"><span class="eyebrow">DATA PESERTA POSYANDU</span>
<label>Jenis peserta</label><select name="category" required style="padding:13px;border:1px solid var(--line);border-radius:8px;background:white"><option value="">Pilih kategori</option><?php foreach(['balita'=>'Balita','ibu_hamil'=>'Ibu hamil','lansia'=>'Lansia'] as $v=>$label):?><option value="<?=$v?>" <?=($_POST['category']??'')===$v?'selected':''?>><?=$label?></option><?php endforeach;?></select>
<label>Nama peserta</label><input name="participant_name" required maxlength="120" value="<?=e($_POST['participant_name']??'')?>">
<label>NIK (opsional)</label><input name="nik" maxlength="20" value="<?=e($_POST['nik']??'')?>" inputmode="numeric">
<label>Jenis kelamin</label><select name="gender" style="padding:13px;border:1px solid var(--line);border-radius:8px;background:white"><option value="">Pilih jika diketahui</option><option value="L" <?=($_POST['gender']??'')==='L'?'selected':''?>>Laki-laki</option><option value="P" <?=($_POST['gender']??'')==='P'?'selected':''?>>Perempuan</option></select>
<label>Tanggal lahir</label><input type="date" name="birth_date" value="<?=e($_POST['birth_date']??'')?>">
<label>Nama orang tua/wali (khusus balita)</label><input name="parent_name" value="<?=e($_POST['parent_name']??'')?>">
<small class="muted">Pendaftaran membuat satu akun masyarakat dan satu data peserta yang langsung terhubung. Pastikan data benar; kader dapat membantu memperbaikinya.</small>
<button class="btn btn-primary btn-block" style="margin-top:18px">Daftar Sekarang</button><a class="back-link" href="login.php">Sudah punya akun? Masuk</a><a class="back-link" href="index.php" style="margin-top:0">← Kembali ke halaman utama</a></form></div></body></html>
