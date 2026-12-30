<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();

$isAdmin = is_admin();
$q = trim((string)($_GET['q'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));
$statuses = ['pending', 'confirmed', 'checked_in', 'completed', 'cancelled'];

$where = [];
$params = [];
if (!$isAdmin) {
    $where[] = 'b.member_id = :member_id';
    $params['member_id'] = (int)$_SESSION['member_id'];
}
if ($status !== '' && in_array($status, $statuses, true)) {
    $where[] = 'b.status = :status';
    $params['status'] = $status;
}
if ($q !== '') {
    $where[] = '(b.booking_code LIKE :q1 OR m.full_name LIKE :q2 OR m.username LIKE :q3 OR h.name LIKE :q4 OR h.room_code LIKE :q5)';
    $like = '%' . $q . '%';
    $params += ['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like, 'q5' => $like];
}

$sql = 'SELECT b.*, m.full_name AS member_name, m.username, h.name AS room_name, h.room_code
        FROM bookings b
        JOIN members m ON m.id = b.member_id
        JOIN hotel_info h ON h.id = b.room_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY b.created_at DESC, b.id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

$pageTitle = 'การจองโรงแรม';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1"><?= $isAdmin ? 'การจองโรงแรมทั้งหมด' : 'การจองของฉัน' ?></h1>
        <p class="text-muted small mb-0">พบ <?= count($bookings) ?> รายการ</p>
    </div>
    <a href="booking_form_add.php" class="btn btn-bh">+ จองห้องพัก</a>
</div>

<div class="card card-bh p-3 mb-3">
    <form method="get" action="bookings.php" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" class="form-control" name="q" value="<?= e($q) ?>"
                   placeholder="ค้นหารหัสการจอง / ชื่อสมาชิก / ชื่อห้อง">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="status">
                <option value="">ทุกสถานะ</option>
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>รอตรวจสอบ</option>
                <option value="confirmed" <?= $status === 'confirmed' ? 'selected' : '' ?>>ยืนยันแล้ว</option>
                <option value="checked_in" <?= $status === 'checked_in' ? 'selected' : '' ?>>เข้าพักแล้ว</option>
                <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>เสร็จสิ้น</option>
                <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>ยกเลิก</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-bh flex-grow-1">ค้นหา</button>
            <a href="bookings.php" class="btn btn-outline-secondary">ล้าง</a>
        </div>
    </form>
</div>

<div class="card card-bh">
    <div class="table-responsive bh-table-wrap">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">รหัสการจอง</th>
                    <?php if ($isAdmin): ?><th>สมาชิก</th><?php endif; ?>
                    <th>ห้องพัก</th>
                    <th>เช็คอิน</th>
                    <th>เช็คเอาท์</th>
                    <th class="text-center">คืน</th>
                    <th class="text-center">ห้อง</th>
                    <th class="text-end">ยอดรวม</th>
                    <th class="text-center">สถานะ</th>
                    <th class="text-end pe-3">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="<?= $isAdmin ? 10 : 9 ?>" class="text-center text-muted py-4">
                            ไม่พบรายการจอง <?php if (!$isAdmin || $q !== '' || $status !== ''): ?>
                                — <a href="booking_form_add.php">จองห้องพักใหม่</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td class="ps-3">
                            <a href="booking_detail.php?id=<?= (int)$b['id'] ?>" class="text-decoration-none fw-semibold">
                                <?= e($b['booking_code']) ?>
                            </a>
                        </td>
                        <?php if ($isAdmin): ?>
                            <td class="small"><?= e($b['member_name']) ?><br><span class="text-muted">@<?= e($b['username']) ?></span></td>
                        <?php endif; ?>
                        <td class="small"><?= e($b['room_code']) ?><br><?= e($b['room_name']) ?></td>
                        <td class="small"><?= e(date('d/m/Y', strtotime($b['check_in']))) ?></td>
                        <td class="small"><?= e(date('d/m/Y', strtotime($b['check_out']))) ?></td>
                        <td class="text-center"><?= (int)$b['nights'] ?></td>
                        <td class="text-center"><?= (int)$b['rooms_booked'] ?></td>
                        <td class="text-end fw-semibold text-warning-emphasis">฿<?= number_format((float)$b['total_price'], 0) ?></td>
                        <td class="text-center"><?= booking_status_badge($b['status']) ?></td>
                        <td class="text-end pe-3 text-nowrap">
                            <a href="booking_detail.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-secondary">ดู</a>
                            <?php if ($isAdmin || in_array($b['status'], ['pending', 'confirmed'], true)): ?>
                                <a href="booking_form_edit.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-bh">แก้ไข</a>
                            <?php endif; ?>
                            <a href="booking_delete.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('ต้องการลบการจอง <?= e($b['booking_code']) ?> หรือไม่?');">ลบ</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
