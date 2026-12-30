<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();

$id = (int)($_GET['id'] ?? $_SESSION['member_id']);
if (!is_admin() && $id !== (int)$_SESSION['member_id']) {
    flash_error('คุณสามารถดูข้อมูลของตัวเองได้เท่านั้น');
    redirect('member_detail.php?id=' . (int)$_SESSION['member_id']);
}

$stmt = $pdo->prepare('SELECT * FROM members WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$member = $stmt->fetch();

if (!$member) {
    flash_error('ไม่พบข้อมูลสมาชิกที่ต้องการ');
    redirect(is_admin() ? 'members.php' : 'index.php');
}

// ดึงประวัติการจองของสมาชิกคนนี้ (ตามแนวทาง showdata.php + JOIN)
$stmt = $pdo->prepare(
    'SELECT b.*, h.name AS room_name, h.room_code
     FROM bookings b
     JOIN hotel_info h ON h.id = b.room_id
     WHERE b.member_id = :member_id
     ORDER BY b.created_at DESC, b.id DESC'
);
$stmt->execute(['member_id' => $id]);
$bookings = $stmt->fetchAll();

$pageTitle = 'ข้อมูลสมาชิก';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">ข้อมูลสมาชิก</h1>
        <p class="text-muted small mb-0"><?= is_admin() ? 'มุมมองผู้ดูแลระบบ' : 'ข้อมูลส่วนตัวของคุณ' ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= is_admin() ? 'members.php' : 'index.php' ?>" class="btn btn-outline-secondary">← ย้อนกลับ</a>
        <a href="member_form_edit.php?id=<?= (int)$member['id'] ?>" class="btn btn-bh">แก้ไขข้อมูล</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card card-bh h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:64px;height:64px;background:#fef3c7;color:#b45309;font-size:1.6rem;font-weight:700;">
                        <?= e(mb_substr($member['full_name'], 0, 1)) ?>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-1"><?= e($member['full_name']) ?></h2>
                        <div class="small text-muted">
                            <code><?= e($member['username']) ?></code>
                            <?php if ($member['role'] === 'admin'): ?>
                                <span class="badge bg-warning text-dark ms-1">ผู้ดูแลระบบ</span>
                            <?php else: ?>
                                <span class="badge bg-light text-dark border ms-1">สมาชิก</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <dl class="row mb-0 small">
                    <dt class="col-4 text-muted fw-normal">รหัสสมาชิก</dt>
                    <dd class="col-8">#<?= (int)$member['id'] ?></dd>
                    <dt class="col-4 text-muted fw-normal">อีเมล</dt>
                    <dd class="col-8"><?= e($member['email']) ?></dd>
                    <dt class="col-4 text-muted fw-normal">เบอร์โทรศัพท์</dt>
                    <dd class="col-8"><?= e($member['phone']) ?></dd>
                    <dt class="col-4 text-muted fw-normal">ที่อยู่</dt>
                    <dd class="col-8"><?= nl2br(e($member['address'] ?? '-')) ?></dd>
                    <dt class="col-4 text-muted fw-normal">สมัครเมื่อ</dt>
                    <dd class="col-8"><?= e(date('d/m/Y H:i', strtotime((string)$member['created_at']))) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-bh h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">ประวัติการจอง (<?= count($bookings) ?> รายการ)</h2>
                    <a href="booking_form_add.php" class="btn btn-sm btn-bh">+ จองห้องพัก</a>
                </div>
                <div class="table-responsive bh-table-wrap">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>รหัสการจอง</th>
                                <th>ห้องพัก</th>
                                <th>เข้าพัก</th>
                                <th>สถานะ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bookings)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">ยังไม่มีประวัติการจอง</td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td>
                                        <a href="booking_detail.php?id=<?= (int)$b['id'] ?>" class="text-decoration-none fw-semibold">
                                            <?= e($b['booking_code']) ?>
                                        </a>
                                    </td>
                                    <td><?= e($b['room_code']) ?> · <?= e($b['room_name']) ?></td>
                                    <td class="small">
                                        <?= e(date('d/m/Y', strtotime($b['check_in']))) ?>
                                        –
                                        <?= e(date('d/m/Y', strtotime($b['check_out']))) ?>
                                    </td>
                                    <td><?= booking_status_badge($b['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
