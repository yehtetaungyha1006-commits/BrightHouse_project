<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_login();

$id = (int)($_GET['id'] ?? $_SESSION['member_id']);
if (!is_admin() && $id !== (int)$_SESSION['member_id']) {
    flash_error('คุณสามารถแก้ไขข้อมูลของตัวเองได้เท่านั้น');
    redirect('member_detail.php?id=' . (int)$_SESSION['member_id']);
}

$stmt = $pdo->prepare('SELECT * FROM members WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$member = $stmt->fetch();

if (!$member) {
    flash_error('ไม่พบข้อมูลสมาชิกที่ต้องการแก้ไข');
    redirect(is_admin() ? 'members.php' : 'index.php');
}

$pageTitle = 'แก้ไขข้อมูลสมาชิก';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">แก้ไขข้อมูลสมาชิก</h1>
        <p class="text-muted small mb-0">รหัสสมาชิก #<?= (int)$member['id'] ?></p>
    </div>
    <a href="member_detail.php?id=<?= (int)$member['id'] ?>" class="btn btn-outline-secondary">← กลับหน้าข้อมูลสมาชิก</a>
</div>

<div class="card card-bh">
    <div class="card-body p-4">
        <form method="post" action="member_update.php" class="row g-3">
            <input type="hidden" name="id" value="<?= (int)$member['id'] ?>">
            <div class="col-md-6">
                <label class="form-label" for="username">ชื่อผู้ใช้ (username) *</label>
                <input type="text" class="form-control" id="username" name="username"
                       pattern="[A-Za-z0-9_]{3,30}" maxlength="30"
                       value="<?= e($member['username']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="full_name">ชื่อ-นามสกุล *</label>
                <input type="text" class="form-control" id="full_name" name="full_name" maxlength="150"
                       value="<?= e($member['full_name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">อีเมล *</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="150"
                       value="<?= e($member['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">เบอร์โทรศัพท์ *</label>
                <input type="text" class="form-control" id="phone" name="phone" maxlength="30"
                       value="<?= e($member['phone']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">รหัสผ่านใหม่ (ไม่บังคับ)</label>
                <input type="password" class="form-control" id="password" name="password"
                       minlength="6" maxlength="100" placeholder="เว้นว่างไว้หากไม่ต้องการเปลี่ยน">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="role">สิทธิ์การใช้งาน</label>
                <?php if (is_admin()): ?>
                    <select class="form-select" id="role" name="role">
                        <option value="member" <?= $member['role'] === 'member' ? 'selected' : '' ?>>สมาชิก</option>
                        <option value="admin" <?= $member['role'] === 'admin' ? 'selected' : '' ?>>ผู้ดูแลระบบ</option>
                    </select>
                <?php else: ?>
                    <input type="text" class="form-control" value="สมาชิก" disabled>
                <?php endif; ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="address">ที่อยู่</label>
                <textarea class="form-control" id="address" name="address" rows="2" maxlength="500"><?= e($member['address'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-bh px-4">บันทึกการแก้ไข</button>
                <a href="member_detail.php?id=<?= (int)$member['id'] ?>" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
