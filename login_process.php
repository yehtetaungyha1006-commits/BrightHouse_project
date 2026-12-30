<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    flash_error('กรุณากรอกชื่อผู้ใช้และรหัสผ่าน');
    redirect('login.php');
}

// ค้นหาสมาชิกด้วย prepared statement (ตามรูปแบบไฟล์ 03_read_one.php)
$stmt = $pdo->prepare('SELECT * FROM members WHERE username = :username LIMIT 1');
$stmt->execute(['username' => $username]);
$member = $stmt->fetch();

if (!$member || !password_verify($password, $member['password_hash'])) {
    flash_error('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');
    redirect('login.php');
}

// เริ่ม session ใหม่แล้วเก็บข้อมูลผู้ใช้ (ตามรูปแบบ session1.php)
session_regenerate_id(true);
$_SESSION['member_id']   = (int)$member['id'];
$_SESSION['member_name'] = $member['full_name'];
$_SESSION['member_role'] = $member['role'];
$_SESSION['member_username'] = $member['username'];
unset($_SESSION['login_next']);

$next = (string)($_POST['next'] ?? 'index.php');
// ป้องกัน redirect ไปเว็บภายนอก
if ($next === '' || preg_match('#^(https?:)?//#i', $next) || preg_match('/[\r\n]/', $next)) {
    $next = 'index.php';
}

flash_success('เข้าสู่ระบบสำเร็จ ยินดีต้อนรับ ' . $member['full_name']);
redirect($next);
