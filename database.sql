-- ฐานข้อมูลสำหรับเว็บแอปพลิเคชัน The Bright House Koh Phi Phi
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
  `facebook_url` VARCHAR(255) DEFAULT NULL,
  `check_in_time` VARCHAR(20) DEFAULT '14:00',
  `check_out_time` VARCHAR(20) DEFAULT '12:00',
  `description` TEXT,
  `facilities` TEXT,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `hostel_profile` (`id`, `hostel_name`, `tagline`, `address`, `phone`, `email`, `facebook_url`, `check_in_time`, `check_out_time`, `description`, `facilities`) VALUES
(1,
 'The Bright House Koh Phi Phi',
 'เป็นที่พักตั้งอยู่ในเกาะพีพีดอน ห่างจากท่าเรือต้นไทร 800 เมตร และห่างจากชายหาด 10 นาที',
 '9/9 หมู่ที่ 7 ตำบลอ่าวนาง อำเภอเมือง จังหวัดกระบี่ 81210',
 '084-224-4993 / 083-217-9924',
 '',
 'https://www.facebook.com/profile.php?id=61553560884664',
 '14:00 น.',
 '11:00 น.',
 'เป็นที่พักตั้งอยู่ในเกาะพีพีดอน ห่างจากท่าเรือต้นไทร 800 เมตร และห่างจากชายหาด 10 นาที ห้องพักสะอาดสไตล์มินิมอล พร้อมเครื่องปรับอากาศ เครื่องทำน้ำอุ่น ของใช้ในห้องน้ำ ตู้เย็น และ Wi-Fi ฟรี มีบริการทำความสะอาดรายวัน ระบบรักษาความปลอดภัย 24 ชั่วโมง บริการรับส่งลูกค้า ห้องปลอดบุหรี่ พร้อมระเบียงและโซนสูบบุหรี่แยก ห้องพักห่างจากทะเล 200 เมตร นอกจากนี้ยังมีบริการเรือเที่ยวรอบเกาะและดำน้ำดูปะการัง (One day trip / Half day trip) จองห้องพักหรือเรือเที่ยวเกาะได้ทางเพจ Facebook The Bright House Koh Phi Phi และ Booking.com',
 'เครื่องปรับอากาศ, เครื่องทำน้ำอุ่น, ของใช้ในห้องน้ำ, ตู้เย็น, Wi-Fi ฟรี, บริการทำความสะอาดรายวัน, ระบบรักษาความปลอดภัย 24 ชม., บริการรับส่งลูกค้า, ห้องปลอดบุหรี่, ระเบียงและโซนสูบบุหรี่แยก, บริการเรือเที่ยวเกาะและดำน้ำดูปะการัง'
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
('TBH-K01', 'King Room', 'King Room', 990.00, 2, 3, 'เครื่องปรับอากาศ, เครื่องทำน้ำอุ่น, ของใช้ในห้องน้ำ, ตู้เย็น, Wi-Fi ฟรี, เตียง King Size', 'ห้องพักสะอาดสไตล์มินิมอล เตียง King Size พร้อมเครื่องปรับอากาศ น้ำอุ่น และ Wi-Fi ฟรี', 'assets/img/room-king.jpg'),
('TBH-T01', 'Twin Room', 'Twin Room', 890.00, 2, 3, 'เครื่องปรับอากาศ, เครื่องทำน้ำอุ่น, ของใช้ในห้องน้ำ, ตู้เย็น, Wi-Fi ฟรี, เตียงเดี่ยว 2 เตียง', 'ห้องพักเตียงเดี่ยว 2 เตียง สไตล์มินิมอล สะอาด พร้อมเครื่องปรับอากาศ น้ำอุ่น และ Wi-Fi ฟรี', 'assets/img/room-twin.jpg'),
('TBH-K02', 'King Room with Balcony', 'King Room with Balcony', 1290.00, 2, 2, 'เครื่องปรับอากาศ, เครื่องทำน้ำอุ่น, ของใช้ในห้องน้ำ, ตู้เย็น, Wi-Fi ฟรี, เตียง King Size, ระเบียงส่วนตัว', 'ห้องพักเตียง King Size พร้อมระเบียงส่วนตัว บรรยากาศโปร่งสบาย', 'assets/img/room-king-balcony.jpg'),
('TBH-T02', 'Twin Room with Balcony', 'Twin Room with Balcony', 1190.00, 2, 2, 'เครื่องปรับอากาศ, เครื่องทำน้ำอุ่น, ของใช้ในห้องน้ำ, ตู้เย็น, Wi-Fi ฟรี, เตียงเดี่ยว 2 เตียง, ระเบียงส่วนตัว', 'ห้องพักเตียงเดี่ยว 2 เตียง พร้อมระเบียงส่วนตัว', 'assets/img/room-twin-balcony.jpg');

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
('admin', 'ผู้ดูแลระบบ The Bright House Koh Phi Phi', 'admin@thebrighthouse.local', '084-224-4993', '$2y$10$gMiqLAcIkoc0MxsNJraD4uRJojsLeMrVsM9ndXMLRAv2uCtJmP/Q6', 'admin', '9/9 หมู่ที่ 7 ตำบลอ่าวนาง อำเภอเมือง จังหวัดกระบี่ 81210'),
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
('BH-202612-001', 2, 4, '2026-12-31', '2027-01-02', 2, 1, 2, 2380.00, 'confirmed', 'ขอห้องชั้นสูงและเช็คอินช่วงบ่าย'),
('BH-202612-002', 3, 2, '2027-01-05', '2027-01-08', 1, 1, 3, 2670.00, 'pending', 'ขอห้องเงียบและเช็คอินช่วงบ่าย'),
('BH-202612-003', 2, 3, '2027-01-10', '2027-01-11', 2, 1, 1, 1290.00, 'confirmed', 'เข้าพักคู่ 2 ท่าน');

-- --------------------------------------------------------
-- 5. ตารางเก็บ session (ใช้เมื่อ deploy บน Vercel / หลาย instance)
-- --------------------------------------------------------
CREATE TABLE `sessions` (
  `id` VARCHAR(128) NOT NULL PRIMARY KEY,
  `data` MEDIUMBLOB NOT NULL,
  `last_activity` INT UNSIGNED NOT NULL,
  KEY `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
