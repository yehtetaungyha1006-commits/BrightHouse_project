<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    flash_error('ไม่พบข้อมูลการจองที่ต้องการลบ');
    redirect('bookings.php');
}
if (!is_admin() && (int)$booking['member_id'] !== (int)$_SESSION['member_id']) {
    flash_error('คุณสามารถลบการจองของตัวเองได้เท่านั้น');
    redirect('bookings.php');
}

try {
    $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = :id');
    $stmt->execute(['id' => $id]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถลบการจองได้ กรุณาลองใหม่อีกครั้ง');
    redirect('bookings.php');
}

flash_success('ลบการจอง ' . $booking['booking_code'] . ' เรียบร้อยแล้ว');
redirect('bookings.php');
