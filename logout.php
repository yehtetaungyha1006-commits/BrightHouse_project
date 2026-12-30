<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

// ล้างค่า session ทั้งหมด (ตามรูปแบบ session2.php ที่ใช้ session_destroy)
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
}
session_destroy();

// เริ่ม session ใหม่เพื่อแสดงข้อความแจ้งเตือน
session_start();
flash_success('ออกจากระบบเรียบร้อยแล้ว');
redirect('index.php');
