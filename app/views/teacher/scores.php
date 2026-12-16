
<?php
// Dữ liệu được truyền từ TeacherController.
$classes = $classes ?? [];
$classId = $classId ?? 0;
$examName = $examName ?? '';
$students = $students ?? [];
$oldScores = $oldScores ?? [];
?>

<div class="container-fluid">
    <h2>Nhập điểm học viên</h2>

    <!-- Hiển thị thông báo sau khi lưu -->
    <?php if (!empty($flash)): ?>
        <div class="alert alert-info">
            <?= e($flash['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <!-- Form chọn lớp và bài kiểm tra -->
    <form method="GET" action="index.php">
        <input type="hidden" name="controller" value="teacher">
        <input type="hidden" name="action" value="scores">

        <div class="mb-3">
            <label for="class_id">Chọn lớp:</label>

            <select name="id" id="class_id" class="form-control" required>
                <option value="">-- Chọn lớp --</option>

                <?php foreach ($classes as $class): ?>
                    <option
                        value="<?= e($class['id']) ?>"
                        <?= (int) $classId === (int) $class['id'] ? 'selected' : '' ?>
                    >
                        <?= e($class['class_name']) ?>
                        <?php if (!empty($class['course_name'])): ?>
                            - <?= e($class['course_name']) ?>
                        <?php endif; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="exam_name">Tên bài kiểm tra:</label>

            <input
                type="text"
                name="exam_name"
                id="exam_name"
                class="form-control"
                value="<?= e($examName) ?>"
                maxlength="100"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Xem danh sách học viên
        </button>
    </form>

    <?php if ($classId > 0 && $examName === ''): ?>
        <p>Vui lòng nhập tên bài kiểm tra trước khi xem danh sách học viên.</p>
    <?php endif; ?>

    <!-- Bảng nhập điểm -->
    <?php if ($classId > 0 && $examName !== ''): ?>
        <hr>

        <h4>Danh sách học viên</h4>

        <?php if (!empty($students)): ?>
            <form method="POST" action="index.php?controller=teacher&action=saveScores">

                <!-- CSRF token -->
                <?= $csrfField ?>

                <input
                    type="hidden"
                    name="class_id"
                    value="<?= e($classId) ?>"
                >

                <input
                    type="hidden"
                    name="exam_name"
                    value="<?= e($examName) ?>"
                >

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Họ và tên</th>
                            <th>Điểm (0–10)</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($students as $index => $student): ?>
                            <?php
                            $studentId = (int) $student['student_id'];
                            $score = $oldScores[$studentId] ?? '';
                            ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= e($student['full_name']) ?>
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        name="scores[<?= e($studentId) ?>]"
                                        class="form-control"
                                        min="0"
                                        max="10"
                                        step="0.1"
                                        value="<?= e($score) ?>"
                                    >
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <button type="submit" class="btn btn-success">
                    Lưu điểm
                </button>
            </form>

        <?php else: ?>
            <p>Lớp này chưa có học viên đăng ký.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
