<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$student = is_array($student ?? null) ? $student : [];
$classes = is_array($classes ?? null) ? $classes : [];
$summary = is_array($summary ?? null) ? $summary : ['present' => 0, 'late' => 0, 'absent' => 0];
$details = is_array($details ?? null) ? $details : [];
$selectedClassId = isset($selectedClassId) ? (int) $selectedClassId : 0;
$studentId = (int) ($student['id'] ?? 0);
$studentName = (string) ($student['full_name'] ?? 'Học viên');
$from = (string) ($from ?? date('Y-m-01'));
$to = (string) ($to ?? date('Y-m-t'));
$rate = $rate ?? null;

$statusLabels = [
    'present' => ['Có mặt', 'student-status is-success'],
    'late'    => ['Đi muộn', 'student-status is-warning'],
    'absent'  => ['Vắng', 'student-status is-danger'],
];
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">THEO DÕI HỌC TẬP</div>
        <h1 class="student-title mb-1">Chuyên cần của con</h1>
        <p class="student-subtitle mb-0">Học viên: <strong><?= $e($studentName) ?></strong></p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="student-meta-pill"><?= $e($from) ?> → <?= $e($to) ?></span>
        <a class="btn btn-sm btn-outline-secondary"
           href="<?= $e($baseUrl . 'index.php?controller=parent&action=index') ?>">
            Quay lại tổng quan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Tỷ lệ đi học</div>
            <div class="student-stat-value"><?= $rate !== null ? $e((string) $rate) . '%' : '—' ?></div>
            <div class="small text-secondary mt-1">Tính cả đi muộn</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Có mặt</div>
            <div class="student-stat-value text-success"><?= (int) ($summary['present'] ?? 0) ?></div>
            <div class="small text-secondary mt-1">Buổi học</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Đi muộn</div>
            <div class="student-stat-value text-warning"><?= (int) ($summary['late'] ?? 0) ?></div>
            <div class="small text-secondary mt-1">Buổi học</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Vắng mặt</div>
            <div class="student-stat-value text-danger"><?= (int) ($summary['absent'] ?? 0) ?></div>
            <div class="small text-secondary mt-1">Buổi học</div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4 mb-4">
    <form method="GET" action="<?= $e($baseUrl . 'index.php') ?>" class="row g-2 align-items-end">
        <input type="hidden" name="controller" value="parent">
        <input type="hidden" name="action" value="attendance">
        <input type="hidden" name="id" value="<?= $studentId ?>">
        <div class="col-12 col-md-4">
            <label class="form-label small text-secondary mb-1" for="class_id">Lớp học</label>
            <select id="class_id" name="class_id" class="form-select form-select-sm">
                <option value="">Tất cả các lớp</option>
                <?php foreach ($classes as $c): ?>
                    <?php $cid = (int) ($c['id'] ?? 0); ?>
                    <option value="<?= $cid ?>" <?= $selectedClassId === $cid ? 'selected' : '' ?>>
                        <?= $e($c['class_name'] ?? ('Lớp #' . $cid)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small text-secondary mb-1" for="from">Từ ngày</label>
            <input type="date" id="from" name="from" class="form-control form-control-sm" value="<?= $e($from) ?>">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small text-secondary mb-1" for="to">Đến ngày</label>
            <input type="date" id="to" name="to" class="form-control form-control-sm" value="<?= $e($to) ?>">
        </div>
        <div class="col-12 col-md-2">
            <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Lọc dữ liệu</button>
        </div>
    </form>
</section>

<section class="card-clean p-3 p-lg-4">
    <div class="mb-3">
        <h2 class="student-section-title mb-0">Lịch sử điểm danh</h2>
        <div class="small text-secondary">Chi tiết từng buổi học trong khoảng thời gian đã chọn</div>
    </div>

    <?php if ($details === []): ?>
        <div class="empty-state">
            <div class="fw-semibold mb-1">Chưa có bản ghi điểm danh</div>
            <div class="small">Không có dữ liệu chuyên cần nào trong khoảng thời gian này.</div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Ngày</th>
                        <th scope="col">Lớp</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $row): ?>
                        <?php
                        $st = (string) ($row['status'] ?? '');
                        [$label, $statusClass] = $statusLabels[$st] ?? [$st !== '' ? $st : '—', 'student-status'];
                        $rawDate = (string) ($row['attendance_date'] ?? $row['date'] ?? '');
                        $displayDate = $rawDate !== '' ? date('d/m/Y', strtotime($rawDate)) : '—';
                        ?>
                        <tr>
                            <td class="text-nowrap fw-semibold"><?= $e($displayDate) ?></td>
                            <td><?= $e($row['class_name'] ?? '—') ?></td>
                            <td><span class="<?= $e($statusClass) ?>"><?= $e($label) ?></span></td>
                            <td class="text-secondary"><?= $e($row['note'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>