<?php
declare(strict_types=1);

$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$studentId   = (int) ($student['id'] ?? 0);
$studentName = (string) ($student['full_name'] ?? '');
$status      = $status ?? null;
$tuitions    = is_array($tuitions ?? null) ? $tuitions : [];

$totalAmount  = 0.0;
$unpaidAmount = 0.0;
foreach ($tuitions as $t) {
    if (is_numeric($t['amount'] ?? null)) {
        $amt = (float) $t['amount'];
        $totalAmount += $amt;
        if (($t['status'] ?? '') !== 'paid') {
            $unpaidAmount += $amt;
        }
    }
}

$statusMeta = [
    'paid'   => ['label' => 'Đã thanh toán', 'badge' => 'text-bg-success'],
    'unpaid' => ['label' => 'Chưa thanh toán', 'badge' => 'text-bg-warning'],
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Học phí: <?= e($studentName) ?></h1>
        <p class="text-secondary small mb-0">Danh sách các khoản học phí và trạng thái thanh toán.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="<?= e($baseUrl . 'index.php?controller=parent&action=index') ?>">
            Danh sách con
        </a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($baseUrl . 'index.php?controller=parent&action=attendance&id=' . $studentId) ?>">
            Chuyên cần
        </a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($baseUrl . 'index.php?controller=parent&action=scores&id=' . $studentId) ?>">
            Bảng điểm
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

<div class="row g-3 mb-3">
    <div class="col-sm-6">
        <div class="card-clean p-3">
            <div class="text-secondary small">Tổng học phí (theo danh sách đang xem)</div>
            <div class="h5 mb-0 mt-1 fw-bold"><?= e(number_format($totalAmount, 0, ',', '.')) ?> đ</div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card-clean p-3">
            <div class="text-secondary small">Còn chưa thanh toán</div>
            <div class="h5 mb-0 mt-1 fw-bold text-danger"><?= e(number_format($unpaidAmount, 0, ',', '.')) ?> đ</div>
        </div>
    </div>
</div>

<div class="card-clean p-3 p-md-4 mb-3">
    <form method="get" action="<?= e($baseUrl . 'index.php') ?>" class="row g-3 align-items-end">
        <input type="hidden" name="controller" value="parent">
        <input type="hidden" name="action" value="tuitions">
        <input type="hidden" name="id" value="<?= $studentId ?>">

        <div class="col-md-4">
            <label for="tuition_status" class="form-label small fw-semibold">Trạng thái</label>
            <select id="tuition_status" name="status" class="form-select form-select-sm">
                <option value="" <?= $status === null ? 'selected' : '' ?>>Tất cả</option>
                <option value="paid" <?= $status === 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
                <option value="unpaid" <?= $status === 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-sm btn-primary">Lọc</button>
        </div>
    </form>
</div>

<div class="card-clean p-3 p-md-4">
    <?php if ($tuitions === []): ?>
        <div class="text-secondary py-2">Không có khoản học phí nào phù hợp.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Khoản phí</th>
                        <th scope="col">Số tiền</th>
                        <th scope="col">Hạn đóng</th>
                        <th scope="col">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tuitions as $row): ?>
                        <?php
                        $rowStatus = (string) ($row['status'] ?? '');
                        $meta      = $statusMeta[$rowStatus] ?? ['label' => $rowStatus, 'badge' => 'text-bg-secondary'];
                        $amountRaw = $row['amount'] ?? 0;
                        $amountStr = is_numeric($amountRaw)
                            ? number_format((float) $amountRaw, 0, ',', '.') . ' đ'
                            : (string) $amountRaw;
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= e($row['title'] ?? '') ?></td>
                            <td><?= e($amountStr) ?></td>
                            <td><?= e($row['due_date'] ?? '') ?></td>
                            <td><span class="badge <?= e($meta['badge']) ?>"><?= e($meta['label']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>