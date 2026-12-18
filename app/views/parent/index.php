<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$children = is_array($children ?? null) ? $children : [];
$attendances = is_array($attendances ?? null) ? $attendances : [];
$tuitions = is_array($tuitions ?? null) ? $tuitions : [];

$attendanceRate = 0;
if ($attendances !== []) {
    $present = 0;
    foreach ($attendances as $a) {
        $status = (string) ($a['status'] ?? '');
        if ($status === 'present' || $status === 'late') {
            $present++;
        }
    }
    $attendanceRate = (int) round(($present / count($attendances)) * 100);
}

$unpaidTotal = 0.0;
foreach ($tuitions as $t) {
    $paidDate = $t['paid_date'] ?? $t['payment_date'] ?? $t['paid_at'] ?? null;
    $status = strtolower((string) ($t['status'] ?? ''));
    $isPaid = (!empty($paidDate) && $paidDate !== '0000-00-00') || $status === 'paid';
    if (!$isPaid) {
        $unpaidTotal += (float) ($t['amount'] ?? 0);
    }
}
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">THEO DÕI HỌC TẬP</div>
        <h1 class="student-title mb-1">Tổng quan phụ huynh</h1>
        <p class="student-subtitle mb-0">Chọn học viên để xem nhanh chuyên cần, điểm số và tình trạng học phí.</p>
    </div>
    <span class="student-meta-pill"><?= count($children) ?> học viên</span>
</div>

<?php if (!empty($flash) && is_array($flash)): ?>
    <?php
    $flashType = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
        ? $flash['type']
        : 'info';
    ?>
    <div class="alert alert-<?= $e($flashType) ?> alert-dismissible fade show" role="alert">
        <?= $e($flash['message'] ?? '') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Học viên đang theo dõi</div>
            <div class="student-stat-value"><?= count($children) ?></div>
            <div class="small text-secondary mt-1">Liên kết với tài khoản phụ huynh</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Tỷ lệ đi học</div>
            <div class="student-stat-value"><?= $attendances !== [] ? $attendanceRate . '%' : '—' ?></div>
            <div class="small text-secondary mt-1"><?= $attendances !== [] ? 'Trên ' . count($attendances) . ' buổi điểm danh' : 'Chọn học viên để xem chi tiết' ?></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Học phí chưa đóng</div>
            <div class="student-stat-value"><?= $tuitions !== [] ? number_format($unpaidTotal, 0, ',', '.') . ' đ' : '—' ?></div>
            <div class="small text-secondary mt-1"><?= $tuitions !== [] ? ($unpaidTotal > 0 ? 'Cần hoàn tất thanh toán' : 'Đã hoàn thành học phí') : 'Bấm Học phí để tra cứu' ?></div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="student-section-title mb-0">Danh sách học viên (Con)</h2>
            <div class="small text-secondary">Bấm vào từng mục để xem chi tiết tiến độ học tập</div>
        </div>
    </div>

    <?php if ($children === []): ?>
        <div class="empty-state">
            <div class="fw-semibold mb-1">Chưa có hồ sơ học viên</div>
            <div class="small">Chưa có học viên nào được liên kết với tài khoản phụ huynh này.</div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Họ và tên</th>
                        <th scope="col">Ngày sinh</th>
                        <th scope="col">Email</th>
                        <th scope="col" class="text-end">Tra cứu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($children as $child): ?>
                        <?php $studentId = (int) ($child['id'] ?? 0); ?>
                        <tr>
                            <td><?= $studentId ?></td>
                            <td class="fw-semibold"><?= $e($child['full_name'] ?? '') ?></td>
                            <td class="text-nowrap"><?= $e($child['date_of_birth'] ?? '') ?></td>
                            <td><?= $e($child['email'] ?? '') ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-secondary"
                                       href="<?= $e($baseUrl . 'index.php?controller=parent&action=attendance&id=' . $studentId) ?>">
                                        Chuyên cần
                                    </a>
                                    <a class="btn btn-sm btn-outline-secondary"
                                       href="<?= $e($baseUrl . 'index.php?controller=parent&action=scores&id=' . $studentId) ?>">
                                        Điểm số
                                    </a>
                                    <a class="btn btn-sm btn-outline-secondary"
                                       href="<?= $e($baseUrl . 'index.php?controller=parent&action=tuitions&id=' . $studentId) ?>">
                                        Học phí
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>