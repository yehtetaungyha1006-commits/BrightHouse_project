# 🏨 The Bright House Koh Phi Phi — ระบบจองห้องพัก (PHP + MySQL)

เว็บแอปพลิเคชันสำหรับโรงแรม/ที่พัก **The Bright House Koh Phi Phi** ตั้งอยู่ที่ **เกาะพีพีดอน (Phi Phi Island) จังหวัดกระบี่**
พัฒนาด้วย PHP (PDO) + MySQL
โครงสร้างโค้ดและวิธีเขียนอ้างอิงจากไฟล์ตัวอย่างที่อาจารย์สอนในโฟลเดอร์ `C:\xampp\htdocs\test_php`
เช่น `config.php`, `session1-3.php`, `forminsert.php → insertdata.php`,
`editdata.php → editcomplete.php → deletedata.php` และ `showdata.php / searchdata.php / detail.php`

## 📌 ข้อมูลธุรกิจ (อ้างอิงจาก Facebook Page)

- **ชื่อ:** The Bright House Koh Phi Phi
- **ที่อยู่:** 9/9 หมู่ที่ 7 ตำบลอ่าวนาง อำเภอเมือง จังหวัดกระบี่ 81210
- **โทร:** 084-224-4993 / 083-217-9924
- **Facebook:** https://www.facebook.com/profile.php?id=61553560884664
- **เช็คอิน / เช็คเอาท์:** 14:00 น. / 11:00 น.
- **ประเภทห้อง:** King Room, Twin Room, King Room with Balcony, Twin Room with Balcony
- **รูปภาพ:** โลโก้ ปก และรูปห้องพัก ดึงจาก Facebook Page และเก็บไว้ใน `assets/img/` (logo.jpg, cover.jpg, entrance.jpg, room-*.jpg, gallery-*.jpg)

> หมายเหตุ: เพจ Facebook ไม่ได้ระบุอีเมล จึงเว้นช่องอีเมลของโรงแรมว่างไว้และใช้ลิงก์ Facebook เป็นช่องทางติดต่อ (แก้ไขได้ที่หน้าผู้ดูแล `hostel_info_edit.php`)

---

## ✅ ฟีเจอร์ที่มี

### 1) สมาชิก (Members)
- **สมัครสมาชิก** – `register.php` → `register_process.php` (ตรวจข้อมูลซ้ำ, เข้ารหัสรหัสผ่านด้วย `password_hash`)
- **เข้าสู่ระบบ / ออกจากระบบ** – `login.php` → `login_process.php`, `logout.php`
- **ข้อมูลส่วนตัว** – `member_detail.php` ดูข้อมูลและประวัติการจองของตัวเอง
- **แก้ไขข้อมูลตัวเอง** – `member_form_edit.php` → `member_update.php`
- **ผู้ดูแลระบบจัดการสมาชิกได้ครบ CRUD** – `members.php` (ดู/ค้นหา), `member_form_add.php` (เพิ่ม), `member_form_edit.php` (แก้ไข), `member_delete.php` (ลบ)

### 2) ข้อมูลโรงแรมและห้องพัก (Hotel & Rooms)
- **หน้าเกี่ยวกับโรงแรม** – `about.php` (รายละเอียดโรงแรม, สิ่งอำนวยความสะดวก, ข้อมูลติดต่อ, เวลาเช็คอิน/เช็คเอาท์)
- **รายการห้องพัก** – `hotels.php` (ค้นหาได้)
- **รายละเอียดห้องพัก** – `hotel_detail.php?id=`
- **ผู้ดูแลระบบจัดการห้องพักได้ครบ CRUD** – `hotel_form_add.php` (เพิ่ม), `hotel_form_edit.php` (แก้ไข), `hotel_delete.php` (ลบ)
- **แก้ไขข้อมูลโรงแรม** – `hostel_info_edit.php` (ชื่อ, คำโปรย, ที่อยู่, เบอร์โทร, อีเมล, Facebook, รายละเอียด, สิ่งอำนวยความสะดวก)

