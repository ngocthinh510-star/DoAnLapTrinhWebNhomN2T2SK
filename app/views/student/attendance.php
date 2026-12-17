
<?php
$attendances = is_array($attendances ?? null) ? $attendances : [];

$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$selectedClass = (string) ($_GET['class_id'] ?? '');
$from = (string) ($_GET['from'] ?? date('Y-m-01'));
$to = (string) ($_GET['to'] ?? date('Y-m-t'));

// Lấy danh sách lớp từ dữ liệu điểm danh
$classes = [];

foreach ($attendances as $attendance) {
    $className = (string) ($attendance['class_name'] ?? '');

    if ($className !== '' && !in_array($className, $classes, true)) {
        $classes[] = $className;
    }
}

// Lọc dữ liệu
$filteredAttendances = array_filter(
    $attendances,
    function ($attendance) use ($selectedClass, $from, $to) {
        $className = (string) ($attendance['class_name'] ?? '');
        $date = (string) ($attendance['attendance_date'] ?? '');

        if ($selectedClass !== '' && $className !== $selectedClass) {
            return false;
        }

        if ($date < $from || $date > $to) {
            return false;
        }

        return true;
    }
);

// Tính thống kê
$summary = [
    'present' => 0,
    'late' => 0,
    'absent' => 0
];

foreach ($filteredAttendances as $attendance) {
    $status = (string) ($attendance['status'] ?? '');

    if (isset($summary[$status])) {
        $summary[$status]++;
    }
}

$total = array_sum($summary);

$rate = $total > 0
    ? round(($summary['present'] + $summary['late']) / $total * 100)
    : 0;

$statusMeta = [
    'present' => [
        'label' => 'Có mặt',
        'badge' => 'bg-success'
    ],
    'late' => [
        'label' => 'Đi muộn',
        'badge' => 'bg-warning text-dark'
    ],
    'absent' => [
        'label' => 'Vắng mặt',
        'badge' => 'bg-danger'
    ]
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Chuyên cần</h1>
        <p class="text-secondary small mb-0">
            Thống kê và chi tiết điểm danh theo lớp và khoảng thời gian.
        </p>
    </div>
</div>

<!-- Bộ lọc điểm danh -->
<div class="card-clean p-3 p-md-4 mb-3">
    <form method="get"
          action="<?= e($baseUrl . 'index.php') ?>"
          class="row g-3 align-items-end">

        <input type="hidden" name="controller" value="student">
        <input type="hidden" name="action" value="attendance">

        <div class="col-md-4">
            <label for="filter_class_id" class="form-label small fw-semibold">
                Lớp học
            </label>

            <select id="filter_class_id"
                    name="class_id"
                    class="form-select form-select-sm">

                <option value="">Tất cả lớp</option>

                <?php foreach ($classes as $className): ?>
                    <option value="<?= e($className) ?>"
                        <?= $selectedClass === $className ? 'selected' : '' ?>>
                        <?= e($className) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="col-md-3">
            <label for="filter_from" class="form-label small fw-semibold">
                Từ ngày
            </label>

            <input id="filter_from"
                   type="date"
                   name="from"
                   value="<?= e($from) ?>"
                   class="form-control form-control-sm">
        </div>

        <div class="col-md-3">
            <label for="filter_to" class="form-label small fw-semibold">
                Đến ngày
            </label>

            <input id="filter_to"
                   type="date"
                   name="to"
                   value="<?= e($to) ?>"
                   class="form-control form-control-sm">
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-sm btn-primary">
                Lọc dữ liệu
            </button>
        </div>

    </form>
</div>

<!-- Các thẻ thống kê -->
<div class="row g-3 mb-3">

    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Có mặt</div>
            <div class="h5 mb-0 mt-1 text-success">
                <?= (int) $summary['present'] ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Đi muộn</div>
            <div class="h5 mb-0 mt-1 text-warning">
                <?= (int) $summary['late'] ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Vắng mặt</div>
            <div class="h5 mb-0 mt-1 text-danger">
                <?= (int) $summary['absent'] ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Tỷ lệ tham gia</div>
            <div class="h5 mb-0 mt-1 text-primary">
                <?= $total > 0 ? $rate . '%' : 'Chưa có dữ liệu' ?>
            </div>
        </div>
    </div>

</div>

<!-- Bảng lịch sử điểm danh -->
<div class="card-clean p-3 p-md-4">

    <?php if (empty($filteredAttendances)): ?>

        <div class="text-secondary py-2">
            Không có bản ghi điểm danh nào trong khoảng thời gian đã chọn.
        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th scope="col">Ngày</th>
                        <th scope="col">Lớp học</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Ghi chú</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($filteredAttendances as $attendance): ?>

                        <?php
                        $status = (string) ($attendance['status'] ?? '');

                        $meta = $statusMeta[$status] ?? [
                            'label' => $status,
                            'badge' => 'bg-secondary'
                        ];

                        $attendanceDate = $attendance['attendance_date'] ?? '';
                        ?>

                        <tr>
                            <td>
                                <?php if ($attendanceDate !== ''): ?>
                                    <?= e(date(
                                        'd/m/Y',
                                        strtotime($attendanceDate)
                                    )) ?>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= e($attendance['class_name'] ?? '') ?>
                            </td>

                            <td>
                                <span class="badge <?= e($meta['badge']) ?>">
                                    <?= e($meta['label']) ?>
                                </span>
                            </td>

                            <td>
                                <?= e($attendance['note'] ?? '') ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>
