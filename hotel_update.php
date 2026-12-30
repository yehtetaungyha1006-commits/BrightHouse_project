<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('hotels.php');
}

$id        = (int)($_POST['id'] ?? 0);
$roomCode  = trim((string)($_POST['room_code'] ?? ''));
$name      = trim((string)($_POST['name'] ?? ''));
$roomType  = trim((string)($_POST['room_type'] ?? ''));
$price     = (float)($_POST['price_per_night'] ?? 0);
$capacity  = (int)($_POST['capacity'] ?? 0);
$available = (int)($_POST['available_rooms'] ?? 0);
$amenities = trim((string)($_POST['amenities'] ?? ''));
$desc      = trim((string)($_POST['description'] ?? ''));
$imageUrl  = trim((string)($_POST['image_url'] ?? ''));

$stmt = $pdo->prepare('SELECT id FROM hotel_info WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
if (!$stmt->fetch()) {
    flash_error('ไม่พบข้อมูลห้องพัก');
    redirect('hotels.php');
}

if ($roomCode === '' || $name === '' || $roomType === '' || $price <= 0 || $capacity < 1 || $available < 0) {
    flash_error('กรุณากรอกข้อมูลให้ถูกต้องครบถ้วน');
    redirect('hotel_form_edit.php?id=' . $id);
}

$stmt = $pdo->prepare('SELECT id FROM hotel_info WHERE room_code = :room_code AND id <> :id LIMIT 1');
$stmt->execute(['room_code' => $roomCode, 'id' => $id]);
if ($stmt->fetch()) {
    flash_error('รหัสห้อง ' . $roomCode . ' ถูกใช้งานโดยห้องอื่นแล้ว');
    redirect('hotel_form_edit.php?id=' . $id);
}

try {
    $stmt = $pdo->prepare(
        'UPDATE hotel_info
         SET room_code = :room_code, name = :name, room_type = :room_type,
             price_per_night = :price_per_night, capacity = :capacity,
             available_rooms = :available_rooms, amenities = :amenities,
             description = :description, image_url = :image_url
         WHERE id = :id'
    );
    $stmt->execute([
        'room_code' => $roomCode,
        'name' => $name,
        'room_type' => $roomType,
        'price_per_night' => $price,
        'capacity' => $capacity,
        'available_rooms' => $available,
        'amenities' => $amenities,
        'description' => $desc,
        'image_url' => $imageUrl,
        'id' => $id,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถบันทึกการแก้ไขได้ กรุณาลองใหม่อีกครั้ง');
    redirect('hotel_form_edit.php?id=' . $id);
}

flash_success('บันทึกการแก้ไขห้องพักเรียบร้อยแล้ว');
redirect('hotel_detail.php?id=' . $id);
