<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('bookings.php');
}

$id = (int)($_POST['id'] ?? 0);
$status = (string)($_POST['status'] ?? '');
$allowed = ['pending', 'confirmed', 'checked_in', 'completed', 'cancelled'];

if (!in_array($status, $allowed, true)) {
    flash_error('สถานะการจองไม่ถูกต้อง');
    redirect('bookings.php');
}

$stmt = $pdo->prepare('SELECT id FROM bookings WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
if (!$stmt->fetch()) {
    flash_error('ไม่พบข้อมูลการจอง');
    redirect('bookings.php');
}

try {
    $stmt = $pdo->prepare('UPDATE bookings SET status = :status WHERE id = :id');
    $stmt->execute(['status' => $status, 'id' => $id]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถอัปเดตสถานะได้ กรุณาลองใหม่อีกครั้ง');
    redirect('booking_detail.php?id=' . $id);
}

flash_success('อัปเดตสถานะการจองเรียบร้อยแล้ว');
redirect('booking_detail.php?id=' . $id);
