<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('booking_form_add.php');
}

$memberId   = is_admin() ? (int)($_POST['member_id'] ?? 0) : (int)$_SESSION['member_id'];
$roomId     = (int)($_POST['room_id'] ?? 0);
$checkIn    = trim((string)($_POST['check_in'] ?? ''));
$checkOut   = trim((string)($_POST['check_out'] ?? ''));
$guests     = (int)($_POST['guests'] ?? 0);
$roomsBooked = (int)($_POST['rooms_booked'] ?? 0);
$note       = trim((string)($_POST['note'] ?? ''));

$errors = [];

// ตรวจสอบสมาชิก (admin เลือกสมาชิกได้)
$stmt = $pdo->prepare('SELECT id FROM members WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $memberId]);
if (!$stmt->fetch()) {
    $errors[] = 'ไม่พบข้อมูลสมาชิก';
}

// ตรวจสอบห้องพัก
$stmt = $pdo->prepare('SELECT * FROM hotel_info WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $roomId]);
$room = $stmt->fetch();
if (!$room) {
    $errors[] = 'ไม่พบข้อมูลห้องพักที่เลือก';
}

$dateError = validate_booking_dates($checkIn, $checkOut, true);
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
    $errors[] = 'จำนวนผู้เข้าพักเกินความจุของห้องที่เลือก (' . ((int)$room['capacity'] * max(1, $roomsBooked)) . ' ท่าน)';
}

if ($room && !$errors) {
    $available = available_rooms_for($pdo, $room, $checkIn, $checkOut);
    if ($roomsBooked > $available) {
        $errors[] = 'ห้องพักว่างไม่พอในช่วงวันที่เลือก (ว่าง ' . $available . ' ห้อง)';
    }
}

if ($errors) {
    flash_error(implode(' ', $errors));
    redirect('booking_form_add.php?room_id=' . $roomId);
}

$nights = nights_between($checkIn, $checkOut);
$totalPrice = $nights * (float)$room['price_per_night'] * $roomsBooked;

try {
    // สร้างรหัสการจองที่ไม่ซ้ำ (unique) — ตามแนวทาง insertdata.php ที่ตรวจค่าซ้ำก่อน INSERT
    do {
        $bookingCode = new_booking_code();
        $stmt = $pdo->prepare('SELECT id FROM bookings WHERE booking_code = :code LIMIT 1');
        $stmt->execute(['code' => $bookingCode]);
        $exists = (bool)$stmt->fetch();
    } while ($exists);

    $stmt = $pdo->prepare(
        'INSERT INTO bookings
           (booking_code, member_id, room_id, check_in, check_out, guests, rooms_booked, nights, total_price, status, note)
         VALUES
           (:booking_code, :member_id, :room_id, :check_in, :check_out, :guests, :rooms_booked, :nights, :total_price, :status, :note)'
    );
    $stmt->execute([
        'booking_code' => $bookingCode,
        'member_id' => $memberId,
        'room_id' => $roomId,
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guests' => $guests,
        'rooms_booked' => $roomsBooked,
        'nights' => $nights,
        'total_price' => $totalPrice,
        'status' => 'pending',
        'note' => $note,
    ]);
    $newId = (int)$pdo->lastInsertId();
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash_error('ไม่สามารถบันทึกการจองได้ กรุณาลองใหม่อีกครั้ง');
    redirect('booking_form_add.php?room_id=' . $roomId);
}

flash_success('จองห้องพักสำเร็จ! รหัสการจอง ' . $bookingCode . ' (รอการยืนยันจากผู้ดูแลระบบ)');
redirect('booking_detail.php?id=' . $newId);
