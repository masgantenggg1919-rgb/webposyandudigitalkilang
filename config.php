<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Makassar');

define('APP_NAME', 'POSYANDU DIGITAL');
define('BASE_URL', '/posyandu_digital'); // Ubah jika nama folder berbeda.
define('DB_HOST', 'localhost');
define('DB_NAME', 'posyandu_digital');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database posyandu_digital sudah diimpor dari database.sql.');
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $page=''): string { return BASE_URL.'/'.ltrim($page,'/'); }
function go(string $page): never { header('Location: '.url($page)); exit; }
function flash(string $type,string $message): void { $_SESSION['flash']=['type'=>$type,'message'=>$message]; }
function csrf_token(): string {
    if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if(!user()) go('login.php'); }
function require_roles(array $roles): void {
    require_login();
    if(!in_array(user()['role'],$roles,true)){ http_response_code(403); exit('Akses ditolak.'); }
}
function log_activity(PDO $pdo,string $activity): void {
    if(user()) {
        $s=$pdo->prepare("INSERT INTO activity_logs(user_id,activity) VALUES(?,?)");
        $s->execute([user()['id'],$activity]);
    }
}
function fmt_date($d): string { return $d ? date('d-m-Y',strtotime($d)) : '-'; }
