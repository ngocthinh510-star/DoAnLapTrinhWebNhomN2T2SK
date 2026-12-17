<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');

$old    = $old ?? [];
$errors = $errors ?? [];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Thêm khóa học mới</h4>
        <p class="text-secondary small mb-0">Tạo chương trình đào tạo mới trong hệ thống</p>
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
    <form method="POST" action="<?= $e($baseUrl . 'index.php?controller=admin&action=storeCourse') ?>" data-validate="true">
        <?= $csrfField ?>

        <div class="mb-3">
            <label for="course_name" class="form-label fw-semibold">Tên khóa học <span class="text-danger">*</span></label>
            <input type="text"
                   id="course_name"
                   name="course_name"
                   class="form-control"
                   maxlength="100"
                   placeholder="Ví dụ: Khóa IELTS Foundation K12"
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
            <div class="col-12">
                <div class="form-text">Có thể để trống cả hai ngày nếu chưa chốt lịch khai giảng, hoặc nhập đầy đủ cả ngày bắt đầu và ngày kết thúc.</div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses') ?>" class="btn btn-outline-secondary">Hủy</a>
            <button type="submit" class="btn btn-primary px-4">Lưu khóa học</button>
        </div>
    </form>
</div>