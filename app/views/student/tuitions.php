
<?php

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');

$tuitions = $tuitions ?? [];

?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tra cứu học phí</h4>
        <p class="text-secondary small mb-0">
            Thông tin các khoản học phí và trạng thái thanh toán của bạn
        </p>
    </div>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($tuitions)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">
                Hiện chưa có thông báo học phí nào.
            </p>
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
                        $amount = number_format(
                            (float) ($row['amount'] ?? 0),
                            0,
                            ',',
                            '.'
                        ) . ' đ';
                        ?>

                        <tr>
                            <td class="fw-semibold">
                                <?= $e($row['title'] ?? '') ?>
                            </td>

                            <td class="fw-semibold text-dark">
                                <?= $e($amount) ?>
                            </td>

                            <td>
                                <?= !empty($row['due_date'])
                                    ? $e(date('d/m/Y', strtotime($row['due_date'])))
                                    : 'Chưa có thông tin' ?>
                            </td>

                            <td>
                                <?php if ($isPaid): ?>
                                    <span class="badge text-bg-success px-3 py-2">
                                        Đã đóng
                                    </span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning px-3 py-2">
                                        Chưa đóng
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
