<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();
if (!is_admin()) {
    // สมาชิกทั่วไปดูได้เฉพาะข้อมูลของตัวเอง
    redirect('member_detail.php?id=' . (int)$_SESSION['member_id']);
}

$pageTitle = 'จัดการสมาชิก';
$q = trim((string)($_GET['q'] ?? ''));

$sql = 'SELECT id, username, full_name, email, phone, role, created_at FROM members';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE username LIKE :q1 OR full_name LIKE :q2 OR email LIKE :q3 OR phone LIKE :q4';
    $like = '%' . $q . '%';
    $params = ['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like];
}
$sql .= ' ORDER BY id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll();

require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">จัดการสมาชิก</h1>
        <p class="text-muted small mb-0">สมาชิกทั้งหมด <?= count($members) ?> คน</p>
    </div>
    <a href="member_form_add.php" class="btn btn-bh">+ เพิ่มสมาชิก</a>
</div>

<div class="card card-bh p-3 mb-3">
    <form method="get" action="members.php" class="row g-2 align-items-center">
        <div class="col-md-8">
            <input type="text" class="form-control" name="q" value="<?= e($q) ?>"
                   placeholder="ค้นหาชื่อผู้ใช้ / ชื่อ-นามสกุล / อีเมล / เบอร์โทร">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-bh flex-grow-1">ค้นหา</button>
            <a href="members.php" class="btn btn-outline-secondary">ล้าง</a>
        </div>
    </form>
</div>

<div class="card card-bh">
    <div class="table-responsive bh-table-wrap">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">ID</th>
                    <th>ชื่อผู้ใช้</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>อีเมล</th>
                    <th>เบอร์โทร</th>
                    <th>สิทธิ์</th>
                    <th class="text-end pe-3">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">ไม่พบข้อมูลสมาชิก</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($members as $m): ?>
                    <tr>
                        <td class="ps-3"><?= (int)$m['id'] ?></td>
                        <td><code><?= e($m['username']) ?></code></td>
                        <td><?= e($m['full_name']) ?></td>
                        <td><?= e($m['email']) ?></td>
                        <td><?= e($m['phone']) ?></td>
                        <td>
                            <?php if ($m['role'] === 'admin'): ?>
                                <span class="badge bg-warning text-dark">ผู้ดูแลระบบ</span>
                            <?php else: ?>
                                <span class="badge bg-light text-dark border">สมาชิก</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                            <a href="member_detail.php?id=<?= (int)$m['id'] ?>" class="btn btn-sm btn-outline-secondary">ดู</a>
                            <a href="member_form_edit.php?id=<?= (int)$m['id'] ?>" class="btn btn-sm btn-outline-bh">แก้ไข</a>
                            <?php if ((int)$m['id'] !== (int)$_SESSION['member_id']): ?>
                                <a href="member_delete.php?id=<?= (int)$m['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('ต้องการลบสมาชิก <?= e($m['username']) ?> หรือไม่? การลบจะลบข้อมูลการจองของสมาชิกนี้ด้วย');">ลบ</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
