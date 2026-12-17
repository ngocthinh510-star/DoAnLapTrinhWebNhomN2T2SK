<?php
declare(strict_types=1);

$baseUrl           = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$currentRole       = strtolower((string) ($_SESSION['role'] ?? ''));
$currentController = strtolower((string) ($_GET['controller'] ?? $currentRole));
$currentAction     = (string) ($_GET['action'] ?? 'index');

$isActive = static function (string $ctrl, string $act) use ($currentController, $currentAction): string {
    return ($currentController === $ctrl && $currentAction === $act) ? 'active' : '';
};

$menuItems = [];

if ($currentRole === 'admin') {
    $menuItems = [
        ['label' => 'Tổng quan', 'controller' => 'admin', 'action' => 'index'],
        ['label' => 'Quản lý tài khoản', 'controller' => 'admin', 'action' => 'users'],
        ['label' => 'Quản lý khóa học', 'controller' => 'admin', 'action' => 'courses'],
        ['label' => 'Quản lý lớp học', 'controller' => 'admin', 'action' => 'classes'],
        ['label' => 'Sao lưu', 'controller' => 'admin', 'action' => 'backups'],
        ['label' => 'Cấu hình hệ thống', 'controller' => 'admin', 'action' => 'settings'],
        ['label' => 'Quản lý phân quyền', 'controller' => 'admin', 'action' => 'permissions'],
    ];
} elseif ($currentRole === 'teacher') {
    $menuItems = [
        ['label' => 'Tổng quan', 'controller' => 'teacher', 'action' => 'index'],
        ['label' => 'Lịch dạy', 'controller' => 'teacher', 'action' => 'schedule'],
        ['label' => 'Lớp phụ trách', 'controller' => 'teacher', 'action' => 'classes'],
        ['label' => 'Điểm danh & Điểm số', 'controller' => 'teacher', 'action' => 'scores'],
    ];
} elseif ($currentRole === 'student') {
    $menuItems = [
        ['label' => 'Tổng quan', 'controller' => 'student', 'action' => 'index'],
        ['label' => 'Thời khóa biểu', 'controller' => 'student', 'action' => 'schedule'],
        ['label' => 'Kết quả học tập', 'controller' => 'student', 'action' => 'scores'],
        ['label' => 'Chuyên cần', 'controller' => 'student', 'action' => 'attendance'],
        ['label' => 'Học phí', 'controller' => 'student', 'action' => 'tuitions'],
    ];
} elseif ($currentRole === 'parent') {
    $menuItems = [
        ['label' => 'Tổng quan', 'controller' => 'parent', 'action' => 'index'],
        ['label' => 'Lịch học của con', 'controller' => 'parent', 'action' => 'schedule'],
        ['label' => 'Bảng điểm của con', 'controller' => 'parent', 'action' => 'scores'],
        ['label' => 'Chuyên cần của con', 'controller' => 'parent', 'action' => 'attendance'],
        ['label' => 'Học phí', 'controller' => 'parent', 'action' => 'tuitions'],
    ];
}
?>

<aside class="app-sidebar d-none d-lg-block p-3">
    <div class="text-uppercase small fw-semibold text-secondary px-2 mb-2">Điều hướng</div>
    <nav class="nav flex-column gap-1">
        <?php foreach ($menuItems as $item): ?>
            <?php $href = $baseUrl . 'index.php?controller=' . urlencode($item['controller']) . '&action=' . urlencode($item['action']); ?>
            <a class="nav-link <?= $isActive($item['controller'], $item['action']) ?>"
               href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>

<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title fw-bold text-primary m-0" id="mobileSidebarLabel">Trung tâm tiếng Anh Thủ Khoa</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Đóng"></button>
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