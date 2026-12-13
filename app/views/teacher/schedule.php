<?php
declare(strict_types=1);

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

$schedules = $schedules ?? [
    [
        'id'          => 1,
        'class_id'    => 1,
        'class_name'  => 'Lớp A1',
        'course_name' => 'Khóa tiếng Anh cơ bản',
        'day_of_week' => 2,
        'start_time'  => '18:00:00',
        'end_time'    => '19:30:00',
        'room'        => 'P101',
    ],
    [
        'id'          => 2,
        'class_id'    => 1,
        'class_name'  => 'Lớp A1',
        'course_name' => 'Khóa tiếng Anh cơ bản',
        'day_of_week' => 4,
        'start_time'  => '18:00:00',
        'end_time'    => '19:30:00',
        'room'        => 'P101',
    ],
];

$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Lịch giảng dạy</h4>
        <p class="text-secondary small mb-0">Danh sách các buổi dạy được phân công trong tuần</p>
    </div>
    <span class="badge text-bg-primary px-3 py-2">Tổng số buổi: <?= count($schedules) ?></span>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($schedules)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="mb-1 fw-semibold">Hiện chưa có lịch giảng dạy nào được phân công.</p>
            <p class="small mb-0">Vui lòng liên hệ quản trị viên trung tâm nếu cần cập nhật lịch.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 130px;">Thứ</th>
                        <th style="width: 160px;">Khung giờ</th>
                        <th>Lớp học</th>
                        <th>Khóa học</th>
                        <th style="width: 120px;">Phòng học</th>
                        <th class="text-end" style="width: 210px;">Thao tác nhanh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $row): ?>
                        <?php
                        $dayNum    = (int) ($row['day_of_week'] ?? 0);
                        $dayLabel  = $dayNames[$dayNum] ?? ('Thứ ' . $dayNum);
                        $startTime = substr((string) ($row['start_time'] ?? ''), 0, 5);
                        $endTime   = substr((string) ($row['end_time'] ?? ''), 0, 5);
                        $classId   = (int) ($row['class_id'] ?? 0);
                        ?>
                        <tr>
                            <td>
                                <span class="badge rounded-pill text-bg-light border text-primary px-3 py-2">
                                    <?= $e($dayLabel) ?>
                                </span>
                            </td>
                            <td class="fw-semibold text-dark">
                                <?= $e($startTime) ?> - <?= $e($endTime) ?>
                            </td>
                            <td class="fw-semibold text-primary">
                                <?= $e($row['class_name'] ?? '') ?>
                            </td>
                            <td>
                                <?= $e($row['course_name'] ?? 'Đang cập nhật') ?>
                            </td>
                            <td>
                                <span class="badge text-bg-secondary"><?= $e($row['room'] ?? 'Chưa xếp') ?></span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= $e($baseUrl . 'index.php?controller=teacher&action=attendance&class_id=' . $classId) ?>"
                                       class="btn btn-outline-primary">
                                        Điểm danh
                                    </a>
                                    <a href="<?= $e($baseUrl . 'index.php?controller=teacher&action=scores&class_id=' . $classId) ?>"
                                       class="btn btn-outline-secondary">
                                        Nhập điểm
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>