<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hostelName = trim((string)($_POST['hostel_name'] ?? ''));
    $tagline    = trim((string)($_POST['tagline'] ?? ''));
    $address    = trim((string)($_POST['address'] ?? ''));
    $phone      = trim((string)($_POST['phone'] ?? ''));
    $email      = trim((string)($_POST['email'] ?? ''));
    $facebook   = trim((string)($_POST['facebook_url'] ?? ''));
    $checkIn    = trim((string)($_POST['check_in_time'] ?? ''));
    $checkOut   = trim((string)($_POST['check_out_time'] ?? ''));
    $desc       = trim((string)($_POST['description'] ?? ''));
    $facilities = trim((string)($_POST['facilities'] ?? ''));

    if ($hostelName === '') {
        $errors[] = 'กรุณากรอกชื่อโรงแรม';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }
    if ($facebook !== '' && !filter_var($facebook, FILTER_VALIDATE_URL)) {
        $errors[] = 'รูปแบบลิงก์ Facebook ไม่ถูกต้อง';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE hostel_profile
                 SET hostel_name = :hostel_name, tagline = :tagline, address = :address,
                     phone = :phone, email = :email, facebook_url = :facebook_url,
                     check_in_time = :check_in_time, check_out_time = :check_out_time,
                     description = :description, facilities = :facilities
                 WHERE id = 1'
            );
            $stmt->execute([
                'hostel_name' => $hostelName,
                'tagline' => $tagline,
                'address' => $address,
                'phone' => $phone,
                'email' => $email,
                'facebook_url' => $facebook,
                'check_in_time' => $checkIn,
                'check_out_time' => $checkOut,
                'description' => $desc,
                'facilities' => $facilities,
            ]);
            flash_success('บันทึกข้อมูลโรงแรมเรียบร้อยแล้ว');
            redirect('hotels.php');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'ไม่สามารถบันทึกข้อมูลได้ กรุณาลองใหม่อีกครั้ง';
        }
    }
}

$profile = $pdo->query('SELECT * FROM hostel_profile WHERE id = 1')->fetch() ?: [
    'hostel_name' => 'The Bright House Koh Phi Phi',
    'tagline' => '',
    'address' => '',
    'phone' => '',
    'email' => '',
    'facebook_url' => '',
    'check_in_time' => '14:00 น.',
    'check_out_time' => '11:00 น.',
    'description' => '',
    'facilities' => '',
];

$pageTitle = 'แก้ไขข้อมูลโรงแรม';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">แก้ไขข้อมูลโรงแรม</h1>
        <p class="text-muted small mb-0">ข้อมูลนี้แสดงในหน้าแรกและหน้า “ข้อมูลโรงแรม &amp; ห้องพัก”</p>
    </div>
    <a href="hotels.php" class="btn btn-outline-secondary">← กลับหน้าข้อมูลโรงแรม</a>
</div>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endforeach; ?>

<div class="card card-bh">
    <div class="card-body p-4">
        <form method="post" action="hostel_info_edit.php" class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="hostel_name">ชื่อโรงแรม *</label>
                <input type="text" class="form-control" id="hostel_name" name="hostel_name" maxlength="150"
                       value="<?= e($profile['hostel_name']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="phone">เบอร์โทรศัพท์</label>
                <input type="text" class="form-control" id="phone" name="phone" maxlength="50"
                       value="<?= e($profile['phone']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label" for="tagline">คำโปรย (tagline)</label>
                <input type="text" class="form-control" id="tagline" name="tagline" maxlength="255"
                       value="<?= e($profile['tagline']) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label" for="address">ที่อยู่</label>
                <textarea class="form-control" id="address" name="address" rows="2"><?= e($profile['address']) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="email">อีเมล</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="150"
                       value="<?= e($profile['email']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label" for="facebook_url">ลิงก์ Facebook Page</label>
                <input type="url" class="form-control" id="facebook_url" name="facebook_url" maxlength="255"
                       value="<?= e($profile['facebook_url'] ?? '') ?>"
                       placeholder="https://www.facebook.com/profile.php?id=...">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="check_in_time">เวลาเช็คอิน</label>
                <input type="text" class="form-control" id="check_in_time" name="check_in_time" maxlength="20"
                       value="<?= e($profile['check_in_time']) ?>" placeholder="เช่น 14:00 น.">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="check_out_time">เวลาเช็คเอาท์</label>
                <input type="text" class="form-control" id="check_out_time" name="check_out_time" maxlength="20"
                       value="<?= e($profile['check_out_time']) ?>" placeholder="เช่น 12:00 น.">
            </div>
            <div class="col-12">
                <label class="form-label" for="description">รายละเอียดโรงแรม</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?= e($profile['description']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="facilities">สิ่งอำนวยความสะดวก (คั่นด้วยเครื่องหมายจุลภาค ,)</label>
                <textarea class="form-control" id="facilities" name="facilities" rows="2"><?= e($profile['facilities']) ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-bh px-4">บันทึกข้อมูลโรงแรม</button>
                <a href="hotels.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
