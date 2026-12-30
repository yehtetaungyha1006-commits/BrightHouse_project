<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, room_code, name FROM hotel_info WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$room = $stmt->fetch();

if (!$room) {
    flash_error('ไม่พบห้องพักที่ต้องการลบ');
    redirect('hotels.php');
}

// ตรวจสอบว่ามีการจองห้องนี้อยู่หรือไม่ (FOREIGN KEY ON DELETE RESTRICT)
$stmt = $pdo->prepare('SELECT COUNT(*) FROM bookings WHERE room_id = :id');
$stmt->execute(['id' => $id]);
if ((int)$stmt->fetchColumn() > 0) {
    flash_error('ไม่สามารถลบห้องพัก ' . $room['name'] . ' ได้ เนื่องจากมีการจองห้องนี้อยู่');
    redirect('hotels.php');
}

try {
    $stmt = $pdo->prepare('DELETE FROM hotel_info WHERE id = :id');
    $stmt->execute(['id' => $id]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถลบห้องพักได้ กรุณาลองใหม่อีกครั้ง');
    redirect('hotels.php');
}

flash_success('ลบห้องพัก ' . $room['name'] . ' เรียบร้อยแล้ว');
redirect('hotels.php');
