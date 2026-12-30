<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('member_form_add.php');
}

$username = trim((string)($_POST['username'] ?? ''));
$fullName = trim((string)($_POST['full_name'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$phone    = trim((string)($_POST['phone'] ?? ''));
$address  = trim((string)($_POST['address'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$role     = ($_POST['role'] ?? 'member') === 'admin' ? 'admin' : 'member';

if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username) || $fullName === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || strlen($password) < 6) {
    flash_error('กรุณากรอกข้อมูลให้ครบถ้วน (รหัสผ่านอย่างน้อย 6 ตัวอักษร)');
    redirect('member_form_add.php');
}

$stmt = $pdo->prepare('SELECT id FROM members WHERE username = :username OR email = :email LIMIT 1');
$stmt->execute(['username' => $username, 'email' => $email]);
if ($stmt->fetch()) {
    flash_error('ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้งานแล้ว');
    redirect('member_form_add.php');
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
        'role'          => $role,
        'address'       => $address,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถเพิ่มสมาชิกได้ กรุณาลองใหม่อีกครั้ง');
    redirect('member_form_add.php');
}

flash_success('เพิ่มสมาชิก ' . $username . ' เรียบร้อยแล้ว');
redirect('members.php');