### 3) การจองโรงแรม (Bookings)
- **จองห้องพัก** – `booking_form_add.php` → `booking_insert.php` (คำนวณคืน/ราคาอัตโนมัติ, ตรวจห้องว่าง, กันจองชนกัน)
- **ดูรายการจอง** – `bookings.php` (สมาชิกเห็นเฉพาะของตัวเอง / ผู้ดูแลเห็นทั้งหมด, ค้นหา + กรองสถานะ)
- **รายละเอียดการจอง** – `booking_detail.php?id=`
- **แก้ไขการจอง** – `booking_form_edit.php` → `booking_update.php`
- **ลบ/ยกเลิกการจอง** – `booking_delete.php`
- **ผู้ดูแลระบบเปลี่ยนสถานะ** – `booking_status_update.php` (รอตรวจสอบ / ยืนยันแล้ว / เข้าพักแล้ว / เสร็จสิ้น / ยกเลิก)

---

## ☁️ Deploy บน Vercel (Docker Container Runtime)

โปรเจกต์นี้พร้อม deploy ด้วย **Docker + FrankenPHP** ผ่าน Vercel Container Runtime แล้ว:

- `Dockerfile.vercel` — PHP 8.4 + `pdo_mysql` + `mbstring` + `opcache` + CA certificates
- `Caddyfile` — เสิร์ฟที่ `/app/public` และ PHP บน port 80
- `config.php` — อ่าน `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_SSL`, `DB_SSL_CA` และใช้ session ใน MySQL (`SESSION_DRIVER=database`) อัตโนมัติบน Vercel
- `database.sql` — มีตาราง `sessions` สำหรับเก็บ session ข้าม instance

> Vercel ต่อ MySQL local (`127.0.0.1`) ไม่ได้ ต้องใช้ MySQL ภายนอก เช่น **TiDB Cloud Serverless (ฟรี, TLS)** หรือ Aiven
> อ่านขั้นตอนละเอียดทั้งหมดใน **[DEPLOYMENT.md](DEPLOYMENT.md)** (GitHub → TiDB Cloud → Vercel → Troubleshooting)

**Repo GitHub:** https://github.com/yehtetaungyha1006-commits/BrightHouse_project
**Vercel Dashboard:** https://vercel.com/yehtetaungyha1006-commits-projects

**Environment Variables ที่ต้องตั้งบน Vercel:**
`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_SSL=1`, `SESSION_DRIVER=database`

---

## 🚀 วิธีติดตั้งบน XAMPP (local)

1. คัดลอกโฟลเดอร์ `brightHostel_project` ไปไว้ที่ `C:\xampp\htdocs\brightHostel_project`
2. เปิด **XAMPP Control Panel** แล้ว Start **Apache** และ **MySQL**
3. เปิด `http://localhost/phpmyadmin`
4. กดแท็บ **Import** → เลือกไฟล์ `database.sql` → กด **Go**
5. เปิดเว็บที่ `http://localhost/brightHostel_project/`

