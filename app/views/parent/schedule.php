<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$student = is_array($student ?? null) ? $student : [];
$schedules = is_array($schedules ?? null) ? $schedules : [];
$studentName = (string) ($student['full_name'] ?? 'Học viên');
$studentId = (int) ($student['id'] ?? 0);

$dayNames = [
    2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4',
    5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'Chủ nhật',
];
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">THEO DÕI HỌC TẬP</div>
        <h1 class="student-title mb-1">Lịch học của con</h1>
        <p class="student-subtitle mb-0">Học viên: <strong><?= $e($studentName) ?></strong></p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="student-meta-pill"><?= count($schedules) ?> buổi/tuần</span>
        <a class="btn btn-sm btn-outline-secondary"
           href="<?= $e($baseUrl . 'index.php?controller=parent&action=index') ?>">
            Quay lại tổng quan
        </a>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="student-section-title mb-0">Thời khóa biểu trong tuần</h2>
            <div class="small text-secondary">Danh sách các buổi học hiện tại của học viên</div>
        </div>
    </div>

    <?php if ($schedules === []): ?>
        <div class="empty-state">
            <div class="fw-semibold mb-1">Chưa có lịch học</div>
            <div class="small">Học viên hiện chưa được xếp lịch học nào.</div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Thứ</th>
                        <th scope="col">Giờ học</th>
                        <th scope="col">Lớp</th>
                        <th scope="col">Khóa học</th>
                        <th scope="col">Phòng</th>
                        <th scope="col">Giáo viên</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $row): ?>
                        <?php
                        $dow = (int) ($row['day_of_week'] ?? 0);
                        $start = substr((string) ($row['start_time'] ?? ''), 0, 5);
                        $end = substr((string) ($row['end_time'] ?? ''), 0, 5);
                        ?>
                        <tr>
                            <td class="fw-semibold text-nowrap"><?= $e($dayNames[$dow] ?? (string) $dow) ?></td>
                            <td class="text-nowrap"><?= $e($start !== '' || $end !== '' ? "$start - $end" : '—') ?></td>
                            <td><?= $e($row['class_name'] ?? '—') ?></td>
                            <td><?= $e($row['course_name'] ?? '—') ?></td>
                            <td><?= $e($row['room'] ?? '—') ?></td>
                            <td><?= $e($row['teacher_name'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>