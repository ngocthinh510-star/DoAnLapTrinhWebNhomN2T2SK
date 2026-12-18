<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$schedules   = is_array($schedules ?? null) ? $schedules : [];
$scores      = is_array($scores ?? null) ? $scores : [];
$attendances = is_array($attendances ?? null) ? $attendances : [];

$attendanceRate = 0;
if ($attendances !== []) {
    $present = 0;
    foreach ($attendances as $a) {
        $status = (string) ($a['status'] ?? '');
        if ($status === 'present' || $status === 'late') {
            $present++;
        }
    }
    $attendanceRate = (int) round(($present / count($attendances)) * 100);
}

$avgScore = null;
if ($scores !== []) {
    $sum = 0.0;
    $count = 0;
    foreach ($scores as $s) {
        if (isset($s['score']) && is_numeric($s['score'])) {
            $sum += (float) $s['score'];
            $count++;
        }
    }
    if ($count > 0) {
        $avgScore = round($sum / $count, 2);
    }
}
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">HỌC TẬP</div>
        <h1 class="student-title mb-1">Tổng quan học viên</h1>
        <p class="student-subtitle mb-0">Theo dõi nhanh lịch học, điểm số và tỷ lệ chuyên cần của bạn.</p>
    </div>
    <span class="student-meta-pill"><?= count($schedules) ?> buổi/tuần</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Buổi học mỗi tuần</div>
            <div class="student-stat-value"><?= count($schedules) ?></div>
            <div class="small text-secondary mt-1">Theo thời khóa biểu hiện tại</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Tỷ lệ đi học</div>
            <div class="student-stat-value"><?= $attendances !== [] ? $attendanceRate . '%' : '—' ?></div>
            <div class="small text-secondary mt-1"><?= $attendances !== [] ? 'Trên ' . count($attendances) . ' buổi điểm danh' : 'Chưa có dữ liệu điểm danh' ?></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Điểm trung bình</div>
            <div class="student-stat-value"><?= $avgScore !== null ? $e((string) $avgScore) : '—' ?></div>
            <div class="small text-secondary mt-1"><?= $avgScore !== null ? 'Trên ' . count($scores) . ' bài kiểm tra' : 'Chưa có dữ liệu điểm' ?></div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="student-section-title mb-0">Truy cập nhanh</h2>
            <div class="small text-secondary">Chọn mục bạn muốn xem chi tiết</div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=student&action=schedule') ?>">Lịch học</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=student&action=scores') ?>">Bảng điểm</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=student&action=attendance') ?>">Chuyên cần</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= $e($baseUrl . 'index.php?controller=student&action=tuitions') ?>">Học phí</a>
    </div>
</section>