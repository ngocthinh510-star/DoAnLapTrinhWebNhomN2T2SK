<?php
declare(strict_types=1);

$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$studentId       = (int) ($student['id'] ?? 0);
$studentName     = (string) ($student['full_name'] ?? '');
$classes         = is_array($classes ?? null) ? $classes : [];
$selectedClassId = isset($selectedClassId) && $selectedClassId !== null ? (int) $selectedClassId : null;
$from            = (string) ($from ?? date('Y-m-01'));
$to              = (string) ($to ?? date('Y-m-t'));
$summary         = is_array($summary ?? null) ? $summary : ['present' => 0, 'absent' => 0, 'late' => 0];
$rate            = $rate ?? null;
$details         = is_array($details ?? null) ? $details : [];

$statusMeta = [
    'present' => ['label' => 'Có mặt', 'badge' => 'text-bg-success'],
    'late'    => ['label' => 'Đi muộn', 'badge' => 'text-bg-warning'],
    'absent'  => ['label' => 'Vắng mặt', 'badge' => 'text-bg-danger'],
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Chuyên cần: <?= e($studentName) ?></h1>
        <p class="text-secondary small mb-0">Thống kê và chi tiết điểm danh theo lớp và khoảng thời gian.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="<?= e($baseUrl . 'index.php?controller=parent&action=index') ?>">
            Danh sách con
        </a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($baseUrl . 'index.php?controller=parent&action=scores&id=' . $studentId) ?>">
            Bảng điểm
        </a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($baseUrl . 'index.php?controller=parent&action=tuitions&id=' . $studentId) ?>">
            Học phí
        </a>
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

<div class="card-clean p-3 p-md-4 mb-3">
    <form method="get" action="<?= e($baseUrl . 'index.php') ?>" class="row g-3 align-items-end">
        <input type="hidden" name="controller" value="parent">
        <input type="hidden" name="action" value="attendance">
        <input type="hidden" name="id" value="<?= $studentId ?>">

        <div class="col-md-4">
            <label for="filter_class_id" class="form-label small fw-semibold">Lớp học</label>
            <select id="filter_class_id" name="class_id" class="form-select form-select-sm">
                <option value="">Tất cả lớp</option>
                <?php foreach ($classes as $cls): ?>
                    <?php $cid = (int) ($cls['id'] ?? 0); ?>
                    <option value="<?= $cid ?>" <?= $selectedClassId === $cid ? 'selected' : '' ?>>
                        <?= e($cls['class_name'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label for="filter_from" class="form-label small fw-semibold">Từ ngày</label>
            <input id="filter_from" type="date" name="from" value="<?= e($from) ?>" class="form-control form-control-sm">
        </div>

        <div class="col-md-3">
            <label for="filter_to" class="form-label small fw-semibold">Đến ngày</label>
            <input id="filter_to" type="date" name="to" value="<?= e($to) ?>" class="form-control form-control-sm">
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-sm btn-primary">Lọc dữ liệu</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Có mặt</div>
            <div class="h5 mb-0 mt-1 text-success"><?= (int) ($summary['present'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Đi muộn</div>
            <div class="h5 mb-0 mt-1 text-warning"><?= (int) ($summary['late'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Vắng mặt</div>
            <div class="h5 mb-0 mt-1 text-danger"><?= (int) ($summary['absent'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-clean p-3">
            <div class="text-secondary small">Tỷ lệ tham gia</div>
            <div class="h5 mb-0 mt-1 text-primary">
                <?= $rate !== null ? e((string) $rate) . '%' : 'Chưa có dữ liệu' ?>
            </div>
        </div>
    </div>
</div>

<div class="card-clean p-3 p-md-4">
    <?php if ($details === []): ?>
        <div class="text-secondary py-2">Không có bản ghi điểm danh nào trong khoảng thời gian đã chọn.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Ngày</th>
                        <th scope="col">Lớp học</th>
                        <th scope="col">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $row): ?>
                        <?php
                        $st   = (string) ($row['status'] ?? '');
                        $meta = $statusMeta[$st] ?? ['label' => $st, 'badge' => 'text-bg-secondary'];
                        ?>
                        <tr>
                            <td><?= e($row['attendance_date'] ?? '') ?></td>
                            <td><?= e($row['class_name'] ?? '') ?></td>
                            <td><span class="badge <?= e($meta['badge']) ?>"><?= e($meta['label']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

