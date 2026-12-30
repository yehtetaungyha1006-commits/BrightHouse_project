-- ฐานข้อมูลสำหรับเว็บแอปพลิเคชัน Bright Hostel
-- นำเข้าไฟล์นี้ผ่าน phpMyAdmin (Import -> เลือกไฟล์ bright_hostel.sql -> Go)

CREATE DATABASE IF NOT EXISTS `bright_hostel`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `bright_hostel`;

-- --------------------------------------------------------
-- 1. ตารางข้อมูลทั่วไปของโรงแรม (hostel_profile)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `members`;
DROP TABLE IF EXISTS `hotel_info`;
DROP TABLE IF EXISTS `hostel_profile`;
DROP TABLE IF EXISTS `sessions`;

CREATE TABLE `hostel_profile` (
  `id` INT NOT NULL PRIMARY KEY,
  `hostel_name` VARCHAR(150) NOT NULL,
  `tagline` VARCHAR(255) DEFAULT NULL,
  `address` TEXT,
  `phone` VARCHAR(50) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `check_in_time` VARCHAR(20) DEFAULT '14:00',
  `check_out_time` VARCHAR(20) DEFAULT '12:00',
  `description` TEXT,
  `facilities` TEXT,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `hostel_profile` (`id`, `hostel_name`, `tagline`, `address`, `phone`, `email`, `check_in_time`, `check_out_time`, `description`, `facilities`) VALUES
(1,
 'Bright Hostel',
 'ที่พักสไตล์อบอุ่น สว่าง สะอาด ริมทะเลเกาะพีพีสำหรับนักเดินทางทุกคน',
 'หาดต้นไทร เกาะพีพีดอน หมู่ที่ 7 ตำบลอ่าวนาง อำเภอเมือง จังหวัดกระบี่ 81000',
 '075-601-234',
 'contact@brighthostel.com',
 '14:00 น.',
 '12:00 น.',
 'Bright Hostel ให้บริการทั้งห้องพักรวม (Dormitory) สำหรับนักเดินทางเดี่ยว และห้องพักส่วนตัวสำหรับคู่รักหรือครอบครัว บรรยากาศเป็นกันเอง ตั้งอยู่บนเกาะพีพีดอน ใกล้หาดต้นไทรและท่าเรือ เดินทางสะดวกด้วยเรือจากท่าเรือคลองจิหลาด จังหวัดกระบี่ หรือท่าเรือรัษฎา จังหวัดภูเก็ต พร้อมพื้นที่ส่วนกลางและมุมกาแฟเปิดให้บริการตลอดวัน',
 'Free Wi-Fi ความเร็วสูง, อาหารเช้าฟรี, พื้นที่ Co-working Space, ตู้ล็อกเกอร์ส่วนตัว, เครื่องซักผ้าหยอดเหรียญ, แผนกต้อนรับ 24 ชั่วโมง, ระบบคีย์การ์ด, มุมกาแฟและชาฟรี'
);

-- --------------------------------------------------------
-- 2. ตารางข้อมูลห้องพัก / รายละเอียดโรงแรม (hotel_info)
-- --------------------------------------------------------
CREATE TABLE `hotel_info` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `room_code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `room_type` VARCHAR(80) NOT NULL,
  `price_per_night` DECIMAL(10,2) NOT NULL,
  `capacity` INT NOT NULL DEFAULT 1,
  `available_rooms` INT NOT NULL DEFAULT 1,
  `amenities` TEXT,
  `description` TEXT,
  `image_url` VARCHAR(255) DEFAULT '',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `hotel_info` (`room_code`, `name`, `room_type`, `price_per_night`, `capacity`, `available_rooms`, `amenities`, `description`, `image_url`) VALUES
('BH-D01', 'Bright Mixed Dorm (4 Beds)', 'Dormitory', 450.00, 1, 8, 'เตียงสองชั้นพร้อมม่านบังตา, ปลั๊กไฟและโคมไฟส่วนตัว, ล็อกเกอร์, Wi-Fi ฟรี, เครื่องปรับอากาศ', 'เตียงพักรวมชาย-หญิงขนาด 4 เตียง สะอาด โปร่งสบาย เหมาะสำหรับนักเดินทางที่ต้องการประหยัดงบและพบปะเพื่อนใหม่', ''),
('BH-D02', 'Bright Female Dorm (6 Beds)', 'Dormitory', 420.00, 1, 6, 'เฉพาะผู้เข้าพักหญิง, ม่านส่วนตัว, กระจกแต่งหน้า, ไดร์เป่าผม, ล็อกเกอร์คีย์การ์ด, Wi-Fi ฟรี', 'ห้องพักรวมสำหรับผู้หญิงโดยเฉพาะ เพิ่มความเป็นส่วนตัวและความปลอดภัยด้วยระบบล็อกประตูคีย์การ์ด', ''),
('BH-P01', 'Cozy Twin Private Room', 'Private Room', 1290.00, 2, 4, 'เตียงเดี่ยว 2 เตียง, ห้องน้ำในตัว, Smart TV, ตู้เย็น, กาต้มน้ำ, Wi-Fi ฟรี', 'ห้องพักส่วนตัว 2 เตียงเดี่ยว ตกแต่งโทนสว่างอบอุ่น เหมาะสำหรับเพื่อนสนิทหรือนักเดินทางคู่', ''),
('BH-P02', 'Bright Queen Deluxe', 'Private Room', 1590.00, 2, 5, 'เตียง Queen Size, ห้องน้ำในตัว, โต๊ะทำงาน, ระเบียงวิวทะเล, เครื่องทำน้ำอุ่น, อาหารเช้าฟรี', 'ห้องพักส่วนตัวระดับดีลักซ์พร้อมระเบียงรับแสงธรรมชาติ เตียงนุ่มสบาย เหมาะสำหรับการพักผ่อนอย่างแท้จริง', ''),
('BH-F01', 'Family Quad Room', 'Family Room', 2490.00, 4, 3, 'เตียง Queen 2 เตียง, ห้องน้ำในตัวกว้างขวาง, TV 50 นิ้ว, ตู้เย็นใหญ่, อาหารเช้าสำหรับ 4 ท่าน', 'ห้องพักสำหรับครอบครัวหรือกลุ่มเพื่อน รองรับสูงสุด 4 ท่าน พื้นที่ใช้สอยกว้างขวางไม่อึดอัด', ''),
('BH-S01', 'Bright Sky Suite', 'Suite', 3290.00, 3, 2, 'เตียง King Size + โซฟาเบด, อ่างอาบน้ำ, มุมนั่งเล่น, วิวพาโนรามา, เครื่องชงกาแฟ, อาหารเช้าฟรี', 'ห้องสวีทชั้นบนสุดพร้อมวิวทะเลแบบพาโนรามา ตกแต่งสไตล์มินิมอลอบอุ่น พร้อมสิ่งอำนวยความสะดวกครบครัน', '');

-- --------------------------------------------------------
-- 3. ตารางสมาชิก (members)
-- บัญชีตัวอย่าง:
--   admin   / admin123 (ผู้ดูแลระบบ)
--   somchai / 123456   (สมาชิก)
--   suda    / 123456   (สมาชิก)
-- --------------------------------------------------------
CREATE TABLE `members` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(30) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('member', 'admin') NOT NULL DEFAULT 'member',
  `address` TEXT,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `members` (`username`, `full_name`, `email`, `phone`, `password_hash`, `role`, `address`) VALUES
('admin', 'ผู้ดูแลระบบ Bright Hostel', 'admin@brighthostel.com', '075-601-234', '$2y$10$gMiqLAcIkoc0MxsNJraD4uRJojsLeMrVsM9ndXMLRAv2uCtJmP/Q6', 'admin', 'หาดต้นไทร เกาะพีพีดอน จังหวัดกระบี่'),
('somchai', 'สมชาย ใจดี', 'somchai@example.com', '081-234-5678', '$2y$10$hg5NRMtaA9CtqsT6NKyIN.CjYna66aEzRc0tU99Ey/VlpiFHfWiVy', 'member', '45 ถนนเพชรเกษม บางแค กรุงเทพฯ'),
('suda', 'สุดา รักเดินทาง', 'suda@example.com', '089-876-5432', '$2y$10$hg5NRMtaA9CtqsT6NKyIN.CjYna66aEzRc0tU99Ey/VlpiFHfWiVy', 'member', '99 หมู่ 4 อ.เมือง เชียงใหม่');

-- --------------------------------------------------------
-- 4. ตารางการจองโรงแรม (bookings)
-- --------------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `booking_code` VARCHAR(30) NOT NULL UNIQUE,
  `member_id` INT NOT NULL,
  `room_id` INT NOT NULL,
  `check_in` DATE NOT NULL,
  `check_out` DATE NOT NULL,
  `guests` INT NOT NULL DEFAULT 1,
  `rooms_booked` INT NOT NULL DEFAULT 1,
  `nights` INT NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `status` ENUM('pending', 'confirmed', 'checked_in', 'completed', 'cancelled') NOT NULL DEFAULT 'confirmed',
  `note` TEXT,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_bookings_member` FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookings_room` FOREIGN KEY (`room_id`) REFERENCES `hotel_info`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bookings` (`booking_code`, `member_id`, `room_id`, `check_in`, `check_out`, `guests`, `rooms_booked`, `nights`, `total_price`, `status`, `note`) VALUES
('BH-202612-001', 2, 4, '2026-12-31', '2027-01-02', 2, 1, 2, 3180.00, 'confirmed', 'ขอห้องชั้นสูงและเช็คอินช่วงบ่าย'),
('BH-202612-002', 3, 2, '2027-01-05', '2027-01-08', 1, 1, 3, 1260.00, 'pending', 'ต้องการเตียงล่างใกล้ปลั๊กไฟ'),
('BH-202612-003', 2, 5, '2027-01-10', '2027-01-11', 4, 1, 1, 2490.00, 'confirmed', 'มากับครอบครัว 4 คน');

-- --------------------------------------------------------
-- 5. ตารางเก็บ session (ใช้เมื่อ deploy บน Vercel / หลาย instance)
-- --------------------------------------------------------
CREATE TABLE `sessions` (
  `id` VARCHAR(128) NOT NULL PRIMARY KEY,
  `data` MEDIUMBLOB NOT NULL,
  `last_activity` INT UNSIGNED NOT NULL,
  KEY `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
