<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$old = $old ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold m-0">Thêm khóa học</h4>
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

<form class="card-clean p-3 p-md-4" method="post" action="index.php?controller=admin&amp;action=storeCourse">
  <?= $csrfField ?? '' ?>

  <div class="row g-3">
    <div class="col-md-12">
      <label class="form-label small fw-semibold" for="course_name">
        Tên khóa học <span class="text-danger">*</span>
      </label>
      <input id="course_name" class="form-control form-control-sm" name="course_name" required maxlength="100"
             value="<?= $e($old['course_name'] ?? '') ?>">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="start_date">Ngày bắt đầu</label>
      <input id="start_date" class="form-control form-control-sm" type="date" name="start_date"
             value="<?= $e($old['start_date'] ?? '') ?>"
             onchange="this.form.end_date.min = this.value">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="end_date">Ngày kết thúc</label>
      <input id="end_date" class="form-control form-control-sm" type="date" name="end_date"
             value="<?= $e($old['end_date'] ?? '') ?>"
             min="<?= $e($old['start_date'] ?? '') ?>">
    </div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary btn-sm">Thêm mới</button>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=admin&amp;action=courses">Hủy</a>
  </div>
</form>