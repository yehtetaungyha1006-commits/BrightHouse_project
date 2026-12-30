<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

if (is_logged_in()) {
    redirect('index.php');
}

$pageTitle = 'เข้าสู่ระบบ';
$next = $_SESSION['login_next'] ?? 'index.php';
require __DIR__ . '/header.php';
?>

<section class="py-4">
    <div class="bh-auth">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="bh-auth-icon mb-3">🔑</div>
                <h1 class="h3 fw-bold mb-1">เข้าสู่ระบบ</h1>
                <p class="text-muted small mb-4">ยินดีต้อนรับกลับมาที่ The Bright House Koh Phi Phi</p>

                <form method="post" action="login_process.php">
                    <input type="hidden" name="next" value="<?= e($next) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="username">ชื่อผู้ใช้</label>
                        <input type="text" class="form-control" id="username" name="username"
                               placeholder="เช่น somchai" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">รหัสผ่าน</label>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="กรอกรหัสผ่าน" required>
                    </div>
                    <button type="submit" class="btn btn-bh w-100 py-2">เข้าสู่ระบบ</button>
                </form>

                <hr class="my-4">
                <div class="text-center small">
                    ยังไม่มีบัญชี? <a href="register.php" class="fw-semibold text-decoration-none">สมัครสมาชิก</a>
                </div>
            </div>
        </div>

        <div class="alert alert-light border small mt-3 mb-0">
            <strong>บัญชีทดสอบ:</strong>
            ผู้ดูแลระบบ <code>admin / admin123</code> ·
            สมาชิก <code>somchai / 123456</code>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
