<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM hotel_info WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$room = $stmt->fetch();

if (!$room) {
    flash_error('ไม่พบข้อมูลห้องพักที่ต้องการแก้ไข');
    redirect('hotels.php');
}

$pageTitle = 'แก้ไขห้องพัก';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">แก้ไขห้องพัก</h1>
        <p class="text-muted small mb-0"><?= e($room['room_code']) ?> · <?= e($room['name']) ?></p>
    </div>
    <a href="hotel_detail.php?id=<?= (int)$room['id'] ?>" class="btn btn-outline-secondary">← กลับหน้ารายละเอียด</a>
</div>

<div class="card card-bh">
    <div class="card-body p-4">
        <form method="post" action="hotel_update.php" class="row g-3">
            <input type="hidden" name="id" value="<?= (int)$room['id'] ?>">
            <div class="col-md-4">
                <label class="form-label" for="room_code">รหัสห้อง *</label>
                <input type="text" class="form-control" id="room_code" name="room_code" maxlength="20"
                       value="<?= e($room['room_code']) ?>" required>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="name">ชื่อห้องพัก *</label>
                <input type="text" class="form-control" id="name" name="name" maxlength="150"
                       value="<?= e($room['name']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="room_type">ประเภทห้อง *</label>
                <input type="text" class="form-control" id="room_type" name="room_type" maxlength="80"
                       value="<?= e($room['room_type']) ?>" list="roomTypes" required>
                <datalist id="roomTypes">
                    <option value="King Room"></option>
                    <option value="Twin Room"></option>
                    <option value="King Room with Balcony"></option>
                    <option value="Twin Room with Balcony"></option>
                </datalist>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="price_per_night">ราคาต่อคืน (บาท) *</label>
                <input type="number" class="form-control" id="price_per_night" name="price_per_night"
                       min="0" step="0.01" value="<?= e($room['price_per_night']) ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="capacity">รองรับ (ท่าน) *</label>
                <input type="number" class="form-control" id="capacity" name="capacity" min="1"
                       value="<?= (int)$room['capacity'] ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="available_rooms">จำนวนห้อง *</label>
                <input type="number" class="form-control" id="available_rooms" name="available_rooms" min="0"
                       value="<?= (int)$room['available_rooms'] ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="amenities">สิ่งอำนวยความสะดวก (คั่นด้วยเครื่องหมายจุลภาค ,)</label>
                <textarea class="form-control" id="amenities" name="amenities" rows="2"><?= e($room['amenities']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="description">รายละเอียดห้องพัก</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?= e($room['description']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="image_url">URL รูปภาพ (ไม่บังคับ)</label>
                <input type="text" class="form-control" id="image_url" name="image_url" maxlength="255"
                       value="<?= e($room['image_url']) ?>">
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-bh px-4">บันทึกการแก้ไข</button>
                <a href="hotel_detail.php?id=<?= (int)$room['id'] ?>" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
