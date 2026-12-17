<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');

$classes    = $classes ?? [];
$courses    = $courses ?? [];
$teachers   = $teachers ?? [];
$keyword    = (string)($keyword ?? '');
$courseId   = (int)($courseId ?? 0);
$teacherId  = (int)($teacherId ?? 0);
$status     = (string)($status ?? '');
$page       = (int)($page ?? 1);
$totalPages = (int)($totalPages ?? 1);
$total      = (int)($total ?? 0);

$sessionFlash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);

$flashData  = is_array($flash ?? null) && !empty($flash) ? $flash : $sessionFlash;
$successMsg = $flashData['success'] ?? (($flashData['type'] ?? '') === 'success' ? ($flashData['message'] ?? '') : '');
$errorMsg   = $flashData['error'] ?? ($flashData['danger'] ?? (in_array($flashData['type'] ?? '', ['error', 'danger'], true) ? ($flashData['message'] ?? '') : ''));

$pageUrl = fn($p) => 'index.php?' . http_build_query([
    'controller' => 'admin',
    'action'     => 'classes',
    'keyword'    => $keyword,
    'course_id'  => $courseId > 0 ? $courseId : null,
    'teacher_id' => $teacherId > 0 ? $teacherId : null,
    'status'     => $status !== '' ? $status : null,
    'page'       => $p,
]);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold m-0">Quản lý lớp học</h4>
  <a class="btn btn-primary btn-sm" href="index.php?controller=admin&amp;action=createClass">+ Thêm lớp học</a>
</div>

<?php if ($successMsg !== ''): ?>
  <div class="alert alert-success" role="status"><?= $e($successMsg) ?></div>
<?php endif; ?>
<?php if ($errorMsg !== ''): ?>
  <div class="alert alert-danger" role="alert"><?= $e($errorMsg) ?></div>
<?php endif; ?>

<form class="card-clean p-3 mb-3" method="get" action="index.php">
  <input type="hidden" name="controller" value="admin">
  <input type="hidden" name="action" value="classes">

  <div class="row g-2 align-items-center">
    <div class="col-md-3">
      <input class="form-control form-control-sm" type="search" name="keyword"
             value="<?= $e($keyword) ?>" placeholder="Tìm theo tên lớp học" aria-label="Tìm lớp học">
    </div>

    <div class="col-md-3">
      <select class="form-select form-select-sm" name="course_id" aria-label="Lọc theo khóa học">
        <option value="">-- Tất cả khóa học --</option>
        <?php foreach ($courses as $course): ?>
          <?php $cid = (int)($course['id'] ?? 0); ?>
          <option value="<?= $cid ?>" <?= $courseId === $cid ? 'selected' : '' ?>>
            <?= $e($course['course_name'] ?? ('#' . $cid)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-2">
      <select class="form-select form-select-sm" name="teacher_id" aria-label="Lọc theo giáo viên">
        <option value="">-- Tất cả giáo viên --</option>
        <?php foreach ($teachers as $teacher): ?>
          <?php $tid = (int)($teacher['id'] ?? 0); ?>
          <option value="<?= $tid ?>" <?= $teacherId === $tid ? 'selected' : '' ?>>
            <?= $e($teacher['full_name'] ?? ('#' . $tid)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-2">
      <select class="form-select form-select-sm" name="status" aria-label="Lọc theo trạng thái">
        <option value="">-- Tất cả trạng thái --</option>
        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Chưa hoạt động</option>
      </select>
    </div>

    <div class="col-md-2 d-flex gap-2">
      <button type="submit" class="btn btn-primary btn-sm flex-fill">Tìm</button>
      <?php if ($keyword !== '' || $courseId > 0 || $teacherId > 0 || $status !== ''): ?>
        <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=admin&amp;action=classes">Xóa lọc</a>
      <?php endif; ?>
    </div>
  </div>
</form>

<p class="text-secondary small mb-2">Tổng số: <strong><?= $total ?></strong> lớp học</p>

<div class="card-clean p-0 table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>Mã</th>
        <th>Tên lớp học</th>
        <th>Khóa học</th>
        <th>Giáo viên</th>
        <th>Sĩ số</th>
        <th>Trạng thái</th>
        <th class="text-end">Thao tác</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($classes as $row): ?>
      <?php
      $rowId        = (string)($row['id'] ?? '');
      $currentCount = (int)($row['total_students'] ?? 0);
      $targetCount  = (int)($row['target_students'] ?? 15);
      $isEnough     = ($targetCount > 0 && $currentCount >= $targetCount);
      ?>
      <tr>
        <td><?= $e($rowId) ?></td>
        <td class="fw-semibold"><?= $e($row['class_name'] ?? '') ?></td>
        <td><?= $e($row['course_name'] ?? '—') ?></td>
        <td><?= $e($row['teacher_name'] ?? '—') ?></td>
        <td>
          <span class="fw-semibold"><?= $currentCount ?>/<?= $targetCount ?></span>
        </td>
        <td>
          <?php if ($isEnough): ?>
            <span class="badge text-bg-success">Đang hoạt động</span>
          <?php else: ?>
            <span class="badge text-bg-secondary">Chưa hoạt động</span>
          <?php endif; ?>
        </td>
        <td class="text-end">
          <a class="btn btn-outline-primary btn-sm"
             href="index.php?controller=admin&amp;action=editClass&amp;id=<?= urlencode($rowId) ?>">Sửa</a>
          <form class="d-inline" method="post" action="index.php?controller=admin&amp;action=deleteClass"
                data-name="<?= $e($row['class_name'] ?? '') ?>"
                onsubmit="return confirm('Xóa lớp học: ' + this.dataset.name + '?')">
            <?= $csrfField ?? '' ?>
            <input type="hidden" name="id" value="<?= $e($rowId) ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <?php if (!$classes): ?>
    <p class="text-center text-secondary py-4 mb-0">Không có lớp học nào.</p>
  <?php endif; ?>
</div>

<?php if ($totalPages > 1): ?>
  <nav class="mt-3 d-flex gap-1" aria-label="Phân trang">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <a class="btn btn-sm <?= $p === $page ? 'btn-primary' : 'btn-outline-secondary' ?>"
         href="<?= $e($pageUrl($p)) ?>"><?= $p ?></a>
    <?php endfor; ?>
  </nav>
<?php endif; ?>