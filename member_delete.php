<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    flash_error('ไม่พบสมาชิกที่ต้องการลบ');
    redirect('members.php');
}
if ($id === (int)$_SESSION['member_id']) {
    flash_error('ไม่สามารถลบบัญชีของตัวเองได้');
    redirect('members.php');
}

$stmt = $pdo->prepare('SELECT id, username, full_name FROM members WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$member = $stmt->fetch();
if (!$member) {
    flash_error('ไม่พบสมาชิกที่ต้องการลบ');
    redirect('members.php');
}

try {
    // ฐานข้อมูลตั้ง FOREIGN KEY ON DELETE CASCADE ให้ bookings
    $stmt = $pdo->prepare('DELETE FROM members WHERE id = :id');
    $stmt->execute(['id' => $id]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถลบสมาชิกได้ กรุณาลองใหม่อีกครั้ง');
    redirect('members.php');
}

flash_success('ลบสมาชิก ' . $member['username'] . ' เรียบร้อยแล้ว');
redirect('members.php');
