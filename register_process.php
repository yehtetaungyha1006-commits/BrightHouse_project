<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('register.php');
}

$username = trim((string)($_POST['username'] ?? ''));
$fullName = trim((string)($_POST['full_name'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$phone    = trim((string)($_POST['phone'] ?? ''));
$address  = trim((string)($_POST['address'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$confirm  = (string)($_POST['password_confirm'] ?? '');

// ตรวจสอบข้อมูล (ตามแนวทาง forminsert.php + insertdata.php)
if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    flash_error('ชื่อผู้ใช้ต้องเป็นตัวอักษรหรือตัวเลข 3-30 ตัว และใช้ได้เฉพาะ _ เท่านั้น');
    redirect('register.php');
}
if ($fullName === '' || mb_strlen($fullName) > 150) {
    flash_error('กรุณากรอกชื่อ-นามสกุล');
    redirect('register.php');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash_error('รูปแบบอีเมลไม่ถูกต้อง');
    redirect('register.php');
}
if ($phone === '' || mb_strlen($phone) > 30) {
    flash_error('กรุณากรอกเบอร์โทรศัพท์');
    redirect('register.php');
}
if (strlen($password) < 6) {
    flash_error('รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร');
    redirect('register.php');
}
if ($password !== $confirm) {
    flash_error('รหัสผ่านและการยืนยันรหัสผ่านไม่ตรงกัน');
    redirect('register.php');
}

// ตรวจสอบ username / email ซ้ำ
$stmt = $pdo->prepare('SELECT id FROM members WHERE username = :username OR email = :email LIMIT 1');
$stmt->execute(['username' => $username, 'email' => $email]);
if ($stmt->fetch()) {
    flash_error('ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้งานแล้ว');
    redirect('register.php');
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO members (username, full_name, email, phone, password_hash, role, address)
         VALUES (:username, :full_name, :email, :phone, :password_hash, :role, :address)'
    );
    $stmt->execute([
        'username'      => $username,
        'full_name'     => $fullName,
        'email'         => $email,
        'phone'         => $phone,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role'          => 'member',
        'address'       => $address,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถสมัครสมาชิกได้ กรุณาลองใหม่อีกครั้ง');
    redirect('register.php');
}

flash_success('สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ');
redirect('login.php');
