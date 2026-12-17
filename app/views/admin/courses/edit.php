<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');

$course = $course ?? [];
$old    = !empty($old) ? $old : $course;
$errors = $errors ?? [];
$id     = (int) ($course['id'] ?? $old['id'] ?? 0);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Chỉnh sửa khóa học #<?= $id ?></h4>
        <p class="text-secondary small mb-0">Cập nhật tên và thời gian đào tạo của khóa học</p>
    </div>
    <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses') ?>" class="btn btn-sm btn-outline-secondary">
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
    <form method="POST" action="<?= $e($baseUrl . 'index.php?controller=admin&action=updateCourse') ?>" data-validate="true">
        <?= $csrfField ?>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="mb-3">
            <label for="course_name" class="form-label fw-semibold">Tên khóa học <span class="text-danger">*</span></label>
            <input type="text"
                   id="course_name"
                   name="course_name"
                   class="form-control"
                   maxlength="100"
                   value="<?= $e($old['course_name'] ?? '') ?>"
                   required
                   data-label="Tên khóa học">
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="start_date" class="form-label fw-semibold">Ngày bắt đầu</label>
                <input type="date"
                       id="start_date"
                       name="start_date"
                       class="form-control"
                       value="<?= $e($old['start_date'] ?? '') ?>"
                       data-label="Ngày bắt đầu">
            </div>

            <div class="col-md-6">
                <label for="end_date" class="form-label fw-semibold">Ngày kết thúc</label>
                <input type="date"
                       id="end_date"
                       name="end_date"
                       class="form-control"
                       value="<?= $e($old['end_date'] ?? '') ?>"
                       data-after="#start_date"
                       data-msg-after="Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu."
                       data-label="Ngày kết thúc">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses') ?>" class="btn btn-outline-secondary">Hủy</a>
            <button type="submit" class="btn btn-primary px-4">Cập nhật khóa học</button>
        </div>
    </form>
</div>