> ค่าเชื่อมต่อเริ่มต้นอยู่ใน `config.php`:
> host `127.0.0.1`, port `3306`, user `root`, password ว่าง, database `bright_hostel`
> (สามารถเปลี่ยนผ่าน environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` ได้)

### บัญชีทดสอบ
| บทบาท | ชื่อผู้ใช้ | รหัสผ่าน |
|---|---|---|
| ผู้ดูแลระบบ | `admin` | `admin123` |
| สมาชิก | `somchai` | `123456` |
| สมาชิก | `suda` | `123456` |

---

## 🗂️ โครงสร้างไฟล์

```
brightHostel_project/
├── config.php                  # เชื่อมต่อฐานข้อมูล PDO + session + ฟังก์ชันช่วยเหลือ
├── header.php / footer.php     # ส่วนหัว/ท้ายเว็บที่ include ทุกหน้า
├── index.php                   # หน้าแรก + สรุปตัวเลข
├── about.php                   # เกี่ยวกับโรงแรม (information)
├── hotels.php                  # รายการห้องพัก + ค้นหา
├── hotel_detail.php            # รายละเอียดห้องพัก
├── login.php / login_process.php / logout.php
├── register.php / register_process.php
├── members.php                 # รายการสมาชิก (ผู้ดูแล)
├── member_detail.php           # ข้อมูลสมาชิก + ประวัติการจอง
├── member_form_add.php / member_insert.php
├── member_form_edit.php / member_update.php
├── member_delete.php
├── bookings.php                # รายการจอง + ค้นหา + กรองสถานะ
├── booking_form_add.php / booking_insert.php
├── booking_detail.php
├── booking_form_edit.php / booking_update.php
├── booking_delete.php
├── booking_status_update.php
├── hotel_form_add.php / hotel_insert.php
├── hotel_form_edit.php / hotel_update.php
├── hotel_delete.php
├── hostel_info_edit.php
├── 01_connect.php              # ทดสอบการเชื่อมต่อ
├── assets/
│   ├── css/style.css           # สไตล์เพิ่มเติม
│   └── js/booking.js           # คำนวณราคา/จำนวนคืนในฟอร์มจอง
├── database.sql           # ฐานข้อมูล + ข้อมูลตัวอย่าง
└── README.md
```

---

## 🧩 ความสอดคล้องกับโค้ดที่อาจารย์สอน

| แนวทางที่อาจารย์สอน | ใช้ในโปรเจกต์นี้ |
|---|---|
| `config.php` (PDO + `try/catch`, `ERRMODE_EXCEPTION`) | `config.php` |
| `session1-3.php` (`session_start`, `$_SESSION`) | `config.php`, `login_process.php`, `logout.php` |
| `forminsert.php → insertdata.php` (ฟอร์มแยกไฟล์ประมวลผล, ตรวจข้อมูลซ้ำก่อน INSERT) | `register.php → register_process.php`, `member_form_add.php → member_insert.php`, `hotel_form_add.php → hotel_insert.php`, `booking_form_add.php → booking_insert.php` |
| `editdata.php → editcomplete.php` (SELECT มาเติมฟอร์ม แล้ว UPDATE) | `member_form_edit.php → member_update.php`, `hotel_form_edit.php → hotel_update.php`, `booking_form_edit.php → booking_update.php` |
| `deletedata.php` (DELETE ตาม id แล้วแจ้งผล) | `member_delete.php`, `hotel_delete.php`, `booking_delete.php` |
| `showdata.php`, `searchdata.php`, `detail.php` (ตาราง, ค้นหา LIKE, JOIN) | `members.php`, `hotels.php`, `bookings.php`, `hotel_detail.php`, `member_detail.php`, `booking_detail.php` |
| `03_read_one.php`, `04_create.php`, `05_edit.php` (prepared statement / bindValue) | ทุกไฟล์ที่ติดต่อฐานข้อมูลใช้ `prepare()` + `execute()` |

---

## 🔐 หมายเหตุด้านความปลอดภัย

- ใช้ `password_hash()` / `password_verify()` สำหรับรหัสผ่านสมาชิก
- ใช้ prepared statement กับทุกคำสั่ง SQL (กัน SQL Injection)
- ใช้ `e()` (`htmlspecialchars`) ทุกครั้งที่แสดงข้อมูลจากฐานข้อมูล (กัน XSS)
- ตรวจสิทธิ์: ต้องเข้าสู่ระบบก่อนจอง, สมาชิกแก้ไข/ลบได้เฉพาะข้อมูลของตัวเอง, เฉพาะ `admin` จัดการห้องพัก/สมาชิก/สถานะการจอง
- การลบห้องพักที่มีการจองอยู่จะถูกป้องกันไว้ (FOREIGN KEY `ON DELETE RESTRICT`)
