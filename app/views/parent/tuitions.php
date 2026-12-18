<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$student = is_array($student ?? null) ? $student : [];
$tuitions = is_array($tuitions ?? null) ? $tuitions : [];
$studentName = (string) ($student['full_name'] ?? 'Học viên');

$totalAmount = 0.0;
$paidAmount = 0.0;
foreach ($tuitions as $t) {
    $amt = (float) ($t['amount'] ?? 0);
    $totalAmount += $amt;
    $paidDate = $t['paid_date'] ?? $t['payment_date'] ?? $t['paid_at'] ?? null;
    $status = strtolower((string) ($t['status'] ?? ''));
    if ((!empty($paidDate) && $paidDate !== '0000-00-00') || $status === 'paid') {
        $paidAmount += $amt;
    }
}
$unpaidAmount = max(0.0, $totalAmount - $paidAmount);
$fmtDate = static function ($d): string {
    $s = (string) ($d ?? '');
    if ($s === '' || $s === '0000-00-00') {
        return '—';
    }
    $ts = strtotime($s);
    return $ts !== false ? date('d/m/Y', $ts) : $s;
};
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">THEO DÕI HỌC TẬP</div>
        <h1 class="student-title mb-1">Học phí khóa học</h1>
        <p class="student-subtitle mb-0">Học viên: <strong><?= $e($studentName) ?></strong></p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="student-meta-pill"><?= count($tuitions) ?> khoản học phí</span>
        <a class="btn btn-sm btn-outline-secondary"
           href="<?= $e($baseUrl . 'index.php?controller=parent&action=index') ?>">
            Quay lại tổng quan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Tổng học phí</div>
            <div class="student-stat-value"><?= number_format($totalAmount, 0, ',', '.') ?> đ</div>
            <div class="small text-secondary mt-1">Tất cả khóa học đã đăng ký</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Đã thanh toán</div>
            <div class="student-stat-value text-success"><?= number_format($paidAmount, 0, ',', '.') ?> đ</div>
            <div class="small text-secondary mt-1">Đã ghi nhận ngày nộp</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Còn chưa đóng</div>
            <div class="student-stat-value <?= $unpaidAmount > 0 ? 'text-danger' : 'text-success' ?>">
                <?= number_format($unpaidAmount, 0, ',', '.') ?> đ
            </div>
            <div class="small text-secondary mt-1"><?= $unpaidAmount > 0 ? 'Cần hoàn tất thanh toán' : 'Đã hoàn thành học phí' ?></div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="mb-3">
        <h2 class="student-section-title mb-0">Thông tin học phí các khóa học đã đăng ký</h2>
        <div class="small text-secondary">Tra cứu số tiền, thời gian học và ngày nộp học phí</div>
    </div>

    <?php if ($tuitions === []): ?>
        <div class="empty-state">
            <div class="fw-semibold mb-1">Chưa có dữ liệu học phí</div>
            <div class="small">Hiện chưa có khoản học phí nào được ghi nhận cho học viên này.</div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col">Tên khóa học</th>
                        <th scope="col">Ngày bắt đầu</th>
                        <th scope="col">Ngày kết thúc</th>
                        <th scope="col" class="text-end">Số tiền</th>
                        <th scope="col">Ngày nộp</th>
                        <th scope="col">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tuitions as $i => $row): ?>
                        <?php
                        $paidDate = $row['paid_date'] ?? $row['payment_date'] ?? $row['paid_at'] ?? null;
                        $status = strtolower((string) ($row['status'] ?? ''));
                        $isPaid = (!empty($paidDate) && $paidDate !== '0000-00-00') || $status === 'paid';
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= $e($row['course_name'] ?? '—') ?></td>
                            <td class="text-nowrap"><?= $e($fmtDate($row['start_date'] ?? '')) ?></td>
                            <td class="text-nowrap"><?= $e($fmtDate($row['end_date'] ?? '')) ?></td>
                            <td class="text-end text-nowrap fw-semibold"><?= number_format((float) ($row['amount'] ?? 0), 0, ',', '.') ?> đ</td>
                            <td class="text-nowrap"><?= $e($fmtDate($paidDate)) ?></td>
                            <td>
                                <?php if ($isPaid): ?>
                                    <span class="student-status is-success">Đã nộp</span>
                                <?php else: ?>
                                    <span class="student-status is-warning">Chưa nộp</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>