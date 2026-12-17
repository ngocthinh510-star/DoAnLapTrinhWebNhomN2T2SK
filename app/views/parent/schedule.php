<?php
declare(strict_types=1);

$studentName = (string) ($student['full_name'] ?? '');
$schedules   = is_array($schedules ?? null) ? $schedules : [];

$dayMap = [
    2 => 'Thứ 2',
    3 => 'Thứ 3',
    4 => 'Thứ 4',
    5 => 'Thứ 5',
    6 => 'Thứ 6',
    7 => 'Thứ 7',
    8 => 'Chủ nhật',
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Lịch học của con: <?= e($studentName) ?></h1>
        <p class="text-secondary small mb-0">Thời khóa biểu các lớp học viên đang theo học.</p>
    </div>
</div>

<?php if (!empty($flash) && is_array($flash)): ?>
    <?php
    $flashType = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
        ? $flash['type']
        : 'info';
    ?>
    <div class="alert alert-<?= e($flashType) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message'] ?? '') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<div class="card-clean p-3 p-md-4">
    <?php if ($schedules === []): ?>
        <div class="text-secondary py-2">Chưa có lịch học nào cho học viên này.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Thứ</th>
                        <th scope="col">Khung giờ</th>
                        <th scope="col">Lớp học</th>
                        <th scope="col">Phòng học</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $row): ?>
                        <?php
                        $dayNum   = (int) ($row['day_of_week'] ?? 0);
                        $dayLabel = $dayMap[$dayNum] ?? ($dayNum > 0 ? 'Thứ ' . $dayNum : '');
                        $start    = substr((string) ($row['start_time'] ?? ''), 0, 5);
                        $end      = substr((string) ($row['end_time'] ?? ''), 0, 5);
                        $timeText = ($start !== '' && $end !== '') ? ($start . ' - ' . $end) : ($start . $end);
                        $room     = (string) ($row['room'] ?? '');
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= e($dayLabel) ?></td>
                            <td><?= e($timeText) ?></td>
                            <td><?= e($row['class_name'] ?? '') ?></td>
                            <td><?= e($room !== '' ? $room : 'Chưa xếp phòng') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>