<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$teacherName = (string) ($teacher['full_name'] ?? $_SESSION['full_name'] ?? 'Giáo viên');
$classes     = is_array($classes ?? null) ? $classes : [];
$schedules   = is_array($schedules ?? null) ? $schedules : [];
$scoresCount = (int) ($scoresCount ?? 0);
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">KHÔNG GIAN GIẢNG DẠY</div>
        <h1 class="student-title mb-1">Tổng quan giáo viên</h1>
        <p class="student-subtitle mb-0">Xin chào, <strong><?= $e($teacherName) ?></strong></p>
    </div>
    <span class="student-meta-pill"><?= count($classes) ?> lớp phụ trách</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Lớp phụ trách</div>
            <div class="student-stat-value"><?= count($classes) ?></div>
            <div class="small text-secondary mt-1">Đang hoạt động</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Buổi dạy / tuần</div>
            <div class="student-stat-value"><?= count($schedules) ?></div>
            <div class="small text-secondary mt-1">Theo lịch phân công</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Bản ghi điểm số</div>
            <div class="student-stat-value"><?= $scoresCount ?></div>
            <div class="small text-secondary mt-1">Đã cập nhật lên hệ thống</div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="student-section-title mb-0">Thao tác nhanh</h2>
            <div class="small text-secondary">Chuyển đến lịch dạy, lớp phụ trách hoặc điểm danh &amp; điểm số</div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=teacher&action=schedule') ?>">Lịch dạy</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=teacher&action=classes') ?>">Lớp phụ trách</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=teacher&action=scores') ?>">Điểm danh &amp; Điểm số</a>
    </div>
</section>