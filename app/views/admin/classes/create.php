<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$old = $old ?? [];
$errors = $errors ?? [];
$courses = $courses ?? [];
$teachers = $teachers ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold m-0">Thêm lớp học</h4>
  <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=admin&amp;action=classes">Quay lại</a>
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

<form class="card-clean p-3 p-md-4" method="post" action="index.php?controller=admin&amp;action=storeClass">
  <?= $csrfField ?? '' ?>

  <div class="row g-3">
    <div class="col-md-12">
      <label class="form-label small fw-semibold" for="class_name">
        Tên lớp học <span class="text-danger">*</span>
      </label>
      <input id="class_name" class="form-control form-control-sm" name="class_name"
             required maxlength="50" value="<?= $e($old['class_name'] ?? '') ?>">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="course_id">Khóa học</label>
      <select id="course_id" class="form-select form-select-sm" name="course_id">
        <option value="">-- Chọn khóa học --</option>
        <?php foreach ($courses as $course): ?>
          <?php $cid = (string)($course['id'] ?? ''); ?>
          <option value="<?= $e($cid) ?>" <?= ((string)($old['course_id'] ?? '') === $cid) ? 'selected' : '' ?>>
            <?= $e($course['course_name'] ?? ('#' . $cid)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="teacher_id">Giáo viên phụ trách</label>
      <select id="teacher_id" class="form-select form-select-sm" name="teacher_id">
        <option value="">-- Chọn giáo viên --</option>
        <?php foreach ($teachers as $teacher): ?>
          <?php $tid = (string)($teacher['id'] ?? ''); ?>
          <option value="<?= $e($tid) ?>" <?= ((string)($old['teacher_id'] ?? '') === $tid) ? 'selected' : '' ?>>
            <?= $e($teacher['full_name'] ?? ('#' . $tid)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary btn-sm">Thêm mới</button>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=admin&amp;action=classes">Hủy</a>
  </div>
</form>