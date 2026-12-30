<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    'SELECT b.*, m.full_name, m.username, m.email, m.phone,
            h.name AS room_name, h.room_code, h.room_type, h.price_per_night, h.capacity
     FROM bookings b
     JOIN members m ON m.id = b.member_id
     JOIN hotel_info h ON h.id = b.room_id
     WHERE b.id = :id LIMIT 1'
);
$stmt->execute(['id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    flash_error('ไม่พบข้อมูลการจองที่ต้องการ');
    redirect('bookings.php');
}
if (!is_admin() && (int)$booking['member_id'] !== (int)$_SESSION['member_id']) {
    flash_error('คุณสามารถดูการจองของตัวเองได้เท่านั้น');
    redirect('bookings.php');
}

$statusLabels = [
    'pending' => 'รอตรวจสอบ',
    'confirmed' => 'ยืนยันแล้ว',
    'checked_in' => 'เข้าพักแล้ว',
    'completed' => 'เสร็จสิ้น',
    'cancelled' => 'ยกเลิก',
];
$editable = in_array($booking['status'], ['pending', 'confirmed'], true) || is_admin();
$profile = $pdo->query('SELECT phone FROM hostel_profile WHERE id = 1')->fetch() ?: ['phone' => '084-224-4993 / 083-217-9924'];

$pageTitle = 'รายละเอียดการจอง';
require __DIR__ . '/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="bookings.php">การจองโรงแรม</a></li>
        <li class="breadcrumb-item active"><?= e($booking['booking_code']) ?></li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">รายละเอียดการจอง</h1>
        <p class="text-muted small mb-0">รหัส <strong><?= e($booking['booking_code']) ?></strong></p>
    </div>
    <div class="d-flex gap-2">
        <a href="bookings.php" class="btn btn-outline-secondary">← กลับ</a>
        <?php if ($editable): ?>
            <a href="booking_form_edit.php?id=<?= (int)$booking['id'] ?>" class="btn btn-outline-bh">แก้ไขการจอง</a>
        <?php endif; ?>
        <a href="booking_delete.php?id=<?= (int)$booking['id'] ?>" class="btn btn-outline-danger"
           onclick="return confirm('ต้องการลบการจอง <?= e($booking['booking_code']) ?> หรือไม่?');">ลบการจอง</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card card-bh">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 class="h6 fw-bold mb-0"><?= e($booking['room_code']) ?> · <?= e($booking['room_name']) ?></h2>
                    <?= booking_status_badge($booking['status']) ?>
                </div>
                <dl class="row mb-0 small">
                    <dt class="col-sm-4 text-muted fw-normal">ประเภทห้อง</dt>
                    <dd class="col-sm-8"><?= e($booking['room_type']) ?></dd>
                    <dt class="col-sm-4 text-muted fw-normal">ผู้จอง</dt>
                    <dd class="col-sm-8"><?= e($booking['full_name']) ?> (<code><?= e($booking['username']) ?></code>)</dd>
                    <dt class="col-sm-4 text-muted fw-normal">ติดต่อ</dt>
                    <dd class="col-sm-8"><?= e($booking['phone']) ?> · <?= e($booking['email']) ?></dd>
                    <dt class="col-sm-4 text-muted fw-normal">วันที่เช็คอิน</dt>
                    <dd class="col-sm-8"><?= e(date('d/m/Y', strtotime($booking['check_in']))) ?></dd>
                    <dt class="col-sm-4 text-muted fw-normal">วันที่เช็คเอาท์</dt>
                    <dd class="col-sm-8"><?= e(date('d/m/Y', strtotime($booking['check_out']))) ?></dd>
                    <dt class="col-sm-4 text-muted fw-normal">จำนวนคืน</dt>
                    <dd class="col-sm-8"><?= (int)$booking['nights'] ?> คืน</dd>
                    <dt class="col-sm-4 text-muted fw-normal">จำนวนห้อง / ผู้เข้าพัก</dt>
                    <dd class="col-sm-8"><?= (int)$booking['rooms_booked'] ?> ห้อง / <?= (int)$booking['guests'] ?> ท่าน</dd>
                    <dt class="col-sm-4 text-muted fw-normal">หมายเหตุ</dt>
                    <dd class="col-sm-8"><?= $booking['note'] !== '' && $booking['note'] !== null ? nl2br(e($booking['note'])) : '-' ?></dd>
                    <dt class="col-sm-4 text-muted fw-normal">จองเมื่อ</dt>
                    <dd class="col-sm-8"><?= e(date('d/m/Y H:i', strtotime($booking['created_at']))) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-bh">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">สรุปยอดชำระ</h2>
                <dl class="row small mb-2">
                    <dt class="col-7 text-muted fw-normal">ราคาต่อคืน</dt>
                    <dd class="col-5 text-end">฿<?= number_format((float)$booking['price_per_night'], 0) ?></dd>
                    <dt class="col-7 text-muted fw-normal">จำนวนคืน</dt>
                    <dd class="col-5 text-end"><?= (int)$booking['nights'] ?> คืน</dd>
                    <dt class="col-7 text-muted fw-normal">จำนวนห้อง</dt>
                    <dd class="col-5 text-end"><?= (int)$booking['rooms_booked'] ?> ห้อง</dd>
                </dl>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">ยอดรวม</span>
                    <span class="fs-4 fw-bold text-warning-emphasis">฿<?= number_format((float)$booking['total_price'], 0) ?></span>
                </div>
                <p class="small text-muted mt-3 mb-0">
                    * ราคาอาจมีการเปลี่ยนแปลงตามนโยบายของโรงแรม
                    โปรดติดต่อ <?= e($profile['phone']) ?> หากต้องการแก้ไขหลังยืนยันแล้ว
                </p>
            </div>
        </div>

        <?php if (is_admin()): ?>
            <div class="card card-bh mt-3">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3">อัปเดตสถานะการจอง (ผู้ดูแลระบบ)</h2>
                    <form method="post" action="booking_status_update.php" class="d-flex gap-2">
                        <input type="hidden" name="id" value="<?= (int)$booking['id'] ?>">
                        <select class="form-select" name="status">
                            <?php foreach ($statusLabels as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $booking['status'] === $value ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-bh text-nowrap">บันทึก</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
