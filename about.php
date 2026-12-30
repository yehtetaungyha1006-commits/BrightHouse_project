<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

$profile = $pdo->query('SELECT * FROM hostel_profile WHERE id = 1')->fetch() ?: [
    'hostel_name' => 'Bright Hostel',
    'tagline' => '',
    'address' => '',
    'phone' => '',
    'email' => '',
    'check_in_time' => '14:00 น.',
    'check_out_time' => '12:00 น.',
    'description' => '',
    'facilities' => '',
];

$stmt = $pdo->query('SELECT COUNT(*) AS total_types, COALESCE(SUM(available_rooms), 0) AS total_rooms FROM hotel_info');
$roomStats = $stmt->fetch() ?: ['total_types' => 0, 'total_rooms' => 0];

$pageTitle = 'เกี่ยวกับโรงแรม';
require __DIR__ . '/header.php';
?>

<section class="hero-bh mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge hero-badge mb-2 px-3 py-2">เกี่ยวกับ <?= e($profile['hostel_name']) ?></span>
            <h1 class="display-6 fw-bold mb-2"><?= e($profile['hostel_name']) ?></h1>
            <p class="lead mb-3 opacity-90"><?= e($profile['tagline']) ?></p>
            <div class="d-flex flex-wrap gap-2">
                <a href="hotels.php" class="btn btn-light fw-semibold text-dark">ดูห้องพัก</a>
                <a href="booking_form_add.php" class="btn btn-dark fw-semibold">จองห้องพัก</a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="bg-white text-dark rounded-4 p-3 shadow-sm small">
                <h2 class="h6 fw-bold text-warning-emphasis mb-2">ข้อมูลติดต่อ</h2>
                <p class="mb-1"><strong>โทร:</strong> <?= e($profile['phone']) ?></p>
                <p class="mb-1"><strong>อีเมล:</strong> <?= e($profile['email']) ?></p>
                <p class="mb-1"><strong>เช็คอิน:</strong> <?= e($profile['check_in_time']) ?> · <strong>เช็คเอาท์:</strong> <?= e($profile['check_out_time']) ?></p>
                <p class="mb-0 text-muted"><?= e($profile['address']) ?></p>
            </div>
        </div>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">ประเภทห้องพัก</div>
            <div class="fs-2 fw-bold"><?= (int)$roomStats['total_types'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">ห้องว่างรวม</div>
            <div class="fs-2 fw-bold text-success"><?= (int)$roomStats['total_rooms'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">เวลาเช็คอิน</div>
            <div class="fs-4 fw-bold"><?= e($profile['check_in_time']) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">เวลาเช็คเอาท์</div>
            <div class="fs-4 fw-bold"><?= e($profile['check_out_time']) ?></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card card-bh p-4 h-100">
            <h2 class="h5 fw-bold mb-3">รายละเอียดโรงแรม</h2>
            <p class="text-secondary mb-0"><?= nl2br(e($profile['description'])) ?></p>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-bh p-4 h-100">
            <h2 class="h5 fw-bold mb-3">สิ่งอำนวยความสะดวก</h2>
            <div class="d-flex flex-wrap gap-2">
                <?php
                $items = array_filter(array_map('trim', explode(',', (string)$profile['facilities'])));
                foreach ($items as $item):
                ?>
                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-3 py-2 fw-normal"><?= e($item) ?></span>
                <?php endforeach; ?>
                <?php if (empty($items)): ?>
                    <span class="text-muted small">ยังไม่ได้ระบุ</span>
                <?php endif; ?>
            </div>
            <hr>
            <h2 class="h6 fw-bold mb-2">ที่ตั้ง</h2>
            <p class="text-secondary small mb-0"><?= nl2br(e($profile['address'])) ?></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
