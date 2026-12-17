<?php
declare(strict_types=1);

$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string)BASE_URL, '/') . '/' : '';
$csrfField = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');

$old = $old ?? [];
$errors = $errors ?? [];
$courses = $courses ?? [];
$teachers = $teachers ?? [];
$daysMap = $daysMap ?? [2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4', 5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'Chủ nhật'];
$selectedDays = array_map('intval', (array)($old['days_of_week'] ?? []));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h4 class="fw-bold m-0">Thêm lớp học</h4>
    <p class="text-secondary small mb-0">Tạo lớp học mới và phân công khóa học, giáo viên phụ trách, lịch học</p>
  </div>
  <a class="btn btn-outline-secondary btn-sm" href="<?= $e($baseUrl . 'index.php?controller=admin&action=classes') ?>">Quay lại</a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger" role="alert">
    <div class="fw-semibold mb-1">Vui lòng kiểm tra lại thông tin:</div>
    <ul class="mb-0">
      <?php foreach ($errors as $error): ?>
        <li><?= $e($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form class="card-clean p-3 p-md-4" method="post" action="<?= $e($baseUrl . 'index.php?controller=admin&action=storeClass') ?>" data-validate="true">
  <?= $csrfField ?>

  <div class="row g-3">
    <div class="col-md-12">
      <label class="form-label small fw-semibold" for="class_name">
        Tên lớp học <span class="text-danger">*</span>
      </label>
      <input id="class_name" class="form-control form-control-sm" name="class_name"
             required maxlength="50" placeholder="Ví dụ: Lớp A2 - Tối 2/4/6"
             value="<?= $e($old['class_name'] ?? '') ?>" data-label="Tên lớp học">
    </div>

    <div class="col-md-6">
      <label class="form-label small fw-semibold" for="course_id">Khóa học</label>
      <select id="course_id" class="form-select form-select-sm" name="course_id">
        <option value="">-- Chọn khóa học --</option>
        <?php foreach ($courses as $course): ?>
          <?php $cid = (string)($course['id'] ?? ''); ?>
          <option value="<?= $e($cid) ?>" <?= ((string)($old['course_id'] ?? '') === $cid) ? 'selected' : '' ?>>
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
        <?php foreach ($teachers as $teacher): ?>
          <?php $tid = (string)($teacher['id'] ?? ''); ?>
          <option value="<?= $e($tid) ?>" <?= ((string)($old['teacher_id'] ?? '') === $tid) ? 'selected' : '' ?>>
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
                   id="day_<?= (int)$dVal ?>" value="<?= (int)$dVal ?>"
                   <?= in_array((int)$dVal, $selectedDays, true) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="day_<?= (int)$dVal ?>">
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
             required value="<?= $e($old['start_time'] ?? '18:00') ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="end_time">
        Giờ kết thúc <span class="text-danger">*</span>
      </label>
      <input id="end_time" type="time" class="form-control form-control-sm" name="end_time"
             required value="<?= $e($old['end_time'] ?? '19:30') ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="room">Phòng học</label>
      <input id="room" type="text" class="form-control form-control-sm" name="room"
             maxlength="50" placeholder="Ví dụ: P101" value="<?= $e($old['room'] ?? '') ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="target_students">
        Sĩ số cố định <span class="text-danger">*</span>
      </label>
      <input id="target_students" type="number" min="1" max="60"
             class="form-control form-control-sm" name="target_students" required
             value="<?= $e($old['target_students'] ?? 15) ?>">
      <div class="form-text small text-secondary">Đủ sĩ số mới dạy chính thức.</div>
    </div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary btn-sm">Thêm mới</button>
    <a class="btn btn-outline-secondary btn-sm" href="<?= $e($baseUrl . 'index.php?controller=admin&action=classes') ?>">Hủy</a>
  </div>
</form>