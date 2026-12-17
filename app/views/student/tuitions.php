<?php

$e = static fn ($v): string => htmlspecialchars(
    (string) ($v ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

// Định dạng ngày tháng.
$formatDate = static function ($date): string {
    if (empty($date) || $date === '0000-00-00') {
        return 'Chưa có';
    }

    $timestamp = strtotime((string) $date);

    if ($timestamp === false) {
        return 'Chưa có';
    }

    return date('d/m/Y', $timestamp);
};

?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Học phí khóa học</h4>
        <p class="text-secondary small mb-0">
            Thông tin học phí các khóa học bạn đã đăng ký
        </p>
    </div>
</div>

<div class="card-clean p-3 p-lg-4">

    <?php if (empty($tuitions)): ?>

        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">
                Chưa có thông tin học phí khóa học.
            </p>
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

                        <tr>
                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td class="fw-semibold">
                                <?= $e($row['course_name']) ?>
                            </td>

                            <td>
                                <?= $e($formatDate($row['start_date'])) ?>
                            </td>

                            <td>
                                <?= $e($formatDate($row['end_date'])) ?>
                            </td>

                            <td class="fw-semibold text-dark">
                                <?= number_format(
                                    (float) $row['amount'],
                                    0,
                                    ',',
                                    '.'
                                ) ?> đ
                            </td>

                            <td>
                                <?= $e($formatDate($row['paid_date'])) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>

    <?php endif; ?>

</div>
