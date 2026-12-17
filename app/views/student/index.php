<?php
declare(strict_types=1);

$profile = is_array($profile ?? null) ? $profile : [];
$classes = is_array($classes ?? null) ? $classes : [];
$summary = is_array($summary ?? null) ? $summary : [];

$e = static fn ($value): string =>
    htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$attendanceTotal = (int) ($summary['total_attendance'] ?? 0);

$attendanceRate = $attendanceTotal > 0
    ? round(
        (
            (int) ($summary['present'] ?? 0)
            + (int) ($summary['late'] ?? 0)
        ) / $attendanceTotal * 100,
        1
    )
    : 0;
?>

<div class="mb-4">
    <h4 class="fw-bold mb-1">Tổng quan học viên</h4>
    <p class="text-secondary small mb-0">
        Xin chào <?= $e($profile['full_name'] ?? 'Học viên') ?>!
        Đây là thông tin học tập của bạn tại trung tâm.
    </p>
</div>

<!-- Thông tin cá nhân -->
<div class="card-clean p-3 p-lg-4 mb-4">
    <h5 class="fw-bold mb-3">Thông tin cá nhân</h5>

    <?php if (empty($profile)): ?>
        <p class="text-secondary mb-0">
            Không tìm thấy thông tin học viên.
        </p>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-md-6">
                <p class="text-secondary small mb-1">Họ và tên</p>
                <div class="fw-semibold"><?= $e($profile['full_name']) ?></div>
            </div>

            <div class="col-md-6">
                <p class="text-secondary small mb-1">Tên đăng nhập</p>
                <div class="fw-semibold"><?= $e($profile['username']) ?></div>
            </div>

            <div class="col-md-6">
                <p class="text-secondary small mb-1">Email</p>
                <div class="fw-semibold"><?= $e($profile['email']) ?></div>
            </div>

            <div class="col-md-6">
                <p class="text-secondary small mb-1">Ngày sinh</p>
                <div class="fw-semibold">
                    <?= !empty($profile['date_of_birth'])
                        ? $e(date('d/m/Y', strtotime($profile['date_of_birth'])))
                        : 'Chưa cập nhật' ?>
                </div>
            </div>

            <div class="col-md-6">
                <p class="text-secondary small mb-1">Trạng thái tài khoản</p>
                <span class="badge text-bg-success">
                    <?= $e($profile['status'] ?? '') ?>
                </span>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Thống kê học tập -->
<h5 class="fw-bold mb-3">Tổng quan học tập</h5>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card-clean p-3 h-100">
            <p class="text-secondary small mb-2">Lớp đang tham gia</p>
            <h3 class="fw-bold text-primary mb-0">
                <?= (int) ($summary['total_classes'] ?? 0) ?>
            </h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-clean p-3 h-100">
            <p class="text-secondary small mb-2">Số bài kiểm tra</p>
            <h3 class="fw-bold text-primary mb-0">
                <?= (int) ($summary['total_scores'] ?? 0) ?>
            </h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-clean p-3 h-100">
            <p class="text-secondary small mb-2">Điểm trung bình</p>
            <h3 class="fw-bold text-primary mb-0">
                <?= $summary['average_score'] !== null
                    ? number_format((float) $summary['average_score'], 2)
                    : '--' ?>
            </h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-clean p-3 h-100">
            <p class="text-secondary small mb-2">Tỷ lệ chuyên cần</p>
            <h3 class="fw-bold text-primary mb-0">
                <?= $attendanceRate ?>%
            </h3>
        </div>
    </div>
</div>

<!-- Danh sách lớp học -->
<div class="card-clean p-3 p-lg-4 mb-4">
    <h5 class="fw-bold mb-3">Khóa học và lớp học của tôi</h5>

    <?php if (empty($classes)): ?>
        <p class="text-secondary mb-0">
            Bạn chưa có lớp học nào được ghi danh.
        </p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>STT</th>
                        <th>Tên khóa học</th>
                        <th>Lớp học</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $index => $class): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="fw-semibold">
                                <?= $e($class['course_name'] ?? 'Chưa cập nhật') ?>
                            </td>
                            <td><?= $e($class['class_name'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Tình hình chuyên cần -->
<div class="card-clean p-3 p-lg-4">
    <h5 class="fw-bold mb-3">Tình hình chuyên cần</h5>

    <div class="row g-3">
        <div class="col-4">
            <p class="text-secondary small mb-1">Có mặt</p>
            <h5 class="text-success fw-bold">
                <?= (int) ($summary['present'] ?? 0) ?>
            </h5>
        </div>

        <div class="col-4">
            <p class="text-secondary small mb-1">Vắng mặt</p>
            <h5 class="text-danger fw-bold">
                <?= (int) ($summary['absent'] ?? 0) ?>
            </h5>
        </div>

        <div class="col-4">
            <p class="text-secondary small mb-1">Đi muộn</p>
            <h5 class="text-warning fw-bold">
                <?= (int) ($summary['late'] ?? 0) ?>
            </h5>
        </div>
    </div>
</div>
