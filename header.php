<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'The Bright House Koh Phi Phi';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | The Bright House Koh Phi Phi</title>
    <link rel="icon" type="image/jpeg" href="assets/img/logo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        :root {
            --bh-primary: #d97706;
            --bh-primary-dark: #b45309;
            --bh-primary-soft: #fef3c7;
            --bh-dark: #1e293b;
            --bh-bg: #f8fafc;
        }
        body {
            font-family: 'Noto Sans Thai', system-ui, -apple-system, sans-serif;
            background-color: var(--bh-bg);
            color: var(--bh-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-bh {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.15);
        }
        .navbar-bh .navbar-brand {
            font-weight: 700;
            color: #fbbf24 !important;
            letter-spacing: 0.3px;
        }
        .navbar-bh .nav-link {
            color: #e2e8f0 !important;
            font-weight: 500;
            padding: 0.5rem 0.9rem !important;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .navbar-bh .nav-link:hover,
        .navbar-bh .nav-link.active {
            color: #fbbf24 !important;
            background-color: rgba(251, 191, 36, 0.12);
        }
        .hero-bh {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.68) 48%, rgba(15, 23, 42, 0.38) 100%),
                        url('assets/img/cover.jpg') center / cover no-repeat;
            color: #fff;
            border-radius: 1rem;
            padding: 2.75rem 2.25rem;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);
        }
        .card-bh {
            border: 1px solid #e2e8f0;
            border-radius: 0.9rem;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .card-bh:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        }
        .btn-bh {
            background-color: var(--bh-primary);
            border-color: var(--bh-primary);
            color: #fff;
            font-weight: 500;
        }
        .btn-bh:hover {
            background-color: var(--bh-primary-dark);
            border-color: var(--bh-primary-dark);
            color: #fff;
        }
        .btn-outline-bh {
            border-color: var(--bh-primary);
            color: var(--bh-primary-dark);
            font-weight: 500;
        }
        .btn-outline-bh:hover {
            background-color: var(--bh-primary);
            color: #fff;
        }
        .room-banner {
            height: 140px;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-top-left-radius: 0.9rem;
            border-top-right-radius: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #92400e;
            font-weight: 700;
            font-size: 1.15rem;
        }
        .stat-card {
            border-left: 4px solid var(--bh-primary);
        }
        main {
            flex: 1;
        }
        footer.footer-bh {
            background-color: #1e293b;
            color: #cbd5e1;
            margin-top: 3rem;
        }
        .table thead th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: 600;
            white-space: nowrap;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-bh sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="assets/img/logo.jpg" alt="The Bright House Koh Phi Phi" class="bh-logo">
            <span class="bh-brand-text">The Bright House <small class="bh-brand-sub">KOH PHI PHI</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">หน้าแรก</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">เกี่ยวกับโรงแรม</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentPage, ['hotels.php','hotel_detail.php','hotel_form_add.php','hotel_form_edit.php','hostel_info_edit.php'], true) ? 'active' : '' ?>" href="hotels.php">ข้อมูลโรงแรม &amp; ห้องพัก</a>
                </li>
                <?php if (is_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($currentPage, ['bookings.php','booking_detail.php','booking_form_add.php','booking_form_edit.php'], true) ? 'active' : '' ?>" href="bookings.php">การจองโรงแรม</a>
                    </li>
                <?php endif; ?>
                <?php if (is_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($currentPage, ['members.php','member_detail.php','member_form_edit.php','member_form_add.php'], true) ? 'active' : '' ?>" href="members.php">จัดการสมาชิก</a>
                    </li>
                <?php elseif (is_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($currentPage, ['member_detail.php','member_form_edit.php'], true) ? 'active' : '' ?>" href="member_detail.php?id=<?= (int)$_SESSION['member_id'] ?>">ข้อมูลส่วนตัว</a>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if (is_logged_in()): ?>
                    <span class="text-light small">
                        สวัสดี, <strong class="text-warning"><?= e($_SESSION['member_name'] ?? '') ?></strong>
                        <?php if (is_admin()): ?><span class="badge bg-warning text-dark ms-1">ผู้ดูแลระบบ</span><?php endif; ?>
                    </span>
                    <a href="logout.php" class="btn btn-sm btn-outline-light">ออกจากระบบ</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline-light">เข้าสู่ระบบ</a>
                    <a href="register.php" class="btn btn-sm btn-warning fw-semibold">สมัครสมาชิก</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container py-4">
<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= e($_SESSION['flash_success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= e($_SESSION['flash_error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>
