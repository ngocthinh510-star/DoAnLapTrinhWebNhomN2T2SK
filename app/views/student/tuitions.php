<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$base = $baseUrl ?? '';

$tuitions = $tuitions ?? [
    [
        'id'       => 1,
        'title'    => 'Học phí tháng 12',
        'amount'   => 1500000,
        'due_date' => '2026-12-20',
        'status'   => 'unpaid',
    ],
    [
        'id'       => 2,
        'title'    => 'Học phí tháng 11',
        'amount'   => 1500000,
        'due_date' => '2026-11-20',
        'status'   => 'paid',
    ],
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tra cứu học phí</h4>
        <p class="text-secondary small mb-0">Thông tin các khoản học phí và trạng thái thanh toán của bạn</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= $e($base) ?>index.php?controller=student&action=schedule" class="btn btn-outline-primary btn-sm">Thời khóa biểu</a>
        <a href="<?= $e($base) ?>index.php?controller=student&action=scores" class="btn btn-outline-secondary btn-sm">Bảng điểm</a>
    </div>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($tuitions)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">Hiện chưa có thông báo học phí nào.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Khoản phí</th>
                        <th style="width: 180px;">Số tiền</th>
                        <th style="width: 160px;">Hạn đóng</th>
                        <th style="width: 160px;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tuitions as $row): ?>
                        <?php
                        $isPaid = (($row['status'] ?? 'unpaid') === 'paid');
                        $amount = number_format((float) ($row['amount'] ?? 0), 0, ',', '.') . ' đ';
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= $e($row['title'] ?? '') ?></td>
                            <td class="fw-semibold text-dark"><?= $e($amount) ?></td>
                            <td><?= $e($row['due_date'] ?? 'Đang cập nhật') ?></td>
                            <td>
                                <?php if ($isPaid): ?>
                                    <span class="badge text-bg-success px-3 py-2">Đã đóng</span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning px-3 py-2">Chưa đóng</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>