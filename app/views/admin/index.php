<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$stats = is_array($stats ?? null) ? $stats : [];
$usersCount   = (int) ($stats['users'] ?? $usersCount ?? 0);
$coursesCount = (int) ($stats['courses'] ?? $coursesCount ?? 0);
$classesCount = (int) ($stats['classes'] ?? $classesCount ?? 0);
$adminName    = (string) ($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Quản trị viên');
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">QUẢN TRỊ HỆ THỐNG</div>
        <h1 class="student-title mb-1">Tổng quan quản trị viên</h1>
        <p class="student-subtitle mb-0">Xin chào, <strong><?= $e($adminName) ?></strong></p>
    </div>
    <span class="student-meta-pill">Trung tâm Thủ Khoa</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Tài khoản hệ thống</div>
            <div class="student-stat-value"><?= $usersCount ?></div>
            <div class="small text-secondary mt-1">Admin, giáo viên, học viên, phụ huynh</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Khóa học</div>
            <div class="student-stat-value"><?= $coursesCount ?></div>
            <div class="small text-secondary mt-1">Danh mục khóa học đã tạo</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Lớp học</div>
            <div class="student-stat-value"><?= $classesCount ?></div>
            <div class="small text-secondary mt-1">Đang vận hành trên hệ thống</div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="student-section-title mb-0">Quản lý nhanh</h2>
            <div class="small text-secondary">Truy cập các phân hệ quản trị chính</div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=admin&action=users') ?>">Quản lý tài khoản</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses') ?>">Quản lý khóa học</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=admin&action=classes') ?>">Quản lý lớp học</a>
    </div>
</section>