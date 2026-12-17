<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$old = $old ?? [];
$class = $class ?? [];
$errors = $errors ?? [];
$courses = $courses ?? [];
$teachers = $teachers ?? [];
$daysMap = $daysMap ?? [2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4', 5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'Chủ nhật'];

$val = fn($key) => $old[$key] ?? $class[$key] ?? '';
$selectedDays = array_map('intval', (array)($old['days_of_week'] ?? []));
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold m-0">Sửa lớp học</h4>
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

<form class="card-clean p-3 p-md-4" method="post" action="index.php?controller=admin&amp;action=updateClass">
  <?= $csrfField ?? '' ?>
  <input type="hidden" name="id" value="<?= $e($class['id'] ?? '') ?>">

  <div class="row g-3">
    <div class="col-md-12">
      <label class="form-label small fw-semibold" for="class_name">
        Tên lớp học <span class="text-danger">*</span>
      </label>
      <input id="class_name" class="form-control form-control-sm" name="class_name"
             required maxlength="50" value="<?= $e($val('class_name')) ?>">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="course_id">Khóa học</label>
      <select id="course_id" class="form-select form-select-sm" name="course_id">
        <option value="">-- Chọn khóa học --</option>
        <?php $curCourse = (string)$val('course_id'); ?>
        <?php foreach ($courses as $course): ?>
          <?php $cid = (string)($course['id'] ?? ''); ?>
          <option value="<?= $e($cid) ?>" <?= ($curCourse === $cid) ? 'selected' : '' ?>>
            <?= $e($course['course_name'] ?? ('#' . $cid)) ?>
            <?php if (!empty($course['start_date']) || !empty($course['end_date'])): ?>
              (<?= $e($course['start_date'] ?? '?') ?> → <?= $e($course['end_date'] ?? '?') ?>)
            <?php endif; ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="teacher_id">Giáo viên phụ trách</label>
      <select id="teacher_id" class="form-select form-select-sm" name="teacher_id">
        <option value="">-- Chọn giáo viên --</option>
        <?php $curTeacher = (string)$val('teacher_id'); ?>
        <?php foreach ($teachers as $teacher): ?>
          <?php $tid = (string)($teacher['id'] ?? ''); ?>
          <option value="<?= $e($tid) ?>" <?= ($curTeacher === $tid) ? 'selected' : '' ?>>
            <?= $e($teacher['full_name'] ?? ('#' . $tid)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-12">
      <label class="form-label small fw-semibold d-block">
        Thứ học trong tuần <span class="text-danger">*</span>
      </label>
      <div class="d-flex flex-wrap gap-3">
        <?php foreach ($daysMap as $dVal => $dLabel): ?>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="days_of_week[]"
                   id="edit_day_<?= (int)$dVal ?>" value="<?= (int)$dVal ?>"
                   <?= in_array((int)$dVal, $selectedDays, true) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="edit_day_<?= (int)$dVal ?>">
              <?= $e($dLabel) ?>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="start_time">
        Giờ bắt đầu <span class="text-danger">*</span>
      </label>
      <input id="start_time" type="time" class="form-control form-control-sm" name="start_time"
             required value="<?= $e($val('start_time')) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="end_time">
        Giờ kết thúc <span class="text-danger">*</span>
      </label>
      <input id="end_time" type="time" class="form-control form-control-sm" name="end_time"
             required value="<?= $e($val('end_time')) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="room">Phòng học</label>
      <input id="room" type="text" class="form-control form-control-sm" name="room"
             maxlength="50" placeholder="Ví dụ: P101" value="<?= $e($val('room')) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="target_students">
        Sĩ số cố định <span class="text-danger">*</span>
      </label>
      <input id="target_students" type="number" min="1" max="60" step="1"
             class="form-control form-control-sm" name="target_students" required
             value="<?= $e($val('target_students') !== '' ? $val('target_students') : 15) ?>">
      <div class="form-text small text-secondary">Đủ sĩ số mới dạy chính thức.</div>
    </div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary btn-sm">Cập nhật</button>
    <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=admin&amp;action=classes">Hủy</a>
  </div>
</form>