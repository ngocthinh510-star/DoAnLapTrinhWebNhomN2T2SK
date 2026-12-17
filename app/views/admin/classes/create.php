<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');

$courses  = $courses ?? [];
$teachers = $teachers ?? [];
$old      = $old ?? [];
$errors   = $errors ?? [];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Thêm lớp học mới</h4>
        <p class="text-secondary small mb-0">Tạo lớp học mới và phân công khóa học, giáo viên phụ trách</p>
    </div>
    <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=classes') ?>" class="btn btn-sm btn-outline-secondary">
        &larr; Quay lại danh sách
    </a>
</div>

<?php if (!empty($errors) && is_array($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1">Vui lòng kiểm tra lại thông tin:</div>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= $e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card-clean p-3 p-lg-4" style="max-width: 720px;">
    <form method="POST" action="<?= $e($baseUrl . 'index.php?controller=admin&action=storeClass') ?>" data-validate="true">
        <?= $csrfField ?>

        <div class="mb-3">
            <label for="class_name" class="form-label fw-semibold">Tên lớp học <span class="text-danger">*</span></label>
            <input type="text"
                   id="class_name"
                   name="class_name"
                   class="form-control"
                   maxlength="50"
                   placeholder="Ví dụ: Lớp A2 - Tối 2/4/6"
                   value="<?= $e($old['class_name'] ?? '') ?>"
                   required
                   data-label="Tên lớp học">
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="course_id" class="form-label fw-semibold">Thuộc khóa học</label>
                <select id="course_id" name="course_id" class="form-select">
                    <option value="">-- Chọn khóa học (tùy chọn) --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= ((string) ($old['course_id'] ?? '') === (string) $c['id']) ? 'selected' : '' ?>>
                            <?= $e($c['course_name'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="teacher_id" class="form-label fw-semibold">Giáo viên phụ trách</label>
                <select id="teacher_id" name="teacher_id" class="form-select">
                    <option value="">-- Chọn giáo viên (tùy chọn) --</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= (int) $t['id'] ?>" <?= ((string) ($old['teacher_id'] ?? '') === (string) $t['id']) ? 'selected' : '' ?>>
                            <?= $e($t['full_name'] ?? '') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=classes') ?>" class="btn btn-outline-secondary">Hủy</a>
            <button type="submit" class="btn btn-primary px-4">Lưu lớp học</button>
        </div>
    </form>
</div>