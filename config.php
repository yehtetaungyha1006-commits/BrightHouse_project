<?php
declare(strict_types=1);

// ---------------------------------------------------------------
// ตั้งค่าการเชื่อมต่อฐานข้อมูล (ตามรูปแบบไฟล์ config.php ที่อาจารย์สอน)
// รองรับ environment variables สำหรับ deploy บน Vercel / Docker
// ---------------------------------------------------------------
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'bright_hostel';
$user = getenv('DB_USER') ?: 'root'; // local lab only
$pass = getenv('DB_PASS') ?: '';     // local lab only
$dsn  = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// เปิด TLS ให้ฐานข้อมูลภายนอก (เช่น TiDB Cloud / Aiven) เมื่อตั้ง DB_SSL=1
$sslMode = strtolower(trim((string)(getenv('DB_SSL') ?: '')));
if (in_array($sslMode, ['1', 'true', 'yes', 'require', 'on'], true)) {
    $caFile = trim((string)(getenv('DB_SSL_CA') ?: ''));
    if ($caFile === '') {
        foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/ssl/cert.pem'] as $candidate) {
            if (is_file($candidate)) {
                $caFile = $candidate;
                break;
            }
        }
    }
    if ($caFile !== '' && is_file($caFile)) {
        $pdoOptions[PDO::MYSQL_ATTR_SSL_CA] = $caFile;
    }
    $pdoOptions[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = ((string)(getenv('DB_SSL_VERIFY') ?: '1')) !== '0';
}

try {
    $pdo = new PDO($dsn, $user, $pass, $pdoOptions);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Database connection failed. กรุณาตรวจสอบว่าเปิด MySQL และนำเข้าไฟล์ database.sql ใน phpMyAdmin แล้ว');
}

