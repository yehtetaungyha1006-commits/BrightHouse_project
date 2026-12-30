<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$id = (int)($_POST['id'] ?? 0);
if (!is_admin() && $id !== (int)$_SESSION['member_id']) {
    flash_error('คุณสามารถแก้ไขข้อมูลของตัวเองได้เท่านั้น');
    redirect('member_detail.php?id=' . (int)$_SESSION['member_id']);
}

$stmt = $pdo->prepare('SELECT * FROM members WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$member = $stmt->fetch();
if (!$member) {
    flash_error('ไม่พบข้อมูลสมาชิก');
    redirect('members.php');
}

$username = trim((string)($_POST['username'] ?? ''));
$fullName = trim((string)($_POST['full_name'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$phone    = trim((string)($_POST['phone'] ?? ''));
$address  = trim((string)($_POST['address'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$role     = is_admin() ? (($_POST['role'] ?? '') === 'admin' ? 'admin' : 'member') : $member['role'];

if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username) || $fullName === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
    flash_error('กรุณากรอกข้อมูลให้ถูกต้องครบถ้วน');
    redirect('member_form_edit.php?id=' . $id);
}
if ($password !== '' && strlen($password) < 6) {
    flash_error('รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร');
    redirect('member_form_edit.php?id=' . $id);
}

// ตรวจสอบ username / email ซ้ำ (ไม่นับตัวเอง) — ตามแนวทาง editedata.php ตรวจก่อน update
$stmt = $pdo->prepare('SELECT id FROM members WHERE (username = :username OR email = :email) AND id <> :id LIMIT 1');
$stmt->execute(['username' => $username, 'email' => $email, 'id' => $id]);
if ($stmt->fetch()) {
    flash_error('ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้งานโดยสมาชิกคนอื่น');
    redirect('member_form_edit.php?id=' . $id);
}

$passwordHash = $member['password_hash'];
if ($password !== '') {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
}

try {
    $stmt = $pdo->prepare(
        'UPDATE members
         SET username = :username, full_name = :full_name, email = :email,
             phone = :phone, address = :address, role = :role, password_hash = :password_hash
         WHERE id = :id'
    );
    $stmt->execute([
        'username'      => $username,
        'full_name'     => $fullName,
        'email'         => $email,
        'phone'         => $phone,
        'address'       => $address,
        'role'          => $role,
        'password_hash' => $passwordHash,
        'id'            => $id,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถบันทึกการแก้ไขได้ กรุณาลองใหม่อีกครั้ง');
    redirect('member_form_edit.php?id=' . $id);
}

// ถ้าแก้ไขข้อมูลตัวเอง ให้อัปเดต session ด้วย
if ($id === (int)$_SESSION['member_id']) {
    $_SESSION['member_name'] = $fullName;
    $_SESSION['member_role'] = $role;
    $_SESSION['member_username'] = $username;
}

flash_success('บันทึกการแก้ไขข้อมูลสมาชิกเรียบร้อยแล้ว');
redirect('member_detail.php?id=' . $id);
