<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

$pageTitle = 'ข้อมูลโรงแรม & ห้องพัก';
$q = trim((string)($_GET['q'] ?? ''));

// ข้อมูลทั่วไปของโรงแรม (hostel_profile)
$profile = $pdo->query('SELECT * FROM hostel_profile WHERE id = 1')->fetch() ?: [
    'hostel_name' => 'The Bright House Koh Phi Phi',
    'tagline' => 'เป็นที่พักตั้งอยู่ในเกาะพีพีดอน ห่างจากท่าเรือต้นไทร 800 เมตร และห่างจากชายหาด 10 นาที',
    'address' => '9/9 หมู่ที่ 7 ตำบลอ่าวนาง อำเภอเมือง จังหวัดกระบี่ 81210',
    'phone' => '084-224-4993 / 083-217-9924',
    'email' => '',
    'facebook_url' => 'https://www.facebook.com/profile.php?id=61553560884664',
    'check_in_time' => '14:00 น.',
    'check_out_time' => '11:00 น.',
    'description' => '',
    'facilities' => '',
];

// รายการห้องพัก (ค้นหาได้ตามแนวทาง searchdata.php)
$sql = 'SELECT * FROM hotel_info';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE room_code LIKE :q1 OR name LIKE :q2 OR room_type LIKE :q3';
    $like = '%' . $q . '%';
    $params = ['q1' => $like, 'q2' => $like, 'q3' => $like];
}
$sql .= ' ORDER BY price_per_night ASC, id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rooms = $stmt->fetchAll();

require __DIR__ . '/header.php';
?>

<section class="card card-bh p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <h1 class="h4 fw-bold mb-1"><?= e($profile['hostel_name']) ?></h1>
            <p class="text-muted mb-2"><?= e($profile['tagline']) ?></p>
        </div>
        <?php if (is_admin()): ?>
            <a href="hostel_info_edit.php" class="btn btn-sm btn-outline-bh">แก้ไขข้อมูลโรงแรม</a>
        <?php endif; ?>
    </div>
    <div class="row g-3 small">
        <div class="col-md-6">
            <p class="mb-1"><strong>ที่อยู่:</strong> <?= e($profile['address']) ?></p>
            <p class="mb-1">
                <strong>โทร:</strong> <?= e($profile['phone']) ?>
                <?php if (!empty($profile['email'])): ?> · <strong>อีเมล:</strong> <?= e($profile['email']) ?><?php endif; ?>
            </p>
            <?php if (!empty($profile['facebook_url'])): ?>
                <p class="mb-1"><strong>Facebook:</strong>
                    <a href="<?= e($profile['facebook_url']) ?>" target="_blank" rel="noopener">The Bright House Koh Phi Phi</a>
                </p>
            <?php endif; ?>
            <p class="mb-0"><strong>เช็คอิน:</strong> <?= e($profile['check_in_time']) ?> · <strong>เช็คเอาท์:</strong> <?= e($profile['check_out_time']) ?></p>
        </div>
        <div class="col-md-6">
            <p class="text-secondary mb-2"><?= nl2br(e($profile['description'])) ?></p>
            <div class="d-flex flex-wrap gap-2">
                <?php
                $items = array_filter(array_map('trim', explode(',', (string)$profile['facilities'])));
                foreach ($items as $item):
                ?>
                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-3 py-2 fw-normal"><?= e($item) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h5 fw-bold mb-1">ห้องพักและราคา</h2>
        <p class="text-muted small mb-0">พบห้องพัก <?= count($rooms) ?> รายการ</p>
    </div>
    <?php if (is_admin()): ?>
        <a href="hotel_form_add.php" class="btn btn-bh">+ เพิ่มห้องพัก</a>
    <?php endif; ?>
</div>

<div class="card card-bh p-3 mb-3">
    <form method="get" action="hotels.php" class="row g-2 align-items-center">
        <div class="col-md-8">
            <input type="text" class="form-control" name="q" value="<?= e($q) ?>"
                   placeholder="ค้นหารหัสห้อง / ชื่อห้อง / ประเภทห้อง">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-bh flex-grow-1">ค้นหา</button>
            <a href="hotels.php" class="btn btn-outline-secondary">ล้าง</a>
        </div>
    </form>
</div>

<div class="row g-3">
    <?php foreach ($rooms as $room): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-bh h-100">
                <?php if (!empty($room['image_url'])): ?>
                    <img src="<?= e($room['image_url']) ?>" alt="<?= e($room['name']) ?>" class="card-img-top"
                         style="height:160px;object-fit:cover;border-top-left-radius:.9rem;border-top-right-radius:.9rem;">
                <?php else: ?>
                    <div class="room-banner flex-column">
                        <span class="small text-uppercase opacity-75"><?= e($room['room_type']) ?></span>
                        <span><?= e($room['room_code']) ?></span>
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <h3 class="h6 fw-bold mb-0"><?= e($room['name']) ?></h3>
                        <span class="badge <?= (int)$room['available_rooms'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                            ว่าง <?= (int)$room['available_rooms'] ?>
                        </span>
                    </div>
                    <p class="text-muted small mb-2"><?= e($room['room_type']) ?> · รองรับ <?= (int)$room['capacity'] ?> ท่าน / ห้อง</p>
                    <p class="card-text small text-secondary flex-grow-1"><?= e(mb_strimwidth((string)$room['description'], 0, 110, '...')) ?></p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <div>
                            <span class="fs-5 fw-bold text-warning-emphasis">฿<?= number_format((float)$room['price_per_night'], 0) ?></span>
                            <span class="small text-muted">/ คืน</span>
                        </div>
                        <div class="d-flex gap-1 flex-wrap justify-content-end">
                            <a href="hotel_detail.php?id=<?= (int)$room['id'] ?>" class="btn btn-sm btn-outline-secondary">รายละเอียด</a>
                            <?php if ((int)$room['available_rooms'] > 0): ?>
                                <a href="booking_form_add.php?room_id=<?= (int)$room['id'] ?>" class="btn btn-sm btn-bh">จองเลย</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (is_admin()): ?>
                        <div class="d-flex gap-2 mt-2 pt-2 border-top">
                            <a href="hotel_form_edit.php?id=<?= (int)$room['id'] ?>" class="btn btn-sm btn-outline-bh flex-grow-1">แก้ไข</a>
                            <a href="hotel_delete.php?id=<?= (int)$room['id'] ?>" class="btn btn-sm btn-outline-danger flex-grow-1"
                               onclick="return confirm('ต้องการลบห้องพัก <?= e($room['name']) ?> หรือไม่?');">ลบ</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (empty($rooms)): ?>
        <div class="col-12">
            <div class="alert alert-info">
                ไม่พบข้อมูลห้องพัก
                <?php if (is_admin()): ?> — <a href="hotel_form_add.php">เพิ่มห้องพักแรก</a><?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>
