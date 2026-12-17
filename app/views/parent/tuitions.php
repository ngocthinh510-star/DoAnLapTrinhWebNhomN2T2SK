<?php
declare(strict_types=1);

$studentName = (string) ($student['full_name'] ?? '');
$tuitions    = is_array($tuitions ?? null) ? $tuitions : [];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Học phí: <?= e($studentName) ?></h1>
        <p class="text-secondary small mb-0">Danh sách các khoản học phí theo khóa học.</p>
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

<div class="card-clean p-3 p-md-4">
    <?php if ($tuitions === []): ?>
        <div class="text-secondary py-2">Không có khoản học phí nào.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Số thứ tự</th>
                        <th scope="col">Tên khóa</th>
                        <th scope="col">Ngày bắt đầu</th>
                        <th scope="col">Ngày kết thúc</th>
                        <th scope="col">Số tiền</th>
                        <th scope="col">Ngày nộp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tuitions as $index => $row): ?>
                        <?php
                        $stt        = $index + 1;
                        $courseName = trim((string) ($row['course_names'] ?? ''));
                        if ($courseName === '') {
                            $courseName = (string) ($row['title'] ?? '—');
                        }
                        $startDate = (string) ($row['start_date'] ?? '');
                        $endDate   = (string) ($row['end_date'] ?? '');
                        $amountRaw = $row['amount'] ?? 0;
                        $amountStr = is_numeric($amountRaw)
                            ? number_format((float) $amountRaw, 0, ',', '.') . ' đ'
                            : (string) $amountRaw;

                        $rawPaidDate = trim((string) ($row['paid_date'] ?? ''));
                        if ($rawPaidDate === '') {
                            $rawPaidDate = trim((string) ($row['due_date'] ?? ''));
                        }
                        $dt = $rawPaidDate !== '' ? DateTime::createFromFormat('Y-m-d', $rawPaidDate) : false;
                        $paidDateStr = $dt !== false ? $dt->format('d-m-Y') : $rawPaidDate;
                        ?>
                        <tr>
                            <td><?= $stt ?></td>
                            <td class="fw-semibold"><?= e($courseName) ?></td>
                            <td><?= e($startDate !== '' ? $startDate : '—') ?></td>
                            <td><?= e($endDate !== '' ? $endDate : '—') ?></td>
                            <td><?= e($amountStr) ?></td>
                            <td><?= e($paidDateStr !== '' ? $paidDateStr : '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>


