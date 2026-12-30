<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('hotel_form_add.php');
}

$roomCode  = trim((string)($_POST['room_code'] ?? ''));
$name      = trim((string)($_POST['name'] ?? ''));
$roomType  = trim((string)($_POST['room_type'] ?? ''));
$price     = (float)($_POST['price_per_night'] ?? 0);
$capacity  = (int)($_POST['capacity'] ?? 0);
$available = (int)($_POST['available_rooms'] ?? 0);
$amenities = trim((string)($_POST['amenities'] ?? ''));
$desc      = trim((string)($_POST['description'] ?? ''));
$imageUrl  = trim((string)($_POST['image_url'] ?? ''));

if ($roomCode === '' || $name === '' || $roomType === '' || $price <= 0 || $capacity < 1 || $available < 0) {
    flash_error('กรุณากรอกข้อมูลให้ถูกต้องครบถ้วน (ราคามากกว่า 0 และจำนวนห้องไม่ติดลบ)');
    redirect('hotel_form_add.php');
}

$stmt = $pdo->prepare('SELECT id FROM hotel_info WHERE room_code = :room_code LIMIT 1');
$stmt->execute(['room_code' => $roomCode]);
if ($stmt->fetch()) {
    flash_error('รหัสห้อง ' . $roomCode . ' นี้มีอยู่แล้ว');
    redirect('hotel_form_add.php');
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO hotel_info (room_code, name, room_type, price_per_night, capacity, available_rooms, amenities, description, image_url)
         VALUES (:room_code, :name, :room_type, :price_per_night, :capacity, :available_rooms, :amenities, :description, :image_url)'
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
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถเพิ่มห้องพักได้ กรุณาลองใหม่อีกครั้ง');
    redirect('hotel_form_add.php');
}

flash_success('เพิ่มห้องพัก ' . $name . ' เรียบร้อยแล้ว');
redirect('hotels.php');
