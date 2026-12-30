<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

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
                <?php if (!empty($profile['email'])): ?>
                    <p class="mb-1"><strong>อีเมล:</strong> <?= e($profile['email']) ?></p>
                <?php endif; ?>
                <?php if (!empty($profile['facebook_url'])): ?>
                    <p class="mb-1"><strong>Facebook:</strong>
                        <a href="<?= e($profile['facebook_url']) ?>" target="_blank" rel="noopener" class="text-warning-emphasis">The Bright House Koh Phi Phi</a>
                    </p>
                <?php endif; ?>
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
            <?php if (!empty($profile['facebook_url'])): ?>
                <p class="small mb-0 mt-2">
                    <a href="<?= e($profile['facebook_url']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-bh">
                        ติดตามเราบน Facebook
                    </a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="mt-4">
    <h2 class="h5 fw-bold mb-3">ภาพบรรยากาศ The Bright House Koh Phi Phi</h2>
    <div class="row g-3 bh-gallery">
        <div class="col-6 col-md-4">
            <figure>
                <img src="assets/img/entrance.jpg" alt="ด้านหน้า The Bright House Koh Phi Phi" loading="lazy">
                <figcaption>ด้านหน้าโรงแรมและจุดต้อนรับ</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-4">
            <figure>
                <img src="assets/img/room-twin.jpg" alt="Twin Room" loading="lazy">
                <figcaption>Twin Room — เตียงเดี่ยว 2 เตียง</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-4">
            <figure>
                <img src="assets/img/gallery-bed.jpg" alt="ห้องพักสไตล์มินิมอล" loading="lazy">
                <figcaption>ห้องพักสะอาดสไตล์มินิมอล</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-4">
            <figure>
                <img src="assets/img/room-king.jpg" alt="King Room" loading="lazy">
                <figcaption>King Room — เตียงขนาดใหญ่</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-4">
            <figure>
                <img src="assets/img/gallery-nightstand.jpg" alt="รายละเอียดภายในห้องพัก" loading="lazy">
                <figcaption>รายละเอียดภายในห้องพัก</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-4">
            <figure>
                <img src="assets/img/room-king-balcony.jpg" alt="ห้องพักพร้อมระเบียง" loading="lazy">
                <figcaption>ห้องพักพร้อมระเบียง</figcaption>
            </figure>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
