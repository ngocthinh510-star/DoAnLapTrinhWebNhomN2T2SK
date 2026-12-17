<?php
$attendances = $attendances ?? [];
?>

<div class="container-fluid">
    <h2>Chuyên cần</h2>

    <?php if (!empty($attendances)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Lớp học</th>
                    <th>Ngày điểm danh</th>
                    <th>Trạng thái</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($attendances as $index => $attendance): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td><?= e($attendance['class_name']) ?></td>

                        <td>
                            <?= e(date('d/m/Y', strtotime($attendance['attendance_date']))) ?>
                        </td>

                        <td>
                            <?php if ($attendance['status'] === 'present'): ?>
                                <span class="badge bg-success">Có mặt</span>
                            <?php elseif ($attendance['status'] === 'absent'): ?>
                                <span class="badge bg-danger">Vắng</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">
                                    <?= e($attendance['status']) ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td><?= e($attendance['note'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Hiện tại bạn chưa có dữ liệu chuyên cần.</p>
    <?php endif; ?>
</div>