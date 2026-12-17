<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$tuitions = is_array($tuitions ?? null) ? $tuitions : [];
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
$paidTotal = 0.0;
$unpaidTotal = 0.0;
foreach ($tuitions as $row) {
    $amount = (float) ($row['amount'] ?? 0);
    if (($row['status'] ?? '') === 'paid') $paidTotal += $amount;
    else $unpaidTotal += $amount;
}
$formatDate = static function ($value) use ($e): string {
    $value = (string) ($value ?? '');
    if ($value === '' || $value === '0000-00-00') return 'Chưa cập nhật';
    $timestamp = strtotime($value);
    return $timestamp !== false ? date('d/m/Y', $timestamp) : $e($value);
};
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">THÔNG TIN TÀI CHÍNH</div>
        <h1 class="student-title mb-1">Học phí</h1>
        <p class="student-subtitle mb-0">Tra cứu các khoản học phí và tình trạng thanh toán của bạn.</p>
    </div>
    <span class="student-meta-pill"><?= count($tuitions) ?> khoản phí</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-6">
        <div class="student-stat">
            <div class="student-stat-label mb-2">Đã thanh toán</div>
            <div class="student-stat-value"><?= number_format($paidTotal, 0, ',', '.') ?> đ</div>
            <div class="small text-secondary mt-1">Tổng các khoản đã đóng</div>
        </div>
    </div>
    <div class="col-6 col-xl-6">
        <div class="student-stat">
            <div class="student-stat-label mb-2">Chưa thanh toán</div>
            <div class="student-stat-value"><?= number_format($unpaidTotal, 0, ',', '.') ?> đ</div>
            <div class="small text-secondary mt-1">Tổng các khoản còn lại</div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="student-stat-icon"><?= $studentIcon('wallet') ?></span>
        <div><h2 class="student-section-title mb-0">Chi tiết học phí</h2><div class="small text-secondary">Thông tin được cập nhật từ hệ thống</div></div>
    </div>
    <?php if ($tuitions === []): ?>
        <div class="empty-state"><?= $studentIcon('receipt') ?><div class="fw-semibold mb-1">Hiện chưa có thông báo học phí</div><div class="small">Các khoản học phí sẽ hiển thị tại đây khi trung tâm cập nhật.</div></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Khoản phí</th><th class="text-end">Số tiền</th><th>Hạn đóng</th><th>Trạng thái</th></tr></thead>
                <tbody>
                <?php foreach ($tuitions as $row): ?>
                    <?php $paid = ($row['status'] ?? '') === 'paid'; ?>
                    <tr>
                        <td class="fw-semibold"><?= $e($row['title'] ?? 'Khoản học phí') ?></td>
                        <td class="text-end fw-semibold text-nowrap"><?= number_format((float) ($row['amount'] ?? 0), 0, ',', '.') ?> đ</td>
                        <td class="text-nowrap"><?= $formatDate($row['due_date'] ?? '') ?></td>
                        <td><span class="student-status <?= $paid ? 'is-success' : 'is-warning' ?>"><?= $paid ? 'Đã thanh toán' : 'Chưa thanh toán' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