// ---------------------------------------------------------------
// Session: ใช้ไฟล์บน XAMPP ตามปกติ แต่บน Vercel ใช้ MySQL
// (บน Vercel ไฟล์ session ไม่ถูกแชร์ระหว่าง instance)
// ---------------------------------------------------------------
if (!class_exists('DatabaseSessionHandler')) {
    class DatabaseSessionHandler implements SessionHandlerInterface, SessionUpdateTimestampHandlerInterface
    {
        public function __construct(private PDO $pdo)
        {
        }

        public function open(string $path, string $name): bool
        {
            return true;
        }

        public function close(): bool
        {
            return true;
        }

        public function read(string $id): string|false
        {
            $stmt = $this->pdo->prepare('SELECT data FROM sessions WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => $id]);
            $data = $stmt->fetchColumn();
            return $data === false ? '' : (string)$data;
        }

        public function write(string $id, string $data): bool
        {
            $stmt = $this->pdo->prepare(
                'INSERT INTO sessions (id, data, last_activity)
                 VALUES (:id, :data, :last_activity)
                 ON DUPLICATE KEY UPDATE data = VALUES(data), last_activity = VALUES(last_activity)'
            );
            return $stmt->execute([
                'id' => $id,
                'data' => $data,
                'last_activity' => time(),
            ]);
        }

        public function destroy(string $id): bool
        {
            $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = :id');
            return $stmt->execute(['id' => $id]);
        }

        public function gc(int $max_lifetime): int|false
        {
            $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE last_activity < :cutoff');
            $stmt->execute(['cutoff' => time() - $max_lifetime]);
            return $stmt->rowCount();
        }

        public function validateId(string $id): bool
        {
            $stmt = $this->pdo->prepare('SELECT 1 FROM sessions WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => $id]);
            return (bool)$stmt->fetchColumn();
        }

        public function updateTimestamp(string $id, string $data): bool
        {
            $stmt = $this->pdo->prepare('UPDATE sessions SET last_activity = :last_activity WHERE id = :id');
            return $stmt->execute(['last_activity' => time(), 'id' => $id]);
        }
    }
}

$sessionDriver = strtolower(trim((string)(getenv('SESSION_DRIVER') ?: '')));
if ($sessionDriver === '' && getenv('VERCEL')) {
    $sessionDriver = 'database';
}

if ($sessionDriver === 'database') {
    try {
        // ถ้ายังไม่มีตาราง sessions ให้สร้างอัตโนมัติ (idempotent)
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS sessions (
                id VARCHAR(128) NOT NULL PRIMARY KEY,
                data MEDIUMBLOB NOT NULL,
                last_activity INT UNSIGNED NOT NULL,
                KEY idx_sessions_last_activity (last_activity)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
        session_set_save_handler(new DatabaseSessionHandler($pdo), true);
        ini_set('session.gc_probability', '1');
        ini_set('session.gc_divisor', '100');
    } catch (Throwable $e) {
        error_log('Database session fallback: ' . $e->getMessage());
    }
}

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || getenv('VERCEL');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (bool)$isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ฟังก์ชันป้องกัน XSS เวลาแสดงผลข้อมูลจากฐานข้อมูล
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// ฟังก์ชันแปลงสถานะการจองเป็นภาษาไทยและสี Badge
function booking_status_badge(string $status): string
{
    return match ($status) {
        'pending'    => '<span class="badge bg-warning text-dark">รอตรวจสอบ</span>',
        'confirmed'  => '<span class="badge bg-success">ยืนยันแล้ว</span>',
        'checked_in' => '<span class="badge bg-primary">เข้าพักแล้ว</span>',
        'completed'  => '<span class="badge bg-secondary">เสร็จสิ้น</span>',
        'cancelled'  => '<span class="badge bg-danger">ยกเลิก</span>',
        default      => '<span class="badge bg-light text-dark">' . e($status) . '</span>',
    };
}

// ---------------------------------------------------------------
// Flash message (ข้อความแจ้งเตือนหลัง redirect)
// ---------------------------------------------------------------
function flash_success(string $message): void
{
    $_SESSION['flash_success'] = $message;
}

function flash_error(string $message): void
{
    $_SESSION['flash_error'] = $message;
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// ---------------------------------------------------------------
// ระบบสมาชิก / สิทธิ์การใช้งาน (ตามรูปแบบ session1-3.php)
// ---------------------------------------------------------------
function is_logged_in(): bool
{
    return !empty($_SESSION['member_id']);
}

function is_admin(): bool
{
    return is_logged_in() && (($_SESSION['member_role'] ?? '') === 'admin');
}

function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION['login_next'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
        flash_error('กรุณาเข้าสู่ระบบก่อนใช้งาน');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        flash_error('หน้านี้สำหรับผู้ดูแลระบบเท่านั้น');
        redirect('index.php');
    }
}

// ---------------------------------------------------------------
// ฟังก์ชันช่วยเหลือ về วันที่และการจองโรงแรม
// ---------------------------------------------------------------
function valid_date(string $value): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function nights_between(string $checkIn, string $checkOut): int
{
    $in  = new DateTime($checkIn);
    $out = new DateTime($checkOut);
    return (int)$in->diff($out)->days;
}

// นับจำนวนห้องที่ถูกจองแล้วในช่วงวันที่กำหนด (สถานะที่ยังไม่ยกเลิก)
function reserved_rooms(PDO $pdo, int $roomId, string $checkIn, string $checkOut, ?int $excludeBookingId = null): int
{
    $sql = "SELECT COALESCE(SUM(rooms_booked), 0) AS total
            FROM bookings
            WHERE room_id = :room_id
              AND status IN ('pending', 'confirmed', 'checked_in')
              AND check_in < :check_out
              AND check_out > :check_in";
    if ($excludeBookingId !== null) {
        $sql .= " AND id <> :exclude_id";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':room_id', $roomId, PDO::PARAM_INT);
    $stmt->bindValue(':check_in', $checkIn);
    $stmt->bindValue(':check_out', $checkOut);
    if ($excludeBookingId !== null) {
        $stmt->bindValue(':exclude_id', $excludeBookingId, PDO::PARAM_INT);
    }
    $stmt->execute();
    return (int)$stmt->fetchColumn();
}

function available_rooms_for(PDO $pdo, array $room, string $checkIn, string $checkOut, ?int $excludeBookingId = null): int
{
    $reserved = reserved_rooms($pdo, (int)$room['id'], $checkIn, $checkOut, $excludeBookingId);
    return max(0, (int)$room['available_rooms'] - $reserved);
}

function new_booking_code(): string
{
    return 'BH-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
}

// ตรวจสอบช่วงวันที่สำหรับฟอร์มจอง (คืนข้อความ error หรือค่าว่างถ้าถูกต้อง)
function validate_booking_dates(string $checkIn, string $checkOut, bool $checkToday = true): string
{
    if (!valid_date($checkIn) || !valid_date($checkOut)) {
        return 'กรุณาเลือกวันที่ให้ถูกต้อง';
    }
    if ($checkToday && $checkIn < date('Y-m-d')) {
        return 'วันที่เช็คอินต้องไม่เป็นวันที่ผ่านมาแล้ว';
    }
    if ($checkOut <= $checkIn) {
        return 'วันที่เช็คเอาท์ต้องมากกว่าวันที่เช็คอิน';
    }
    return '';
}
?>
