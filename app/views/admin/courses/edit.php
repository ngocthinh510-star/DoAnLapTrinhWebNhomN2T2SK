<?php
// --- PHẦN CỦA BẠN (HEAD) ---
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$old = $old ?? [];
// Ưu tiên dữ liệu vừa nhập (khi lỗi), nếu không thì lấy từ CSDL
$val = fn($key) => $old[$key] ?? $course[$key] ?? '';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold m-0">Sửa khóa học</h4>
  <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=admin&amp;action=courses">Quay lại</a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0">
      <?php foreach ($errors as $error): ?>
        <li><?= $e($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form class="card-clean p-3 p-md-4" method="post" action="index.php?controller=admin&amp;action=updateCourse">
  <?= $csrfField ?? '' ?>
  <input type="hidden" name="id" value="<?= $e($course['id'] ?? '') ?>">

  <div class="row g-3">
    <div class="col-md-12">
      <label class="form-label small fw-semibold" for="course_name">
        Tên khóa học <span class="text-danger">*</span>
      </label>
      <input id="course_name" class="form-control form-control-sm" name="course_name" required maxlength="100"
             value="<?= $e($val('course_name')) ?>">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="start_date">Ngày bắt đầu</label>
      <input id="start_date" class="form-control form-control-sm" type="date" name="start_date"
             value="<?= $e($val('start_date')) ?>"
             onchange="this.form.end_date.min = this.value">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="end_date">Ngày kết thúc</label>
      <input id="end_date" class="form-control form-control-sm" type="date" name="end_date"
             value="<?= $e($val('end_date')) ?>"
             min="<?= $e($val('start_date')) ?>">
    </div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary btn-sm">Cập nhật</button>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=admin&amp;action=courses">Hủy</a>
  </div>
</form>

<!-- --- PHẦN BỔ SUNG TỪ BẢN CỦA TRÂN (origin/feat/admin) --- -->
<?php
$baseUrl_tran = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField_tran = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');
$course_tran = $course ?? [];
$old_tran = !empty($old) ? $old : $course_tran;
$errors_tran = $errors ?? [];
$id_tran = (int) ($course_tran['id'] ?? $old_tran['id'] ?? 0);
?>

<div class="mt-4 pt-4 border-top">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h5 class="fw-bold mb-1">Chỉnh sửa khóa học #<?= $id_tran ?> (mẫu của Trân)</h5>
      <p class="text-secondary small mb-0">Cập nhật tên và thời gian đào tạo của khóa học</p>
    </div>
    <a href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=courses') ?>" class="btn btn-sm btn-outline-secondary">
      &larr; Quay lại danh sách
    </a>
  </div>

  <?php if (!empty($errors_tran) && is_array($errors_tran)): ?>
    <div class="alert alert-danger" role="alert">
      <div class="fw-semibold mb-1">Vui lòng kiểm tra lại thông tin:</div>
      <ul class="mb-0 ps-3">
        <?php foreach ($errors_tran as $err): ?>
          <li><?= $e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="card-clean p-3 p-lg-4" style="max-width: 720px;">
    <form method="POST" action="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=updateCourse') ?>" data-validate="true">
      <?= $csrfField_tran ?>
      <input type="hidden" name="id" value="<?= $id_tran ?>">

      <div class="mb-3">
        <label for="course_name_tran" class="form-label fw-semibold">Tên khóa học <span class="text-danger">*</span></label>
        <input type="text"
               id="course_name_tran"
               name="course_name"
               class="form-control"
               maxlength="100"
               value="<?= $e($old_tran['course_name'] ?? '') ?>"
               required
               data-label="Tên khóa học">
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label for="start_date_tran" class="form-label fw-semibold">Ngày bắt đầu</label>
          <input type="date"
                 id="start_date_tran"
                 name="start_date"
                 class="form-control"
                 value="<?= $e($old_tran['start_date'] ?? '') ?>"
                 data-label="Ngày bắt đầu">
        </div>

        <div class="col-md-6">
          <label for="end_date_tran" class="form-label fw-semibold">Ngày kết thúc</label>
          <input type="date"
                 id="end_date_tran"
                 name="end_date"
                 class="form-control"
                 value="<?= $e($old_tran['end_date'] ?? '') ?>"
                 data-after="#start_date_tran"
                 data-msg-after="Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu."
                 data-label="Ngày kết thúc">
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2">
        <a href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=courses') ?>" class="btn btn-outline-secondary">Hủy</a>
        <button type="submit" class="btn btn-primary px-4">Cập nhật khóa học</button>
      </div>
    </form>
  </div>
</div>