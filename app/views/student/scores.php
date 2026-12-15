<?php
$scores = $scores ?? [];
?>

<div class="container-fluid">
    <h2>Bảng điểm</h2>

    <?php if (!empty($scores)): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Lớp học</th>
                    <th>Khóa học</th>
                    <th>Bài kiểm tra</th>
                    <th>Điểm</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($scores as $index => $score): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td><?= e($score['class_name']) ?></td>

                        <td><?= e($score['course_name'] ?? '') ?></td>

                        <td><?= e($score['exam_name']) ?></td>

                        <td><?= e($score['score']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Hiện tại bạn chưa có điểm kiểm tra.</p>
    <?php endif; ?>
</div>