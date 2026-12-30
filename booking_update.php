<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('bookings.php');
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    flash_error('ไม่พบข้อมูลการจอง');
    redirect('bookings.php');
}
if (!is_admin() && (int)$booking['member_id'] !== (int)$_SESSION['member_id']) {
    flash_error('คุณสามารถแก้ไขการจองของตัวเองได้เท่านั้น');
    redirect('bookings.php');
}
if (!is_admin() && !in_array($booking['status'], ['pending', 'confirmed'], true)) {
    flash_error('ไม่สามารถแก้ไขการจองที่เสร็จสิ้นหรือยกเลิกแล้ว');
    redirect('booking_detail.php?id=' . $id);
}

$memberId    = is_admin() ? (int)($_POST['member_id'] ?? 0) : (int)$booking['member_id'];
$roomId      = (int)($_POST['room_id'] ?? 0);
$checkIn     = trim((string)($_POST['check_in'] ?? ''));
$checkOut    = trim((string)($_POST['check_out'] ?? ''));
$guests      = (int)($_POST['guests'] ?? 0);
$roomsBooked = (int)($_POST['rooms_booked'] ?? 0);
$note        = trim((string)($_POST['note'] ?? ''));

$errors = [];

$stmt = $pdo->prepare('SELECT id FROM members WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $memberId]);
if (!$stmt->fetch()) {
    $errors[] = 'ไม่พบข้อมูลสมาชิก';
}

$stmt = $pdo->prepare('SELECT * FROM hotel_info WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $roomId]);
$room = $stmt->fetch();
if (!$room) {
    $errors[] = 'ไม่พบข้อมูลห้องพักที่เลือก';
}

// แก้ไขการจองเดิม: อนุญาตให้วันที่ผ่านมาแล้วได้ (ไม่ตรวจวันที่วันนี้)
$dateError = validate_booking_dates($checkIn, $checkOut, false);
if ($dateError !== '') {
    $errors[] = $dateError;
}
if ($roomsBooked < 1) {
    $errors[] = 'จำนวนห้องต้องอย่างน้อย 1 ห้อง';
}
if ($guests < 1) {
    $errors[] = 'จำนวนผู้เข้าพักต้องอย่างน้อย 1 ท่าน';
}
if ($room && $guests > ((int)$room['capacity'] * max(1, $roomsBooked))) {
    $errors[] = 'จำนวนผู้เข้าพักเกินความจุของห้องที่เลือก';
}

if ($room && !$errors) {
    $available = available_rooms_for($pdo, $room, $checkIn, $checkOut, $id); // ไม่นับการจองตัวเอง
    if ($roomsBooked > $available) {
        $errors[] = 'ห้องพักว่างไม่พอในช่วงวันที่เลือก (ว่าง ' . $available . ' ห้อง)';
    }
}

if ($errors) {
    flash_error(implode(' ', $errors));
    redirect('booking_form_edit.php?id=' . $id);
}

$nights = nights_between($checkIn, $checkOut);
$totalPrice = $nights * (float)$room['price_per_night'] * $roomsBooked;

try {
    $stmt = $pdo->prepare(
        'UPDATE bookings
         SET member_id = :member_id, room_id = :room_id, check_in = :check_in, check_out = :check_out,
             guests = :guests, rooms_booked = :rooms_booked, nights = :nights,
             total_price = :total_price, note = :note
         WHERE id = :id'
    );
    $stmt->execute([
        'member_id' => $memberId,
        'room_id' => $roomId,
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guests' => $guests,
        'rooms_booked' => $roomsBooked,
        'nights' => $nights,
        'total_price' => $totalPrice,
        'note' => $note,
        'id' => $id,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถบันทึกการแก้ไขได้ กรุณาลองใหม่อีกครั้ง');
    redirect('booking_form_edit.php?id=' . $id);
}

flash_success('บันทึกการแก้ไขการจองเรียบร้อยแล้ว');
redirect('booking_detail.php?id=' . $id);
