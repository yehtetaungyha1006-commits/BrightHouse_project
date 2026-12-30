<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM hotel_info WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$room = $stmt->fetch();

if (!$room) {
    flash_error('ไม่พบข้อมูลห้องพักที่ต้องการ');
    redirect('hotels.php');
}

$profile = $pdo->query('SELECT * FROM hostel_profile WHERE id = 1')->fetch() ?: [
    'hostel_name' => 'The Bright House Koh Phi Phi',
    'phone' => '084-224-4993 / 083-217-9924',
    'address' => '9/9 หมู่ที่ 7 ตำบลอ่าวนาง อำเภอเมือง จังหวัดกระบี่ 81210',
    'check_in_time' => '14:00 น.',
    'check_out_time' => '11:00 น.',
    'facebook_url' => 'https://www.facebook.com/profile.php?id=61553560884664',
];
$pageTitle = $room['name'];
require __DIR__ . '/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="index.php">หน้าแรก</a></li>
        <li class="breadcrumb-item"><a href="hotels.php">ข้อมูลโรงแรม &amp; ห้องพัก</a></li>
        <li class="breadcrumb-item active"><?= e($room['name']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-7">
        <?php if (!empty($room['image_url'])): ?>
            <div class="bh-detail-image mb-3">
                <img src="<?= e($room['image_url']) ?>" alt="<?= e($room['name']) ?>">
            </div>
        <?php else: ?>
            <div class="bh-detail-image mb-3">
                <span class="small text-uppercase opacity-75"><?= e($room['room_type']) ?></span>
                <span class="fs-3"><?= e($room['room_code']) ?></span>
                <span class="small opacity-75 mt-1"><?= e($profile['hostel_name'] ?? 'The Bright House Koh Phi Phi') ?></span>
            </div>
        <?php endif; ?>

        <div class="card card-bh">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold mb-1"><?= e($room['name']) ?></h1>
                <p class="text-muted small mb-3">
                    รหัสห้อง <?= e($room['room_code']) ?> · ประเภท <?= e($room['room_type']) ?>
                </p>
                <p class="text-secondary"><?= nl2br(e($room['description'])) ?></p>
                <h2 class="h6 fw-bold mt-4 mb-2">สิ่งอำนวยความสะดวกภายในห้อง</h2>
                <div class="bh-amenities">
                    <?php
                    $amenities = array_filter(array_map('trim', explode(',', (string)$room['amenities'])));
                    foreach ($amenities as $amenity):
                    ?>
                        <span class="badge bg-light text-dark border px-3 py-2 fw-normal">✓ <?= e($amenity) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-bh sticky-lg-top" style="top: 90px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fs-3 fw-bold text-warning-emphasis">฿<?= number_format((float)$room['price_per_night'], 0) ?></span>
                    <span class="text-muted small">/ คืน</span>
                </div>

                <dl class="row small mb-3">
                    <dt class="col-5 text-muted fw-normal">รองรับ</dt>
                    <dd class="col-7"><?= (int)$room['capacity'] ?> ท่าน / ห้อง</dd>
                    <dt class="col-5 text-muted fw-normal">ห้องว่าง</dt>
                    <dd class="col-7">
                        <?php if ((int)$room['available_rooms'] > 0): ?>
                            <span class="text-success fw-semibold"><?= (int)$room['available_rooms'] ?> ห้อง</span>
                        <?php else: ?>
                            <span class="text-danger fw-semibold">เต็ม</span>
                        <?php endif; ?>
                    </dd>
                    <dt class="col-5 text-muted fw-normal">เช็คอิน / เช็คเอาท์</dt>
                    <dd class="col-7"><?= e($profile['check_in_time'] ?? '14:00 น.') ?> / <?= e($profile['check_out_time'] ?? '12:00 น.') ?></dd>
                </dl>

                <?php if ((int)$room['available_rooms'] > 0): ?>
                    <a href="booking_form_add.php?room_id=<?= (int)$room['id'] ?>" class="btn btn-bh w-100 py-2 mb-2">จองห้องพักนี้</a>
                <?php else: ?>
                    <button class="btn btn-secondary w-100 py-2 mb-2" disabled>ห้องเต็มไม่สามารถจองได้</button>
                <?php endif; ?>

                <?php if (!is_logged_in()): ?>
                    <p class="small text-muted text-center mb-2">
                        <a href="login.php">เข้าสู่ระบบ</a> ก่อนทำการจอง
                    </p>
                <?php endif; ?>

                <?php if (is_admin()): ?>
                    <div class="d-grid gap-2 mt-3">
                        <a href="hotel_form_edit.php?id=<?= (int)$room['id'] ?>" class="btn btn-outline-bh">แก้ไขห้องพัก</a>
                        <a href="hotel_delete.php?id=<?= (int)$room['id'] ?>" class="btn btn-outline-danger"
                           onclick="return confirm('ต้องการลบห้องพัก <?= e($room['name']) ?> หรือไม่?');">ลบห้องพัก</a>
                    </div>
                <?php endif; ?>

                <div class="small text-muted mt-3">
                    <strong>ติดต่อ:</strong> <?= e($profile['phone'] ?? '') ?>
                    <br><?= e($profile['address'] ?? '') ?>
                    <?php if (!empty($profile['facebook_url'])): ?>
                        <br><a href="<?= e($profile['facebook_url']) ?>" target="_blank" rel="noopener" class="text-warning-emphasis">Facebook: The Bright House Koh Phi Phi</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
