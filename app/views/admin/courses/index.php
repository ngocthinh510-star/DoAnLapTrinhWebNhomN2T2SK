<?php
// --- PHẦN CỦA BẠN (HEAD) ---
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

<!-- --- PHẦN BỔ SUNG TỪ BẢN CỦA TRÂN (origin/feat/admin) --- -->
<?php
$baseUrl_tran = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField_tran = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');

$courses_tran    = $courses ?? [];
$total_tran      = (int) ($total ?? count($courses_tran));
$page_tran       = max(1, (int) ($page ?? 1));
$totalPages_tran = max(1, (int) ($totalPages ?? 1));
$keyword_tran    = (string) ($keyword ?? '');
?>

<div class="mt-4 pt-4 border-top">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h5 class="fw-bold mb-1">Quản lý khóa học (bản của Trân)</h5>
      <p class="text-secondary small mb-0">Danh sách các khóa đào tạo tiếng Anh tại trung tâm (Tổng: <strong><?= $total_tran ?></strong> khóa học)</p>
    </div>
    <a href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=createCourse') ?>" class="btn btn-primary">
      + Thêm khóa học mới
    </a>
  </div>

  <?php if (!empty($flash) && is_array($flash)): ?>
    <?php
    $flashType_tran = (($flash['type'] ?? 'info') === 'error') ? 'danger' : (string) ($flash['type'] ?? 'info');
    ?>
    <div class="alert alert-<?= $e($flashType_tran) ?> alert-dismissible fade show" role="alert">
      <?= $e($flash['message'] ?? '') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
  <?php endif; ?>

  <div class="card-clean p-3 p-lg-4 mb-4">
    <form method="GET" action="<?= $e($baseUrl_tran . 'index.php') ?>" class="row g-2 align-items-center">
      <input type="hidden" name="controller" value="admin">
      <input type="hidden" name="action" value="courses">

      <div class="col-md-8 col-lg-6">
        <input type="text"
               name="keyword"
               class="form-control"
               placeholder="Tìm theo tên khóa học..."
               value="<?= $e($keyword_tran) ?>">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Tìm kiếm</button>
      </div>
      <?php if ($keyword_tran !== ''): ?>
        <div class="col-auto">
          <a href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=courses') ?>" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
      <?php endif; ?>
    </form>
  </div>

  <div class="card-clean p-3 p-lg-4">
    <?php if (empty($courses_tran)): ?>
      <div class="text-center py-5 text-secondary">
        <p class="fw-semibold mb-1">Không tìm thấy khóa học nào.</p>
        <p class="small mb-0">Bấm nút <strong>+ Thêm khóa học mới</strong> ở góc trên để tạo khóa học đầu tiên.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width: 70px;" class="text-center">ID</th>
              <th>Tên khóa học</th>
              <th style="width: 160px;">Ngày bắt đầu</th>
              <th style="width: 160px;">Ngày kết thúc</th>
              <th class="text-end" style="width: 180px;">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($courses_tran as $row): ?>
              <?php $id_tran = (int) ($row['id'] ?? 0); ?>
              <tr>
                <td class="text-center text-secondary">#<?= $id_tran ?></td>
                <td class="fw-semibold text-primary"><?= $e($row['course_name'] ?? '') ?></td>
                <td><?= !empty($row['start_date']) ? $e($row['start_date']) : '<span class="text-secondary small">Chưa đặt</span>' ?></td>
                <td><?= !empty($row['end_date']) ? $e($row['end_date']) : '<span class="text-secondary small">Chưa đặt</span>' ?></td>
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <a href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=editCourse&id=' . $id_tran) ?>"
                       class="btn btn-sm btn-outline-primary">
                      Sửa
                    </a>
                    <form method="POST"
                          action="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=deleteCourse') ?>"
                          class="d-inline m-0"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa khóa học &quot;<?= $e($row['course_name'] ?? '') ?>&quot; không?');">
                      <?= $csrfField_tran ?>
                      <input type="hidden" name="id" value="<?= $id_tran ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($totalPages_tran > 1): ?>
        <nav aria-label="Phân trang khóa học" class="mt-4">
          <ul class="pagination pagination-sm justify-content-end mb-0">
            <li class="page-item <?= ($page_tran <= 1) ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=courses&keyword=' . urlencode($keyword_tran) . '&page=' . ($page_tran - 1)) ?>">Trước</a>
            </li>
            <?php for ($p = 1; $p <= $totalPages_tran; $p++): ?>
              <li class="page-item <?= ($p === $page_tran) ? 'active' : '' ?>">
                <a class="page-link" href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=courses&keyword=' . urlencode($keyword_tran) . '&page=' . $p) ?>"><?= $p ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?= ($page_tran >= $totalPages_tran) ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= $e($baseUrl_tran . 'index.php?controller=admin&action=courses&keyword=' . urlencode($keyword_tran) . '&page=' . ($page_tran + 1)) ?>">Sau</a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>