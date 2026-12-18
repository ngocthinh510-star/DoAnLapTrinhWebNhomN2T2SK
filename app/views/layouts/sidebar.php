<?php
declare(strict_types=1);

$baseUrl           = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$currentRole       = strtolower((string) ($_SESSION['role'] ?? ''));
$currentController = strtolower((string) ($_GET['controller'] ?? $currentRole));
$currentAction     = (string) ($_GET['action'] ?? 'index');

// Giữ hỗ trợ đa ngôn ngữ & tên trung tâm từ header.php
$isEn         = (($appLang ?? 'vi') === 'en');
$sidebarTitle = $siteNameHeader ?? ($isEn ? 'Thu Khoa English Center' : 'Trung tâm tiếng Anh Thủ Khoa');
$navHeading   = $isEn ? 'Navigation' : 'Điều hướng';
$closeLabel   = $isEn ? 'Close' : 'Đóng';

$isActive = static function (string $ctrl, string $act) use ($currentController, $currentAction): string {
    return ($currentController === $ctrl && $currentAction === $act) ? 'active' : '';
};

$isPortal = in_array($currentRole, ['student', 'parent', 'teacher', 'admin'], true);

$spaceCaptions = [
    'admin'   => $isEn ? 'ADMIN SPACE' : 'ADMIN SPACE',
    'teacher' => $isEn ? 'TEACHER SPACE' : 'TEACHER SPACE',
    'student' => $isEn ? 'STUDENT SPACE' : 'STUDENT SPACE',
    'parent'  => $isEn ? 'PARENT SPACE' : 'PARENT SPACE',
];

$sectionTitles = [
    'admin'   => $isEn ? 'System Administration' : 'Quản trị hệ thống',
    'teacher' => $isEn ? 'Teaching Space' : 'Không gian giảng dạy',
    'student' => $isEn ? 'Learning Space' : 'Không gian học tập',
    'parent'  => $isEn ? 'Parent Monitoring' : 'Theo dõi học tập',
];

$menuItems = [];

if ($currentRole === 'admin') {
    $menuItems = [
        ['label' => $isEn ? 'Dashboard' : 'Tổng quan', 'controller' => 'admin', 'action' => 'index'],
        ['label' => $isEn ? 'Account Management' : 'Quản lý tài khoản', 'controller' => 'admin', 'action' => 'users'],
        ['label' => $isEn ? 'Course Management' : 'Quản lý khóa học', 'controller' => 'admin', 'action' => 'courses'],
        ['label' => $isEn ? 'Class Management' : 'Quản lý lớp học', 'controller' => 'admin', 'action' => 'classes'],
        ['label' => $isEn ? 'Permission Management' : 'Quản lý phân quyền', 'controller' => 'admin', 'action' => 'permissions'],
        ['label' => $isEn ? 'Backups' : 'Sao lưu', 'controller' => 'admin', 'action' => 'backups'],
        ['label' => $isEn ? 'System Settings' : 'Cấu hình hệ thống', 'controller' => 'admin', 'action' => 'settings'],
    ];
} elseif ($currentRole === 'teacher') {
    $menuItems = [
        ['label' => $isEn ? 'Dashboard' : 'Tổng quan', 'controller' => 'teacher', 'action' => 'index'],
        ['label' => $isEn ? 'Teaching Schedule' : 'Lịch dạy', 'controller' => 'teacher', 'action' => 'schedule'],
        ['label' => $isEn ? 'My Classes' : 'Lớp phụ trách', 'controller' => 'teacher', 'action' => 'classes'],
        ['label' => $isEn ? 'Attendance' : 'Điểm danh', 'controller' => 'teacher', 'action' => 'attendance'],
        ['label' => $isEn ? 'Scores' : 'Điểm số', 'controller' => 'teacher', 'action' => 'scores'],
    ];
} elseif ($currentRole === 'student') {
    $menuItems = [
        ['label' => $isEn ? 'Dashboard' : 'Tổng quan', 'controller' => 'student', 'action' => 'index'],
        ['label' => $isEn ? 'Schedule' : 'Thời khóa biểu', 'controller' => 'student', 'action' => 'schedule'],
        ['label' => $isEn ? 'Scores' : 'Kết quả học tập', 'controller' => 'student', 'action' => 'scores'],
        ['label' => $isEn ? 'Attendance' : 'Chuyên cần', 'controller' => 'student', 'action' => 'attendance'],
        ['label' => $isEn ? 'Tuitions' : 'Học phí', 'controller' => 'student', 'action' => 'tuitions'],
    ];
} elseif ($currentRole === 'parent') {
    $menuItems = [
        ['label' => $isEn ? 'Dashboard' : 'Tổng quan', 'controller' => 'parent', 'action' => 'index'],
        ['label' => $isEn ? "Child's Schedule" : 'Lịch học của con', 'controller' => 'parent', 'action' => 'schedule'],
        ['label' => $isEn ? "Child's Scores" : 'Bảng điểm của con', 'controller' => 'parent', 'action' => 'scores'],
        ['label' => $isEn ? "Child's Attendance" : 'Chuyên cần của con', 'controller' => 'parent', 'action' => 'attendance'],
        ['label' => $isEn ? 'Tuitions' : 'Học phí', 'controller' => 'parent', 'action' => 'tuitions'],
    ];
}

