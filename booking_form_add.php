<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();

$rooms = $pdo->query('SELECT * FROM hotel_info ORDER BY price_per_night ASC, id ASC')->fetchAll();
$members = is_admin() ? $pdo->query('SELECT id, username, full_name FROM members ORDER BY full_name')->fetchAll() : [];

$selectedRoom = (int)($_GET['room_id'] ?? 0);
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

$pageTitle = 'จองห้องพัก';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">จองห้องพัก</h1>
        <p class="text-muted small mb-0">เลือกห้องพัก วันที่เข้าพัก และจำนวนห้องที่ต้องการ</p>
    </div>
    <a href="bookings.php" class="btn btn-outline-secondary">← กลับหน้ารายการจอง</a>
</div>

<?php if (empty($rooms)): ?>
    <div class="alert alert-warning">
        ยังไม่มีข้อมูลห้องพัก <?php if (is_admin()): ?><a href="hotel_form_add.php">เพิ่มห้องพัก</a><?php endif; ?>
    </div>
<?php else: ?>

<div class="card card-bh">
    <div class="card-body p-4">
        <form method="post" action="booking_insert.php" class="row g-3" data-booking-form>
            <?php if (is_admin()): ?>
                <div class="col-12">
                    <label class="form-label" for="member_id">จองในนามสมาชิก *</label>
                    <select class="form-select" id="member_id" name="member_id" required>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= (int)$m['id'] ?>" <?= ((int)$m['id'] === (int)$_SESSION['member_id']) ? 'selected' : '' ?>>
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
                                <?= ((int)$room['id'] === $selectedRoom) ? 'selected' : '' ?>>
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
                       min="1" value="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="check_in">วันที่เช็คอิน *</label>
                <input type="date" class="form-control" id="check_in" name="check_in"
                       min="<?= e($today) ?>" value="<?= e($today) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="check_out">วันที่เช็คเอาท์ *</label>
                <input type="date" class="form-control" id="check_out" name="check_out"
                       min="<?= e($tomorrow) ?>" value="<?= e($tomorrow) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="guests">จำนวนผู้เข้าพัก *</label>
                <input type="number" class="form-control" id="guests" name="guests"
                       min="1" value="1" required>
                <div class="form-text" data-capacity-hint></div>
            </div>
            <div class="col-12">
                <label class="form-label" for="note">หมายเหตุ / คำขอเพิ่มเติม</label>
                <textarea class="form-control" id="note" name="note" rows="2" maxlength="500"
                          placeholder="เช่น ขอห้องชั้นสูง ต้องการเตียงเสริม"></textarea>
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
                    <div class="small text-muted mt-1">
                        ราคาจริงจะคำนวณจากราคาต่อคืน × จำนวนคืน × จำนวนห้อง (ตรวจสอบอีกครั้งที่หน้าสรุปการจอง)
                    </div>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-bh px-4">ยืนยันการจอง</button>
                <a href="hotels.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
