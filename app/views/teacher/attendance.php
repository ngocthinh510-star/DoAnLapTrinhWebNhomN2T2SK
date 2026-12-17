<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField = $csrfField ?? '<input type="hidden" name="csrf_token" value="' . $e($_SESSION['csrf_token'] ?? '') . '">';

$classes = $classes ?? [
    ['id' => 1, 'class_name' => 'Lớp A1', 'course_name' => 'Khóa tiếng Anh cơ bản'],
];
$selectedClassId = (int) ($selectedClassId ?? ($_GET['class_id'] ?? ($classes[0]['id'] ?? 1)));
$attendanceDate  = (string) ($attendanceDate ?? ($_GET['date'] ?? date('Y-m-d')));

$students = $students ?? [
    [
        'student_id' => 1,
        'full_name'  => 'Học viên B',
        'status'     => 'present',
        'note'       => '',
    ],
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Điểm danh buổi học</h4>
        <p class="text-secondary small mb-0">Ghi nhận tình trạng chuyên cần của học viên theo từng buổi dạy</p>
    </div>
    <a href="<?= $e($baseUrl . 'index.php?controller=teacher&action=schedule') ?>" class="btn btn-sm btn-outline-secondary">
        Quay lại lịch dạy
    </a>
</div>

<div class="card-clean p-3 p-lg-4 mb-4">
    <form method="GET" action="<?= $e($baseUrl . 'index.php') ?>" class="row g-3 align-items-end" data-validate="true">
        <input type="hidden" name="controller" value="teacher">
        <input type="hidden" name="action" value="attendance">

        <div class="col-md-5">
            <label for="filter_class_id" class="form-label fw-semibold">Lớp học phụ trách <span class="text-danger">*</span></label>
            <select id="filter_class_id" name="class_id" class="form-select" required data-label="Lớp học">
                <?php if (empty($classes)): ?>
                    <option value="">-- Chưa có lớp được phân công --</option>
                <?php else: ?>
                    <?php foreach ($classes as $cls): ?>
                        <option value="<?= (int) $cls['id'] ?>" <?= ((int) $cls['id'] === $selectedClassId) ? 'selected' : '' ?>>
                            <?= $e($cls['class_name']) ?><?= !empty($cls['course_name']) ? ' - ' . $e($cls['course_name']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label for="filter_attendance_date" class="form-label fw-semibold">Ngày điểm danh <span class="text-danger">*</span></label>
            <input type="date"
                   id="filter_attendance_date"
                   name="date"
                   class="form-control"
                   value="<?= $e($attendanceDate) ?>"
                   required
                   data-label="Ngày điểm danh">
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-outline-primary w-100">Xem danh sách lớp</button>
        </div>
    </form>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($students)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">Chưa có học viên nào trong lớp học này.</p>
            <p class="small mb-0">Vui lòng chọn lớp khác hoặc liên hệ quản trị viên để xếp học viên vào lớp.</p>
        </div>
    <?php else: ?>
        <form method="POST" action="<?= $e($baseUrl . 'index.php?controller=teacher&action=saveAttendance') ?>" data-validate="true">
            <?= $csrfField ?>
            <input type="hidden" name="class_id" value="<?= $selectedClassId ?>">
            <input type="hidden" name="attendance_date" value="<?= $e($attendanceDate) ?>">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <span class="small text-secondary">
                    Sĩ số lớp: <strong class="text-dark"><?= count($students) ?> học viên</strong> | Ngày: <strong class="text-dark"><?= $e($attendanceDate) ?></strong>
                </span>
                <div class="d-flex gap-2 small">
                    <span class="badge text-bg-success">Có mặt (present)</span>
                    <span class="badge text-bg-warning">Đi muộn (late)</span>
                    <span class="badge text-bg-danger">Vắng mặt (absent)</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-3">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;" class="text-center">STT</th>
                            <th>Họ và tên học viên</th>
                            <th style="width: 310px;">Trạng thái chuyên cần</th>
                            <th>Ghi chú buổi học</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $index => $st): ?>
                            <?php
                            $studentId = (int) ($st['student_id'] ?? $st['id'] ?? 0);
                            $status    = (string) ($st['status'] ?? 'present');
                            ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td class="fw-semibold"><?= $e($st['full_name'] ?? '') ?></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input"
                                                   type="radio"
                                                   name="attendance[<?= $studentId ?>][status]"
                                                   id="att_present_<?= $studentId ?>"
                                                   value="present"
                                                   <?= $status === 'present' ? 'checked' : '' ?>>
                                            <label class="form-check-label text-success fw-medium" for="att_present_<?= $studentId ?>">Có mặt</label>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input"
                                                   type="radio"
                                                   name="attendance[<?= $studentId ?>][status]"
                                                   id="att_late_<?= $studentId ?>"
                                                   value="late"
                                                   <?= $status === 'late' ? 'checked' : '' ?>>
                                            <label class="form-check-label text-warning fw-medium" for="att_late_<?= $studentId ?>">Đi muộn</label>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input"
                                                   type="radio"
                                                   name="attendance[<?= $studentId ?>][status]"
                                                   id="att_absent_<?= $studentId ?>"
                                                   value="absent"
                                                   <?= $status === 'absent' ? 'checked' : '' ?>>
                                            <label class="form-check-label text-danger fw-medium" for="att_absent_<?= $studentId ?>">Vắng</label>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="text"
                                           name="attendance[<?= $studentId ?>][note]"
                                           class="form-control form-control-sm"
                                           maxlength="255"
                                           placeholder="Ví dụ: Xin phép nghỉ ốm..."
                                           value="<?= $e($st['note'] ?? '') ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">Lưu điểm danh</button>
            </div>
        </form>
    <?php endif; ?>
</div>