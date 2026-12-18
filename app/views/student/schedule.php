<?php
/** @var array<int, array<string, mixed>>|null $schedules */
/** @var array<int, string>|null $dayNames */
$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');

$dayNames = $dayNames ?? [
    2 => 'Thứ 2',
    3 => 'Thứ 3',
    4 => 'Thứ 4',
    5 => 'Thứ 5',
    6 => 'Thứ 6',
    7 => 'Thứ 7',
    8 => 'Chủ nhật',
];

$schedules = is_array($schedules ?? null) ? $schedules : [];

?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <div class="student-eyebrow mb-2">Không gian học tập</div>
        <h1 class="h3 student-title mb-1">Thời khóa biểu cá nhân</h1>
        <p class="student-subtitle mb-0">
            Lịch học các lớp bạn đã đăng ký tại trung tâm THỦ KHOA.
        </p>
    </div>
    <span class="badge rounded-pill text-bg-primary px-3 py-2">
        Số buổi/tuần: <?= count($schedules) ?>
    </span>
</div>

<div class="student-hero mb-3">
    <div class="student-eyebrow" style="color:#c4d4bd">YOUR LEARNING JOURNEY</div>
    <h2 class="h4 fw-bold mt-2 mb-2 text-white">Học đều đặn, tiến bộ mỗi ngày.</h2>
    <p class="mb-0" style="color:#e1e9df">
        Kiểm tra lịch học để chủ động sắp xếp thời gian và chuẩn bị bài tốt hơn.
    </p>
</div>

<div class="card-clean p-3 p-lg-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="student-stat-icon" aria-hidden="true">▦</span>
        <h2 class="h5 student-section-title mb-0">Lịch học của bạn</h2>
    </div>

    <?php if (empty($schedules)): ?>
        <div class="empty-state text-center py-5">
            <div class="fs-2 mb-2" aria-hidden="true">☼</div>
            <p class="fw-semibold mb-1">Bạn chưa có thời khóa biểu nào.</p>
            <p class="small mb-0">
                Vui lòng liên hệ trung tâm để kiểm tra tình trạng xếp lớp.
            </p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 130px;">Thứ</th>
                        <th style="width: 160px;">Giờ học</th>
                        <th>Lớp học</th>
                        <th>Khóa học</th>
                        <th>Giáo viên</th>
                        <th style="width: 120px;">Phòng</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($schedules as $row): ?>
                        <?php
                        $dayNum    = (int) ($row['day_of_week'] ?? 0);
                        $dayLabel  = $dayNames[$dayNum] ?? ('Thứ ' . $dayNum);
                        $startTime = substr((string) ($row['start_time'] ?? ''), 0, 5);
                        $endTime   = substr((string) ($row['end_time'] ?? ''), 0, 5);
                        ?>

                        <tr>
                            <td>
                                <span class="badge rounded-pill text-bg-primary px-3 py-2">
                                    <?= $e($dayLabel) ?>
                                </span>
                            </td>

                            <td class="fw-semibold">
                                <?= $e($startTime) ?> – <?= $e($endTime) ?>
                            </td>

                            <td class="fw-semibold">
                                <?= $e($row['class_name'] ?? '') ?>
                            </td>

                            <td>
                                <?= $e($row['course_name'] ?? 'Đang cập nhật') ?>
                            </td>

                            <td>
                                <?= $e($row['teacher_name'] ?? 'Đang cập nhật') ?>
                            </td>

                            <td>
                                <?= $e($row['room'] ?? 'Chưa xếp') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>