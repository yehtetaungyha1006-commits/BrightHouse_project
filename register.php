<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

if (is_logged_in()) {
    redirect('index.php');
}

$pageTitle = 'สมัครสมาชิก';
require __DIR__ . '/header.php';
?>

<section class="py-4">
    <div class="bh-auth" style="max-width: 620px;">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="bh-auth-icon mb-3">✨</div>
                <h1 class="h3 fw-bold mb-1">สมัครสมาชิก The Bright House Koh Phi Phi</h1>
                <p class="text-muted small mb-4">สมัครฟรี! ใช้สำหรับจองห้องพักและจัดการการจองของคุณ</p>

                <form method="post" action="register_process.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="username">ชื่อผู้ใช้ (username) *</label>
                            <input type="text" class="form-control" id="username" name="username"
                                   pattern="[A-Za-z0-9_]{3,30}" maxlength="30"
                                   placeholder="ตัวอักษร/ตัวเลข 3-30 ตัว" required autofocus>
                            <div class="form-text">ใช้เข้าสู่ระบบ (ภาษาอังกฤษหรือตัวเลข)</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="full_name">ชื่อ-นามสกุล *</label>
                            <input type="text" class="form-control" id="full_name" name="full_name"
                                   maxlength="150" placeholder="เช่น สมชาย ใจดี" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">อีเมล *</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   maxlength="150" placeholder="name@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">เบอร์โทรศัพท์ *</label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                   maxlength="30" placeholder="08x-xxx-xxxx" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">ที่อยู่</label>
                            <textarea class="form-control" id="address" name="address" rows="2"
                                      maxlength="500" placeholder="ที่อยู่สำหรับติดต่อ (ไม่บังคับ)"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">รหัสผ่าน *</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   minlength="6" maxlength="100" placeholder="อย่างน้อย 6 ตัวอักษร" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirm">ยืนยันรหัสผ่าน *</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                   minlength="6" maxlength="100" placeholder="กรอกรหัสผ่านอีกครั้ง" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-bh w-100 py-2 mt-4">สมัครสมาชิก</button>
                </form>

                <div class="text-center small mt-3">
                    มีบัญชีอยู่แล้ว? <a href="login.php" class="fw-semibold text-decoration-none">เข้าสู่ระบบ</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
