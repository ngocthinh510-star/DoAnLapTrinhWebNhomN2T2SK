<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$date = fn($v) => empty($v) ? '—' : date('d/m/Y', strtotime($v));

$courses    = $courses ?? [];
$keyword    = $keyword ?? '';
$page       = (int)($page ?? 1);
$totalPages = (int)($totalPages ?? 1);

$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);

$pageUrl = fn($p) => 'index.php?' . http_build_query([
    'controller' => 'admin', 'action' => 'courses',
    'keyword' => $keyword, 'page' => $p,
]);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold m-0">Quản lý khóa học</h4>
  <a class="btn btn-primary btn-sm" href="index.php?controller=admin&amp;action=createCourse">+ Thêm khóa học</a>
</div>

<?php if (!empty($flash['success'])): ?>
  <div class="alert alert-success" role="status"><?= $e($flash['success']) ?></div>
<?php endif; ?>
<?php if (!empty($flash['error'])): ?>
  <div class="alert alert-danger" role="alert"><?= $e($flash['error']) ?></div>
<?php endif; ?>

<form class="card-clean p-3 mb-3" method="get" action="index.php">
  <input type="hidden" name="controller" value="admin">
  <input type="hidden" name="action" value="courses">

  <div class="row g-2 align-items-center">
    <div class="col-md-8">
      <input class="form-control form-control-sm" type="search" name="keyword"
             value="<?= $e($keyword) ?>" placeholder="Tìm theo tên khóa học" aria-label="Tìm khóa học">
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary btn-sm flex-fill">Tìm kiếm</button>
      <?php if ($keyword !== ''): ?>
        <a class="btn btn-outline-secondary btn-sm flex-fill" href="index.php?controller=admin&amp;action=courses">Xóa lọc</a>
      <?php endif; ?>
    </div>
  </div>
</form>

<p class="text-secondary small mb-2">Tổng số: <strong><?= (int)($total ?? 0) ?></strong> khóa học</p>

<div class="card-clean p-0 table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>Mã</th>
        <th>Tên khóa học</th>
        <th>Ngày bắt đầu</th>
        <th>Ngày kết thúc</th>
        <th class="text-end">Thao tác</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($courses as $c): ?>
      <tr>
        <td><?= $e($c['id']) ?></td>
        <td class="fw-semibold"><?= $e($c['course_name']) ?></td>
        <td><?= $e($date($c['start_date'])) ?></td>
        <td><?= $e($date($c['end_date'])) ?></td>
        <td class="text-end">
          <a class="btn btn-outline-primary btn-sm"
             href="index.php?controller=admin&amp;action=editCourse&amp;id=<?= urlencode((string)$c['id']) ?>">Sửa</a>
          <form class="d-inline" method="post" action="index.php?controller=admin&amp;action=deleteCourse"
                data-name="<?= $e($c['course_name']) ?>"
                onsubmit="return confirm('Xóa khóa học: ' + this.dataset.name + '?')">
            <?= $csrfField ?? '' ?>
            <input type="hidden" name="id" value="<?= $e($c['id']) ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <?php if (!$courses): ?>
    <p class="text-center text-secondary py-4 mb-0">Không có khóa học nào.</p>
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