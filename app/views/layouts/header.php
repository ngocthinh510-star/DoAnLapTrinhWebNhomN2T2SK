<?php
declare(strict_types=1);

if (defined('BASE_URL')) {
    $baseUrl = rtrim((string) BASE_URL, '/') . '/';
} elseif (!isset($baseUrl) || $baseUrl === '') {
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    if (preg_match('#^(.*?/public)/#', $scriptName, $matches)) {
        $baseUrl = $matches[1] . '/';
    } else {
        $rootPath = preg_replace('#/(app|views|controllers|models|core)(/.*)?$#', '', $scriptName) ?: '';
        $baseUrl = ($rootPath !== '' ? $rootPath : '') . '/public/';
    }
} else {
    $baseUrl = rtrim((string) $baseUrl, '/') . '/';
}

// Đọc cấu hình chung & ngôn ngữ từ bảng system_settings
$sysSettings = [];
try {
    global $pdo;
    $sysConn = $pdo ?? (class_exists('Database') ? (new Database())->getConnection() : null);
    if ($sysConn instanceof PDO) {
        $stmtSys = $sysConn->query("
            SELECT setting_key, setting_value
            FROM system_settings
            WHERE setting_key IN ('language', 'timezone', 'site_name', 'center_name', 'date_format')
        ");
        if ($stmtSys !== false) {
            while ($row = $stmtSys->fetch(PDO::FETCH_ASSOC)) {
                $key = (string) ($row['setting_key'] ?? '');
                if ($key !== '') {
                    $sysSettings[$key] = trim((string) ($row['setting_value'] ?? ''));
                }
            }
        }
    }
} catch (Throwable $e) {
    // Giữ nguyên mặc định nếu lỗi DB
}

$appLang = (($sysSettings['language'] ?? 'vi') === 'en') ? 'en' : 'vi';
$appTimezone = $sysSettings['timezone'] ?? 'Asia/Ho_Chi_Minh';
if ($appTimezone !== '' && in_array($appTimezone, timezone_identifiers_list(), true)) {
    date_default_timezone_set($appTimezone);
}

$siteNameHeader = ($sysSettings['site_name'] ?? '') !== ''
    ? $sysSettings['site_name']
    : (($sysSettings['center_name'] ?? '') !== '' ? $sysSettings['center_name'] : 'Trung tâm tiếng Anh Thủ Khoa');

$pageTitle = $pageTitle ?? ($appLang === 'en'
    ? 'Management System - ' . $siteNameHeader
    : 'Hệ thống Quản lý - ' . $siteNameHeader);

$fullName = (string) ($_SESSION['full_name'] ?? $_SESSION['username'] ?? ($appLang === 'en' ? 'User' : 'Người dùng'));
$role     = strtolower((string) ($_SESSION['role'] ?? ''));

$roleLabels = $appLang === 'en'
    ? [
        'admin'   => 'Administrator',
        'teacher' => 'Teacher',
        'student' => 'Student',
        'parent'  => 'Parent',
    ]
    : [
        'admin'   => 'Quản trị viên',
        'teacher' => 'Giáo viên',
        'student' => 'Học viên',
        'parent'  => 'Phụ huynh',
    ];
$roleLabel = $roleLabels[$role] ?? ($appLang === 'en' ? 'Member' : 'Thành viên');

$isPortal    = in_array($role, ['student', 'parent', 'teacher', 'admin'], true);
$txtBrandSub = $appLang === 'en' ? 'English Center' : 'Trung tâm tiếng Anh';
$txtNotif    = $appLang === 'en' ? 'Notifications' : 'Thông báo khẩn';
$txtLogout   = $appLang === 'en' ? 'Logout' : 'Đăng xuất';
$txtMenu     = $appLang === 'en' ? 'Menu' : 'Menu';

$homeHref  = $baseUrl . 'index.php?controller=' . ($role !== '' ? urlencode($role) : 'auth') . '&action=' . ($role !== '' ? 'index' : 'login');
$csrfField = class_exists('CsrfMiddleware') && method_exists('CsrfMiddleware', 'field')
    ? CsrfMiddleware::field()
    : '<input type="hidden" name="csrf_token" value="' . htmlspecialchars((string) ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8') . '">';
?>
<!DOCTYPE html>
<html lang="<?= $appLang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if ($isPortal): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl . 'assets/css/student.css', ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl . 'assets/css/student-icon-fix.css', ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <style>
        :root {
            --bg-app: #f4f7fb;
            --bg-surface: #ffffff;
            --border-subtle: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --accent-blue: #2563eb;
            --accent-blue-soft: #eff6ff;
        }
        body {
            background-color: var(--bg-app);
            color: var(--text-main);
            font-size: 0.95rem;
        }
        .app-topbar {
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            min-height: 60px;
        }
        .app-sidebar {
            width: 250px;
            min-height: calc(100vh - 60px);
            background-color: var(--bg-surface);
            border-right: 1px solid var(--border-subtle);
        }
        .app-sidebar .nav-link {
            color: var(--text-main);
            border-radius: 8px;
            padding: 0.55rem 0.85rem;
            font-weight: 500;
        }
        .app-sidebar .nav-link:hover {
            background-color: var(--bg-app);
            color: var(--accent-blue);
        }
        .app-sidebar .nav-link.active {
            background-color: var(--accent-blue-soft);
            color: var(--accent-blue);
            font-weight: 600;
        }
        .app-footer {
            background-color: var(--bg-surface);
            border-top: 1px solid var(--border-subtle);
            color: var(--text-muted);
        }
        .card-clean {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
        }
        .student-portal .nav-tabs .nav-link {
            color: #5b6b5f;
            border-color: transparent;
        }
        .student-portal .nav-tabs .nav-link:hover {
            color: #1e3529;
            border-color: #dce4da;
            background: #f2f5f0;
        }
        .student-portal .nav-tabs .nav-link.active {
            color: #1e3529;
            background: #fff;
            border-color: #dfe6dc #dfe6dc #fff;
            font-weight: 700;
        }
        .student-portal .btn-outline-primary {
            --bs-btn-color: #2d4f3e;
            --bs-btn-border-color: #2d4f3e;
            --bs-btn-hover-bg: #2d4f3e;
            --bs-btn-hover-border-color: #2d4f3e;
            --bs-btn-hover-color: #fff;
            --bs-btn-active-bg: #1e3529;
            --bs-btn-active-border-color: #1e3529;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 <?= $isPortal ? 'student-portal' : '' ?>">
<header class="app-topbar sticky-top d-flex align-items-center px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
        <?php if ($role !== ''): ?>
            <button class="btn btn-outline-primary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                <?= htmlspecialchars($txtMenu, ENT_QUOTES, 'UTF-8') ?>
            </button>
        <?php endif; ?>
        <a href="<?= htmlspecialchars($homeHref, ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none d-flex align-items-center gap-2 student-brand-link">
            <?php if ($isPortal): ?>
                <span class="student-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 5.8C6.6 4.7 9.5 5.2 12 7.1V20c-2.5-1.9-5.4-2.4-8.5-1.3V5.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M20.5 5.8C17.4 4.7 14.5 5.2 12 7.1V20c2.5-1.9 5.4-2.4 8.5-1.3V5.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M12 7.2V20" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </span>
                <span class="student-brand-name">THỦ KHOA</span>
                <span class="text-secondary small d-none d-sm-inline student-brand-divider">| <?= htmlspecialchars($txtBrandSub, ENT_QUOTES, 'UTF-8') ?></span>
            <?php else: ?>
                <span class="fw-bold text-primary">THỦ KHOA</span>
                <span class="text-secondary small d-none d-sm-inline">| <?= htmlspecialchars($txtBrandSub, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </a>
    </div>

    <?php if ($role !== ''): ?>
        <?php
        $unreadNotifCount = 0;
        $notifUserId = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
        if ($notifUserId > 0) {
            $notifModelPath = dirname(__DIR__, 2) . '/models/NotificationModel.php';
            if (file_exists($notifModelPath)) {
                require_once $notifModelPath;
                global $pdo;
                $notifConn = $pdo ?? (class_exists('Database') ? (new Database())->getConnection() : null);
                if ($notifConn instanceof PDO) {
                    try {
                        $notifModel = new NotificationModel($notifConn);
                        $unreadNotifCount = $notifModel->getUnreadCount($notifUserId);
                    } catch (Throwable $e) {
                        $unreadNotifCount = 0;
                    }
                }
            }
        }
        ?>
        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="<?= htmlspecialchars($baseUrl . 'index.php?controller=notification&action=index', ENT_QUOTES, 'UTF-8') ?>"
               class="btn btn-sm btn-light border position-relative d-flex align-items-center justify-content-center"
               style="width: 36px; height: 36px;"
               title="<?= htmlspecialchars($txtNotif, ENT_QUOTES, 'UTF-8') ?>">
                <span style="font-size: 1.05rem;">🔔</span>
                <?php if ($unreadNotifCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size: 0.65rem;">
                        <?= $unreadNotifCount > 9 ? '9+' : $unreadNotifCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <div class="text-end lh-sm">
                <div class="fw-semibold small"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></div>
                <span class="badge rounded-pill text-bg-light border text-primary"><?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <form method="POST" action="<?= htmlspecialchars($baseUrl . 'index.php?controller=auth&action=logout', ENT_QUOTES, 'UTF-8') ?>" class="m-0">
                <?= $csrfField ?>
                <button type="submit" class="btn btn-sm btn-outline-secondary"><?= htmlspecialchars($txtLogout, ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        </div>
    <?php endif; ?>
</header>

<div class="d-flex flex-grow-1">
<?php if ($role !== ''): ?>
    <?php require __DIR__ . '/sidebar.php'; ?>
<?php endif; ?>

<main class="flex-grow-1 p-3 p-lg-4">