$navIcons = [
    'index'       => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/>',
    'schedule'    => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18M8 14h3M8 17h3"/>',
    'scores'      => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    'attendance'  => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 11l2 2 4-4"/>',
    'tuitions'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/>',
    'classes'     => '<path d="M4 6h16M4 12h16M4 18h10"/>',
    'users'       => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1"/><circle cx="17" cy="9" r="2.5"/><path d="M16 20v-1a4 4 0 0 1 5-3.8"/>',
    'courses'     => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5v-16Z"/><path d="M4 18h16"/>',
    'permissions' => '<path d="M12 3l7 3v6c0 5-3.2 8.4-7 9.8-3.8-1.4-7-4.8-7-9.8V6l7-3Z"/><path d="M9.5 12l1.7 1.7 3.3-3.4"/>',
    'backups'     => '<path d="M12 3v12m0 0-4-4m4 4 4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>',
    'settings'    => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>',
];
?>

<aside class="app-sidebar d-none d-lg-block p-3">
    <?php if ($isPortal): ?>
        <div class="px-2 mb-4">
            <div class="student-sidebar-brand d-flex align-items-center gap-2 mb-3">
                <span class="student-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 5.8C6.6 4.7 9.5 5.2 12 7.1V20c-2.5-1.9-5.4-2.4-8.5-1.3V5.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M20.5 5.8C17.4 4.7 14.5 5.2 12 7.1V20c2.5-1.9 5.4-2.4 8.5-1.3V5.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M12 7.2V20" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </span>
                <div>
                    <div class="fw-bold text-white">THỦ KHOA</div>
                    <div class="student-brand-caption"><?= htmlspecialchars($spaceCaptions[$currentRole] ?? 'PORTAL SPACE', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
            <div class="small" style="color:#d6e1d6"><?= $isEn ? 'Hello,' : 'Xin chào,' ?></div>
            <div class="fw-semibold text-white"><?= htmlspecialchars((string) ($_SESSION['full_name'] ?? 'Thành viên'), ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    <?php endif; ?>
    <div class="text-uppercase small fw-semibold text-secondary px-2 mb-2"><?= htmlspecialchars($navHeading . ' · ' . ($sectionTitles[$currentRole] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
    <nav class="nav flex-column gap-1">
        <?php foreach ($menuItems as $item): ?>
            <?php $href = $baseUrl . 'index.php?controller=' . urlencode($item['controller']) . '&action=' . urlencode($item['action']); ?>
            <a class="nav-link <?= $isActive($item['controller'], $item['action']) ?>"
               href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($isPortal): ?>
                    <span class="student-nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <?= $navIcons[$item['action']] ?? '<circle cx="12" cy="12" r="8"/>' ?>
                        </svg>
                    </span>
                <?php endif; ?>
                <span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>

<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title fw-bold text-primary m-0" id="mobileSidebarLabel"><?= htmlspecialchars($sidebarTitle, ENT_QUOTES, 'UTF-8') ?></h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?= htmlspecialchars($closeLabel, ENT_QUOTES, 'UTF-8') ?>"></button>
    </div>
    <div class="offcanvas-body p-3">
        <nav class="nav flex-column gap-1">
            <?php foreach ($menuItems as $item): ?>
                <?php $href = $baseUrl . 'index.php?controller=' . urlencode($item['controller']) . '&action=' . urlencode($item['action']); ?>
                <a class="nav-link <?= $isActive($item['controller'], $item['action']) ?>"
                   href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</div>
