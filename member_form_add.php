<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();

$pageTitle = 'เพิ่มสมาชิก';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">เพิ่มสมาชิกใหม่</h1>
        <p class="text-muted small mb-0">เพิ่มสมาชิกโดยผู้ดูแลระบบ (หน้าสมัครทั่วไปที่ register.php ยังใช้งานได้ตามปกติ)</p>
    </div>
    <a href="members.php" class="btn btn-outline-secondary">← กลับหน้ารายการสมาชิก</a>
</div>

<div class="card card-bh">
    <div class="card-body p-4">
        <form method="post" action="member_insert.php" class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="username">ชื่อผู้ใช้ (username) *</label>
                <input type="text" class="form-control" id="username" name="username"
                       pattern="[A-Za-z0-9_]{3,30}" maxlength="30" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="full_name">ชื่อ-นามสกุล *</label>
                <input type="text" class="form-control" id="full_name" name="full_name" maxlength="150" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">อีเมล *</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="150" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">เบอร์โทรศัพท์ *</label>
                <input type="text" class="form-control" id="phone" name="phone" maxlength="30" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">รหัสผ่าน *</label>
                <input type="password" class="form-control" id="password" name="password" minlength="6" maxlength="100" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="role">สิทธิ์การใช้งาน *</label>
                <select class="form-select" id="role" name="role">
                    <option value="member" selected>สมาชิก</option>
                    <option value="admin">ผู้ดูแลระบบ</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="address">ที่อยู่</label>
                <textarea class="form-control" id="address" name="address" rows="2" maxlength="500"></textarea>
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-bh px-4">บันทึก</button>
                <a href="members.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
