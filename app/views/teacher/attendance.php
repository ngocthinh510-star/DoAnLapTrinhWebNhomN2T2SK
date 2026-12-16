<?php
declare(strict_types=1);

$classes = is_array($classes ?? null) ? $classes : [];
$selectedClassId = (int) ($selectedClassId ?? 0);
$attendanceDate = (string) ($attendanceDate ?? date('Y-m-d'));
$students = is_array($students ?? null) ? $students : [];
$statuses = is_array($statuses ?? null) ? $statuses : ['present', 'absent', 'late'];

$statusLabels = [
    'present' => 'Có mặt',
    'absent'  => 'Vắng',
    'late'    => 'Đi trễ',
];
?>

<div class="teacher-attendance">
    <h2>Điểm danh lớp học</h2>

    <?php if (!empty($flash) && is_array($flash)): ?>
        <div class="alert alert-<?= e($flash['type'] ?? 'info') ?>">
            <?= e($flash['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <form method="GET" action="index.php">
        <input type="hidden" name="controller" value="teacher">
        <input type="hidden" name="action" value="attendance">

        <label for="class_id">Lớp:</label>
        <select id="class_id" name="class_id">
            <?php foreach ($classes as $class): ?>
                <?php $cid = (int) ($class['id'] ?? 0); ?>
                <option value="<?= e($cid) ?>" <?= $cid === $selectedClassId ? 'selected' : '' ?>>
                    <?= e($class['class_name'] ?? '') ?>
                    <?php if (!empty($class['course_name'])): ?>
                        (<?= e($class['course_name']) ?>)
                    <?php endif; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="date">Ngày:</label>
        <input id="date" type="date" name="date" value="<?= e($attendanceDate) ?>">

        <button type="submit">Xem</button>
    </form>

    <?php if ($selectedClassId <= 0 || empty($students)): ?>
        <p>Không có học viên để hiển thị.</p>
    <?php else: ?>
        <form method="POST" action="index.php?controller=teacher&amp;action=saveAttendance">
            <?= $csrfField ?? '' ?>
            <input type="hidden" name="class_id" value="<?= e($selectedClassId) ?>">
            <input type="hidden" name="attendance_date" value="<?= e($attendanceDate) ?>">

            <table border="1" cellpadding="6" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Học viên</th>
                        <th>Trạng thái</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $student): ?>
                        <?php
                        $sid = (int) ($student['student_id'] ?? 0);
                        $curStatus = (string) ($student['status'] ?? 'present');
                        if (!in_array($curStatus, $statuses, true)) {
                            $curStatus = 'present';
                        }
                        ?>
                        <tr>
                            <td><?= e($index + 1) ?></td>
                            <td><?= e($student['full_name'] ?? '') ?></td>
                            <td>
                                <select name="attendance[<?= e($sid) ?>][status]">
                                    <?php foreach ($statuses as $st): ?>
                                        <option value="<?= e($st) ?>" <?= $curStatus === $st ? 'selected' : '' ?>>
                                            <?= e($statusLabels[$st] ?? $st) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input
                                    type="text"
                                    name="attendance[<?= e($sid) ?>][note]"
                                    value="<?= e($student['note'] ?? '') ?>"
                                    maxlength="255"
                                    placeholder="Ghi chú (tùy chọn)"
                                >
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <br>
            <button type="submit">Lưu điểm danh</button>
        </form>
    <?php endif; ?>
</div>