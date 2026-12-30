<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

require_admin();

$pageTitle = 'เพิ่มห้องพัก';
require __DIR__ . '/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-1">เพิ่มห้องพักใหม่</h1>
        <p class="text-muted small mb-0">ข้อมูลห้องพักและรายละเอียดโรงแรม</p>
    </div>
    <a href="hotels.php" class="btn btn-outline-secondary">← กลับหน้ารายการห้องพัก</a>
</div>

<div class="card card-bh">
    <div class="card-body p-4">
        <form method="post" action="hotel_insert.php" class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="room_code">รหัสห้อง *</label>
                <input type="text" class="form-control" id="room_code" name="room_code" maxlength="20"
                       placeholder="เช่น BH-P03" required>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="name">ชื่อห้องพัก *</label>
                <input type="text" class="form-control" id="name" name="name" maxlength="150"
                       placeholder="เช่น King Room" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="room_type">ประเภทห้อง *</label>
                <input type="text" class="form-control" id="room_type" name="room_type" maxlength="80"
                       list="roomTypes" placeholder="เช่น Private Room" required>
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
                       min="0" step="0.01" required>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="capacity">รองรับ (ท่าน) *</label>
                <input type="number" class="form-control" id="capacity" name="capacity" min="1" value="1" required>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="available_rooms">จำนวนห้อง *</label>
                <input type="number" class="form-control" id="available_rooms" name="available_rooms" min="0" value="1" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="amenities">สิ่งอำนวยความสะดวก (คั่นด้วยเครื่องหมายจุลภาค ,)</label>
                <textarea class="form-control" id="amenities" name="amenities" rows="2"
                          placeholder="Wi-Fi ฟรี, เครื่องปรับอากาศ, ห้องน้ำในตัว"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="description">รายละเอียดห้องพัก</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="image_url">URL รูปภาพ (ไม่บังคับ)</label>
                <input type="text" class="form-control" id="image_url" name="image_url" maxlength="255"
                       placeholder="เช่น assets/img/room.jpg">
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-bh px-4">บันทึกห้องพัก</button>
                <a href="hotels.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
