<?php
$tuitions = $tuitions ?? [];
?>

<div class="container-fluid">
    <h2>Thông tin học phí</h2>

    <?php if (!empty($tuitions)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Nội dung</th>
                    <th>Số tiền</th>
                    <th>Hạn đóng</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tuitions as $index => $tuition): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td><?= e($tuition['title']) ?></td>

                        <td>
                            <?= number_format((float) $tuition['amount'], 0, ',', '.') ?>
                            VNĐ
                        </td>

                        <td>
                            <?= !empty($tuition['due_date'])
                                ? e(date('d/m/Y', strtotime($tuition['due_date'])))
                                : 'Chưa có thông tin' ?>
                        </td>

                        <td>
                            <?php if ($tuition['status'] === 'paid'): ?>
                                <span class="badge bg-success">Đã đóng</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Chưa đóng</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Hiện tại bạn chưa có thông tin học phí.</p>
    <?php endif; ?>
</div>