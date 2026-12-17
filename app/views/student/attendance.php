<?php
declare(strict_types=1);

$attendances = is_array($attendances ?? null) ? $attendances : [];
$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$selectedClass = (string) ($_GET['class_id'] ?? '');
$from = (string) ($_GET['from'] ?? date('Y-m-01'));
$to = (string) ($_GET['to'] ?? date('Y-m-t'));
$studentIcon = static function (string $name): string {
    $icons = [
        'chart' => '<path d="M4 19V5M4 19h16"/><path d="m7 15 3-4 3 2 5-7"/><path d="M18 6h-3m3 0v3"/>',
        'clipboard' => '<rect x="6" y="5" width="12" height="16" rx="2"/><path d="M9 5.5V4h6v1.5M9 11h6M9 15h6"/>',
        'check' => '<path d="M20 7 10 17l-5-5"/><circle cx="12" cy="12" r="9"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'x' => '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/>',
        'trend' => '<path d="M3 17 9 11l4 4 8-9"/><path d="M15 6h6v6"/>',
        'filter' => '<path d="M4 5h16l-6.5 7.5v5L10.5 19v-6.5L4 5Z"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h7"/>',
        'calendar-x' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m6 4 4 4m0-4-4 4"/>',
        'wallet' => '<rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9h18m-5 5h2"/>',
        'receipt' => '<path d="M6 3 8 5l4-2 4 2 2-2v18l-2-2-4 2-4-2-2 2V3Z"/><path d="M9 9h6m-6 4h6"/>',
    ];
    $paths = $icons[$name] ?? $icons['clipboard'];
    return '<svg class="student-inline-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$paths.'</svg>';
};

$classes = [];
foreach ($attendances as $row) {
    $name = (string) ($row['class_name'] ?? '');
    if ($name !== '' && !in_array($name, $classes, true)) $classes[] = $name;
}

$filtered = array_values(array_filter($attendances, static function (array $row) use ($selectedClass, $from, $to): bool {
    $className = (string) ($row['class_name'] ?? '');
    $date = (string) ($row['attendance_date'] ?? '');
    if ($selectedClass !== '' && $className !== $selectedClass) return false;
    if ($date !== '' && ($date < $from || $date > $to)) return false;
    return true;
}));

$summary = ['present' => 0, 'late' => 0, 'absent' => 0];
foreach ($filtered as $row) {
    $status = (string) ($row['status'] ?? '');
    if (array_key_exists($status, $summary)) $summary[$status]++;
}
$total = array_sum($summary);
$rate = $total > 0 ? (int) round(($summary['present'] + $summary['late']) / $total * 100) : 0;
$statusLabels = ['present' => 'Có mặt', 'late' => 'Đi muộn', 'absent' => 'Vắng mặt'];
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">THEO DÕI HỌC TẬP</div>
        <h1 class="student-title mb-1">Chuyên cần</h1>
        <p class="student-subtitle mb-0">Theo dõi tình hình tham gia lớp học và lịch sử điểm danh.</p>
    </div>
    <span class="student-meta-pill">Tỷ lệ tham gia: <?= $total > 0 ? $rate . '%' : '—' ?></span>
</div>

<div class="row g-3 mb-3">
    <?php foreach ([['Có mặt', 'present', 'is-success', 'bi-check-circle'], ['Đi muộn', 'late', 'is-warning', 'bi-clock'], ['Vắng mặt', 'absent', 'is-danger', 'bi-x-circle']] as [$label, $key, $tone, $icon]): ?>
        <div class="col-6 col-xl-3">
            <div class="student-stat">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="student-stat-label"><?= $label ?></span>
                    <span class="student-stat-icon"><?= $studentIcon($key === 'present' ? 'check' : ($key === 'late' ? 'clock' : 'x')) ?></span>
                </div>
                <div class="student-stat-value"><?= $summary[$key] ?></div>
                <div class="small text-secondary mt-1">Buổi</div>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="col-6 col-xl-3">
        <div class="student-stat">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="student-stat-label">Tỷ lệ tham gia</span>
                <span class="student-stat-icon"><?= $studentIcon('trend') ?></span>
            </div>
            <div class="student-stat-value"><?= $total > 0 ? $rate . '%' : '—' ?></div>
            <div class="small text-secondary mt-1">Có mặt và đi muộn</div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4 mb-3">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="student-stat-icon"><?= $studentIcon('filter') ?></span>
        <div><h2 class="student-section-title mb-0">Lọc lịch sử điểm danh</h2><div class="small text-secondary">Chọn lớp và khoảng thời gian cần xem</div></div>
    </div>
    <form method="get" action="index.php" class="row g-2 align-items-end">
        <input type="hidden" name="controller" value="student">
        <input type="hidden" name="action" value="attendance">
        <div class="col-12 col-md-4">
            <label for="student-attendance-class" class="form-label small fw-semibold">Lớp học</label>
            <select id="student-attendance-class" name="class_id" class="form-select">
                <option value="">Tất cả lớp</option>
                <?php foreach ($classes as $className): ?>
                    <option value="<?= $e($className) ?>" <?= $selectedClass === $className ? 'selected' : '' ?>><?= $e($className) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label for="student-attendance-from" class="form-label small fw-semibold">Từ ngày</label>
            <input id="student-attendance-from" type="date" name="from" value="<?= $e($from) ?>" class="form-control">
        </div>
        <div class="col-6 col-md-3">
            <label for="student-attendance-to" class="form-label small fw-semibold">Đến ngày</label>
            <input id="student-attendance-to" type="date" name="to" value="<?= $e($to) ?>" class="form-control">
        </div>
        <div class="col-12 col-md-2 d-grid"><button type="submit" class="btn btn-primary">Áp dụng lọc</button></div>
    </form>
</section>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="student-stat-icon"><?= $studentIcon('calendar') ?></span>
        <div><h2 class="student-section-title mb-0">Lịch sử điểm danh</h2><div class="small text-secondary"><?= count($filtered) ?> bản ghi trong khoảng đã chọn</div></div>
    </div>
    <?php if ($filtered === []): ?>
        <div class="empty-state"><?= $studentIcon('calendar-x') ?><div class="fw-semibold mb-1">Chưa có dữ liệu điểm danh</div><div class="small">Thử thay đổi bộ lọc hoặc quay lại sau khi giáo viên cập nhật điểm danh.</div></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Ngày học</th><th>Lớp học</th><th>Trạng thái</th><th>Ghi chú</th></tr></thead>
                <tbody>
                <?php foreach ($filtered as $row): ?>
                    <?php $status = (string) ($row['status'] ?? ''); $date = (string) ($row['attendance_date'] ?? ''); ?>
                    <tr>
                        <td class="fw-semibold"><?= $date !== '' ? $e(date('d/m/Y', strtotime($date))) : '—' ?></td>
                        <td><?= $e($row['class_name'] ?? '—') ?></td>
                        <td><span class="student-status <?= $status === 'present' ? 'is-success' : ($status === 'late' ? 'is-warning' : ($status === 'absent' ? 'is-danger' : '')) ?>"><?= $e($statusLabels[$status] ?? 'Chưa xác định') ?></span></td>
                        <td class="text-secondary"><?= $e($row['note'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
