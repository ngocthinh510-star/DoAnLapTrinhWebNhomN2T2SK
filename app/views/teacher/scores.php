<?php

$e = static fn ($v): string => htmlspecialchars(
    (string) ($v ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';

$csrfField = $csrfField ?? '<input type="hidden" name="csrf_token" value="' .
    $e($_SESSION['csrf_token'] ?? '') . '">';

$classes = $classes ?? [];
$students = $students ?? [];

$selectedClassId = (int) ($selectedClassId ?? 0);
$examName = (string) ($examName ?? '');

?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Nhập điểm kiểm tra</h4>
        <p class="text-secondary small mb-0">
            Cập nhật điểm số (thang điểm 0 – 10) cho học viên trong lớp phụ trách
        </p>
    </div>

    <a href="<?= $e($baseUrl . 'index.php?controller=teacher&action=schedule') ?>"
       class="btn btn-sm btn-outline-secondary">
        Quay lại lịch dạy
    </a>
</div>

<!-- Chọn lớp và bài kiểm tra -->
<div class="card-clean p-3 p-lg-4 mb-4">
    <form method="GET"
          action="<?= $e($baseUrl . 'index.php') ?>"
          class="row g-3 align-items-end"
          data-validate="true">

        <input type="hidden" name="controller" value="teacher">
        <input type="hidden" name="action" value="scores">

        <div class="col-md-5">
            <label for="score_class_id" class="form-label fw-semibold">
                Lớp học phụ trách <span class="text-danger">*</span>
            </label>

            <select id="score_class_id"
                    name="class_id"
                    class="form-select"
                    required
                    data-label="Lớp học">

                <option value="">-- Chọn lớp học --</option>

                <?php foreach ($classes as $cls): ?>
                    <option value="<?= (int) $cls['id'] ?>"
                        <?= ((int) $cls['id'] === $selectedClassId) ? 'selected' : '' ?>>

                        <?= $e($cls['class_name'] ?? '') ?>

                        <?= !empty($cls['course_name'])
                            ? ' - ' . $e($cls['course_name'])
                            : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label for="filter_exam_name" class="form-label fw-semibold">
                Tên bài kiểm tra <span class="text-danger">*</span>
            </label>

            <input type="text"
                   id="filter_exam_name"
                   name="exam_name"
                   class="form-control"
                   maxlength="100"
                   placeholder="Ví dụ: Kiểm tra giữa kỳ"
                   value="<?= $e($examName) ?>"
                   required
                   data-label="Tên bài kiểm tra">
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-outline-primary w-100">
                Hiển thị danh sách
            </button>
        </div>
    </form>
</div>

<!-- Bảng nhập điểm -->
<div class="card-clean p-3 p-lg-4">

    <?php if (empty($classes)): ?>

        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">
                Bạn chưa được phân công lớp học nào.
            </p>
            <p class="small mb-0">
                Vui lòng liên hệ quản trị viên để kiểm tra phân công lớp.
            </p>
        </div>

    <?php elseif ($selectedClassId <= 0): ?>

        <div class="text-center py-5 text-secondary">
            Vui lòng chọn lớp học để nhập điểm.
        </div>

    <?php elseif (empty($students)): ?>

        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">
                Chưa có học viên nào trong lớp học này.
            </p>
            <p class="small mb-0">
                Vui lòng kiểm tra danh sách đăng ký lớp học.
            </p>
        </div>

    <?php else: ?>

        <form method="POST"
              action="<?= $e($baseUrl . 'index.php?controller=teacher&action=saveScores') ?>"
              data-validate="true">

            <?= $csrfField ?>

            <input type="hidden"
                   name="class_id"
                   value="<?= $selectedClassId ?>">

            <div class="row g-3 align-items-end mb-4">

                <div class="col-md-6">
                    <label for="post_exam_name" class="form-label fw-semibold">
                        Tên bài kiểm tra <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           id="post_exam_name"
                           name="exam_name"
                           class="form-control"
                           maxlength="100"
                           placeholder="Ví dụ: Kiểm tra giữa kỳ"
                           value="<?= $e($examName) ?>"
                           required
                           data-label="Tên bài kiểm tra">
                </div>

                <div class="col-md-6">
                    <p class="small text-secondary mb-2">
                        Quy định: Nhập điểm từ
                        <strong>0</strong> đến <strong>10</strong>.
                    </p>
                    <p class="small text-secondary mb-0">
                        Có thể nhập điểm thập phân, ví dụ: 8.5.
                    </p>
                </div>

            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-3">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;" class="text-center">STT</th>
                            <th>Họ và tên học viên</th>
                            <th style="width: 220px;">
                                Điểm số (0 – 10)
                                <span class="text-danger">*</span>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($students as $index => $st): ?>

                            <?php
                            $studentId = (int) ($st['student_id'] ?? 0);
                            $scoreVal = $st['score'] ?? '';
                            ?>

                            <tr>
                                <td class="text-center">
                                    <?= $index + 1 ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= $e($st['full_name'] ?? '') ?>
                                </td>

                                <td>
                                    <input type="number"
                                           name="scores[<?= $studentId ?>]"
                                           class="form-control"
                                           step="0.01"
                                           min="0"
                                           max="10"
                                           placeholder="0.00 - 10.00"
                                           value="<?= $e($scoreVal) ?>"
                                           required
                                           data-label="Điểm của <?= $e($st['full_name'] ?? 'học viên') ?>">
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    Lưu bảng điểm
                </button>
            </div>

        </form>

    <?php endif; ?>

</div>
