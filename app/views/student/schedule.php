<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$base = $baseUrl ?? '';

$dayNames = $dayNames ?? [
    2 => 'Thứ 2',
    3 => 'Thứ 3',
    4 => 'Thứ 4',
    5 => 'Thứ 5',
    6 => 'Thứ 6',
    7 => 'Thứ 7',
    8 => 'Chủ nhật',
];

$schedules = $schedules ?? [
    [
        'id'           => 1,
        'class_id'     => 1,
        'class_name'   => 'Lớp A1',
        'course_name'  => 'Khóa tiếng Anh cơ bản',
        'teacher_name' => 'Giáo viên A',
        'day_of_week'  => 2,
        'start_time'   => '18:00:00',
        'end_time'     => '19:30:00',
        'room'         => 'P101',
    ],
    [
        'id'           => 2,
        'class_id'     => 1,
        'class_name'   => 'Lớp A1',
        'course_name'  => 'Khóa tiếng Anh cơ bản',
        'teacher_name' => 'Giáo viên A',
        'day_of_week'  => 4,
        'start_time'   => '18:00:00',
        'end_time'     => '19:30:00',
        'room'         => 'P101',
    ],
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Thời khóa biểu cá nhân</h4>
        <p class="text-secondary small mb-0">Lịch học các lớp bạn đã đăng ký tại trung tâm</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge text-bg-primary px-3 py-2">Số buổi/tuần: <?= count($schedules) ?></span>
        <a href="<?= $e($base) ?>index.php?controller=student&action=scores" class="btn btn-outline-primary btn-sm">Bảng điểm</a>
        <a href="<?= $e($base) ?>index.php?controller=student&action=tuitions" class="btn btn-outline-secondary btn-sm">Học phí</a>
    </div>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($schedules)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">Bạn chưa có thời khóa biểu nào.</p>
            <p class="small mb-0">Vui lòng liên hệ trung tâm để kiểm tra tình trạng xếp lớp.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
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
                                <span class="badge rounded-pill text-bg-light border text-primary px-3 py-2">
                                    <?= $e($dayLabel) ?>
                                </span>
                            </td>
                            <td class="fw-semibold"><?= $e($startTime) ?> - <?= $e($endTime) ?></td>
                            <td class="fw-semibold text-primary"><?= $e($row['class_name'] ?? '') ?></td>
                            <td><?= $e($row['course_name'] ?? 'Đang cập nhật') ?></td>
                            <td><?= $e($row['teacher_name'] ?? 'Đang cập nhật') ?></td>
                            <td><span class="badge text-bg-secondary"><?= $e($row['room'] ?? 'Chưa xếp') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>