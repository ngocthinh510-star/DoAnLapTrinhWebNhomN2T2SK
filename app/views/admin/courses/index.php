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
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quản lý khóa học | Anh ngữ Thủ Khoa</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="layout">
  <nav class="sidebar">
    <strong>THỦ KHOA ADMIN</strong>
    <a class="active" href="index.php?controller=admin&amp;action=courses">Khóa học</a>
  </nav>

  <main>
    <div class="page-head">
      <h1>Quản lý khóa học</h1>
      <a class="btn primary" href="index.php?controller=admin&amp;action=createCourse">+ Thêm khóa học</a>
    </div>

    <?php if (!empty($flash['success'])): ?>
      <div class="alert success" role="status"><?= $e($flash['success']) ?></div>
    <?php endif; ?>
    <?php if (!empty($flash['error'])): ?>
      <div class="alert error" role="alert"><?= $e($flash['error']) ?></div>
    <?php endif; ?>

    <form class="toolbar" method="get" action="index.php">
      <input type="hidden" name="controller" value="admin">
      <input type="hidden" name="action" value="courses">
      <input type="search" name="keyword" value="<?= $e($keyword) ?>" placeholder="Tìm theo tên khóa học" aria-label="Tìm khóa học">
      <button class="btn primary">Tìm kiếm</button>
      <?php if ($keyword !== ''): ?>
        <a class="btn" href="index.php?controller=admin&amp;action=courses">Xóa lọc</a>
      <?php endif; ?>
    </form>

    <p>Tổng số: <strong><?= (int)($total ?? 0) ?></strong> khóa học</p>

    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Mã</th><th>Tên khóa học</th><th>Ngày bắt đầu</th><th>Ngày kết thúc</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td><?= $e($c['id']) ?></td>
            <td><?= $e($c['course_name']) ?></td>
            <td><?= $e($date($c['start_date'])) ?></td>
            <td><?= $e($date($c['end_date'])) ?></td>
            <td>
              <a class="btn" href="index.php?controller=admin&amp;action=editCourse&amp;id=<?= urlencode($c['id']) ?>">Sửa</a>
              <form class="inline" method="post" action="index.php?controller=admin&amp;action=deleteCourse"
                    data-name="<?= $e($c['course_name']) ?>"
                    onsubmit="return confirm('Xóa khóa học: ' + this.dataset.name + '?')">
                <?= $csrfField ?? '' ?>
                <input type="hidden" name="id" value="<?= $e($c['id']) ?>">
                <button class="btn danger">Xóa</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php if (!$courses): ?>
        <p class="empty">Không có khóa học nào.</p>
      <?php endif; ?>
    </div>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination" aria-label="Phân trang">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a class="btn <?= $p === $page ? 'primary' : '' ?>" href="<?= $e($pageUrl($p)) ?>"><?= $p ?></a>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  </main>
</div>
</body>
</html>