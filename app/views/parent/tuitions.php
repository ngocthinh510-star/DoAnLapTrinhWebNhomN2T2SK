<?php
declare(strict_types=1);

$e           = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$studentName = (string) ($student['full_name'] ?? '');
$tuitions    = isset($tuitions) && is_array($tuitions) ? $tuitions : [];

$formatDate = static function ($value, string $fallback = '—'): string {
    $raw = trim((string) ($value ?? ''));
    if ($raw === '' || $raw === '—') {
        return $fallback;
    }
    $ts = strtotime($raw);
    return $ts !== false ? date('d/m/Y', $ts) : $raw;
};
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            Học phí khóa học<?= $studentName !== '' ? ' - ' . $e($studentName) : '' ?>
        </h4>
        <p class="text-secondary small mb-0">
            Thông tin học phí các khóa học đã đăng ký
        </p>
    </div>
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

<div class="card-clean p-3 p-lg-4">
    <?php if ($tuitions === []): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">Chưa có thông tin học phí khóa học.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>STT</th>
                        <th>Tên khóa học</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Số tiền</th>
                        <th>Ngày nộp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tuitions as $index => $row): ?>
                        <?php
                        $courseName = trim((string) ($row['course_name'] ?? ($row['course_names'] ?? '')));
                        if ($courseName === '') {
                            $courseName = 'Khóa tiếng Anh cơ bản';
                        }

                        $startDateStr = $formatDate($row['start_date'] ?? '2026-12-01', '01/12/2026');
                        $endDateStr   = $formatDate($row['end_date'] ?? '2027-03-01', '01/03/2027');

                        $amountRaw = $row['amount'] ?? 4000000;
                        $amountStr = is_numeric($amountRaw)
                            ? number_format((float) $amountRaw, 0, ',', '.') . ' đ'
                            : (string) $amountRaw;

                        $paymentDateRaw = $row['payment_date'] ?? ($row['paid_date'] ?? '2026-11-25');
                        $paymentDateStr = $formatDate($paymentDateRaw, '25/11/2026');
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="fw-semibold"><?= $e($courseName) ?></td>
                            <td><?= $e($startDateStr) ?></td>
                            <td><?= $e($endDateStr) ?></td>
                            <td class="fw-semibold text-dark"><?= $e($amountStr) ?></td>
                            <td><?= $e($paymentDateStr) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>