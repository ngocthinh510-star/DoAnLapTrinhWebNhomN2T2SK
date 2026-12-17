<?php
$schedules = $schedules ?? [];
$dayNames = $dayNames ?? [];
?>

<div class="container-fluid">
    <h2>Thời khóa biểu</h2>

    <?php if (!empty($schedules)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Thứ</th>
                    <th>Lớp học</th>
                    <th>Khóa học</th>
                    <th>Thời gian</th>
                    <th>Phòng học</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($schedules as $index => $schedule): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td>
                            <?= e($dayNames[(int) $schedule['day_of_week']] ?? 'Không xác định') ?>
                        </td>

                        <td><?= e($schedule['class_name']) ?></td>

                        <td><?= e($schedule['course_name'] ?? '') ?></td>

                        <td>
                            <?= e(substr($schedule['start_time'], 0, 5)) ?>
                            -
                            <?= e(substr($schedule['end_time'], 0, 5)) ?>
                        </td>

                        <td><?= e($schedule['room'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Hiện tại bạn chưa có lịch học.</p>
    <?php endif; ?>
</div>