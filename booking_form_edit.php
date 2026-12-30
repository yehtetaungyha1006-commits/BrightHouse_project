<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    flash_error('ไม่พบข้อมูลการจองที่ต้องการแก้ไข');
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

$rooms = $pdo->query('SELECT * FROM hotel_info ORDER BY price_per_night ASC, id ASC')->fetchAll();
$members = is_admin() ? $pdo->query('SELECT id, username, full_name FROM members ORDER BY full_name')->fetchAll() : [];

$pageTitle = 'แก้ไขการจอง';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">แก้ไขการจอง</h1>
        <p class="text-muted small mb-0">รหัส <?= e($booking['booking_code']) ?></p>
    </div>
    <a href="booking_detail.php?id=<?= (int)$booking['id'] ?>" class="btn btn-outline-secondary">← กลับหน้ารายละเอียด</a>
</div>

<div class="card card-bh">
    <div class="card-body p-4">
        <form method="post" action="booking_update.php" class="row g-3" data-booking-form>
            <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">

            <?php if (is_admin()): ?>
                <div class="col-12">
                    <label class="form-label" for="member_id">จองในนามสมาชิก *</label>
                    <select class="form-select" id="member_id" name="member_id" required>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= (int)$m['id'] ?>" <?= ((int)$m['id'] === (int)$booking['member_id']) ? 'selected' : '' ?>>
                                <?= e($m['full_name']) ?> (@<?= e($m['username']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="col-md-6">
                <label class="form-label" for="room_id">ห้องพัก *</label>
                <select class="form-select" id="room_id" name="room_id" required>
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?= (int)$room['id'] ?>"
                                data-price="<?= e($room['price_per_night']) ?>"
                                data-capacity="<?= (int)$room['capacity'] ?>"
                                <?= ((int)$room['id'] === (int)$booking['room_id']) ? 'selected' : '' ?>>
                            <?= e($room['room_code']) ?> · <?= e($room['name']) ?> ·
                            ฿<?= number_format((float)$room['price_per_night'], 0) ?>/คืน ·
                            รองรับ <?= (int)$room['capacity'] ?> ท่าน
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="rooms_booked">จำนวนห้องที่ต้องการ *</label>
                <input type="number" class="form-control" id="rooms_booked" name="rooms_booked"
                       min="1" value="<?= (int)$booking['rooms_booked'] ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="check_in">วันที่เช็คอิน *</label>
                <input type="date" class="form-control" id="check_in" name="check_in"
                       value="<?= e($booking['check_in']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="check_out">วันที่เช็คเอาท์ *</label>
                <input type="date" class="form-control" id="check_out" name="check_out"
                       value="<?= e($booking['check_out']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="guests">จำนวนผู้เข้าพัก *</label>
                <input type="number" class="form-control" id="guests" name="guests"
                       min="1" value="<?= (int)$booking['guests'] ?>" required>
                <div class="form-text" data-capacity-hint></div>
            </div>
            <div class="col-12">
                <label class="form-label" for="note">หมายเหตุ / คำขอเพิ่มเติม</label>
                <textarea class="form-control" id="note" name="note" rows="2" maxlength="500"><?= e($booking['note'] ?? '') ?></textarea>
            </div>

            <div class="col-12">
                <div class="bh-summary">
                    <div class="row g-2 small align-items-center">
                        <div class="col-md-4">
                            จำนวนคืน: <strong data-nights>0</strong> คืน
                        </div>
                        <div class="col-md-8 text-md-end">
                            ราคารวมโดยประมาณ:
                            <strong class="fs-5 text-warning-emphasis">฿<span data-total>0</span></strong>
                        </div>
                    </div>
                    <div class="small text-muted mt-1">ราคาจริงคำนวณจากราคาต่อคืน × จำนวนคืน × จำนวนห้องอีกครั้งเมื่อบันทึก</div>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-bh px-4">บันทึกการแก้ไข</button>
                <a href="booking_detail.php?id=<?= (int)$booking['id'] ?>" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
