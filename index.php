<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

$pageTitle = 'หน้าแรก';

// ดึงข้อมูลทั่วไปของโรงแรม The Bright House Koh Phi Phi
$stmtProfile = $pdo->query('SELECT * FROM hostel_profile WHERE id = 1');
$profile = $stmtProfile->fetch() ?: [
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

// สรุปตัวเลขภาพรวม (Dashboard)
$totalRooms    = (int)$pdo->query('SELECT COUNT(*) FROM hotel_info')->fetchColumn();
$availableSum  = (int)$pdo->query('SELECT COALESCE(SUM(available_rooms), 0) FROM hotel_info')->fetchColumn();
$totalMembers  = (int)$pdo->query('SELECT COUNT(*) FROM members')->fetchColumn();
$totalBookings = (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();

// ดึงรายการห้องพักแนะนำ (แสดงไม่เกิน 6 ห้อง)
$stmtRooms = $pdo->query('SELECT * FROM hotel_info ORDER BY id LIMIT 6');
$rooms = $stmtRooms->fetchAll();

$membersLink = is_admin()
    ? 'members.php'
    : (is_logged_in() ? 'member_detail.php?id=' . (int)$_SESSION['member_id'] : 'register.php');
$membersLinkLabel = is_admin()
    ? 'จัดการสมาชิก →'
    : (is_logged_in() ? 'ข้อมูลส่วนตัว →' : 'สมัครสมาชิก →');

require __DIR__ . '/header.php';
?>

<section class="hero-bh mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-light text-dark mb-2 px-3 py-2">ยินดีต้อนรับสู่ <?= e($profile['hostel_name']) ?></span>
            <h1 class="display-6 fw-bold mb-2"><?= e($profile['hostel_name']) ?></h1>
            <p class="lead mb-4 opacity-90"><?= e($profile['tagline']) ?></p>
            <div class="d-flex flex-wrap gap-2">
                <a href="booking_form_add.php" class="btn btn-light btn-lg fw-semibold text-dark">จองห้องพักทันที</a>
                <a href="hotels.php" class="btn btn-outline-light btn-lg">ดูรายละเอียดโรงแรม</a>
                <?php if (empty($_SESSION['member_id'])): ?>
                    <a href="register.php" class="btn btn-dark btn-lg">สมัครสมาชิก</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="bg-white text-dark rounded-4 p-3 shadow-sm small">
                <h6 class="fw-bold text-warning-emphasis mb-2">ข้อมูลติดต่อด่วน</h6>
                <p class="mb-1"><strong>โทร:</strong> <?= e($profile['phone']) ?></p>
                <?php if (!empty($profile['email'])): ?>
                    <p class="mb-1"><strong>อีเมล:</strong> <?= e($profile['email']) ?></p>
                <?php endif; ?>
                <?php if (!empty($profile['facebook_url'])): ?>
                    <p class="mb-1"><strong>Facebook:</strong>
                        <a href="<?= e($profile['facebook_url']) ?>" target="_blank" rel="noopener" class="bh-contact-link text-warning-emphasis">The Bright House Koh Phi Phi</a>
                    </p>
                <?php endif; ?>
                <p class="mb-1"><strong>เช็คอิน:</strong> <?= e($profile['check_in_time']) ?> | <strong>เช็คเอาท์:</strong> <?= e($profile['check_out_time']) ?></p>
                <p class="mb-0 text-muted"><?= e($profile['address']) ?></p>
            </div>
        </div>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">ประเภทห้องพัก</div>
            <div class="fs-2 fw-bold"><?= $totalRooms ?></div>
            <a href="hotels.php" class="small text-decoration-none">จัดการข้อมูลโรงแรม →</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">ห้อง/เตียงว่างรวม</div>
            <div class="fs-2 fw-bold text-success"><?= $availableSum ?></div>
            <a href="booking_form_add.php" class="small text-decoration-none">จองห้องพัก →</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">สมาชิกทั้งหมด</div>
            <div class="fs-2 fw-bold text-primary"><?= $totalMembers ?></div>
            <a href="<?= e($membersLink) ?>" class="small text-decoration-none"><?= e($membersLinkLabel) ?></a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-bh stat-card p-3 h-100">
            <div class="text-muted small">รายการจองทั้งหมด</div>
            <div class="fs-2 fw-bold text-warning-emphasis"><?= $totalBookings ?></div>
            <a href="bookings.php" class="small text-decoration-none">ดูรายการจอง →</a>
        </div>
    </div>
</div>

<section class="card card-bh p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <h4 class="fw-bold mb-0">เกี่ยวกับ <?= e($profile['hostel_name']) ?></h4>
        <?php if (is_admin()): ?>
            <a href="hostel_info_edit.php" class="btn btn-sm btn-outline-bh">แก้ไขข้อมูลโรงแรม</a>
        <?php endif; ?>
    </div>
    <p class="text-secondary mb-3"><?= nl2br(e($profile['description'])) ?></p>
    <h6 class="fw-semibold mb-2">สิ่งอำนวยความสะดวก</h6>
    <div class="d-flex flex-wrap gap-2">
        <?php
        $items = array_filter(array_map('trim', explode(',', (string)$profile['facilities'])));
        foreach ($items as $item):
        ?>
            <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-3 py-2 fw-normal"><?= e($item) ?></span>
        <?php endforeach; ?>
    </div>
</section>

<section class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">ภาพบรรยากาศ The Bright House Koh Phi Phi</h4>
        <a href="about.php" class="btn btn-sm btn-outline-secondary">เกี่ยวกับโรงแรม →</a>
    </div>
    <div class="row g-3 bh-gallery">
        <div class="col-6 col-md-3">
            <figure>
                <img src="assets/img/entrance.jpg" alt="ด้านหน้า The Bright House Koh Phi Phi" loading="lazy">
                <figcaption>ด้านหน้าโรงแรม</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-3">
            <figure>
                <img src="assets/img/gallery-bed.jpg" alt="ห้องพักสไตล์มินิมอล" loading="lazy">
                <figcaption>ห้องพักสไตล์มินิมอล</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-3">
            <figure>
                <img src="assets/img/gallery-nightstand.jpg" alt="รายละเอียดภายในห้องพัก" loading="lazy">
                <figcaption>รายละเอียดภายในห้องพัก</figcaption>
            </figure>
        </div>
        <div class="col-6 col-md-3">
            <figure>
                <img src="assets/img/room-king-balcony.jpg" alt="ห้องพักพร้อมระเบียง" loading="lazy">
                <figcaption>ห้องพักพร้อมระเบียง</figcaption>
            </figure>
        </div>
    </div>
</section>

<section>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">ห้องพักของ <?= e($profile['hostel_name']) ?></h4>
        <a href="hotels.php" class="btn btn-sm btn-outline-secondary">ดูทั้งหมด / จัดการห้องพัก</a>
    </div>
    <div class="row g-3">
        <?php foreach ($rooms as $room): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-bh h-100">
                    <?php if (!empty($room['image_url'])): ?>
                        <img src="<?= e($room['image_url']) ?>" alt="<?= e($room['name']) ?>" class="card-img-top" style="height:160px;object-fit:cover;border-top-left-radius:.9rem;border-top-right-radius:.9rem;">
                    <?php else: ?>
                        <div class="room-banner flex-column">
                            <span class="small text-uppercase opacity-75"><?= e($room['room_type']) ?></span>
                            <span><?= e($room['room_code']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <h5 class="card-title fw-bold mb-0"><?= e($room['name']) ?></h5>
                            <span class="badge <?= (int)$room['available_rooms'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                ว่าง <?= (int)$room['available_rooms'] ?>
                            </span>
                        </div>
                        <p class="text-muted small mb-2">รองรับ <?= (int)$room['capacity'] ?> ท่าน / ห้อง</p>
                        <p class="card-text small text-secondary flex-grow-1"><?= e(mb_strimwidth((string)$room['description'], 0, 110, '...')) ?></p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <div>
                                <span class="fs-5 fw-bold text-warning-emphasis">฿<?= number_format((float)$room['price_per_night'], 0) ?></span>
                                <span class="small text-muted">/ คืน</span>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="hotel_detail.php?id=<?= (int)$room['id'] ?>" class="btn btn-sm btn-outline-secondary">รายละเอียด</a>
                                <?php if ((int)$room['available_rooms'] > 0): ?>
                                    <a href="booking_form_add.php?room_id=<?= (int)$room['id'] ?>" class="btn btn-sm btn-bh">จองเลย</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($rooms)): ?>
            <div class="col-12">
                <div class="alert alert-info">ยังไม่มีข้อมูลห้องพัก <a href="hotel_form_add.php">เพิ่มห้องพักแรก</a></div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
