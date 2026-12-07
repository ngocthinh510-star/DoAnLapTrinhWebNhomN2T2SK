<?php
$base = defined('BASE_URL') ? BASE_URL : '';
$role = $_SESSION['role'] ?? '';
$menus = [
  'admin'   => [['Tài khoản', 'admin', 'users'],
                ['Khóa học', 'admin', 'courses'],
                ['Lớp học', 'admin', 'classes']],
  'teacher' => [['Lịch dạy', 'teacher', 'schedule'],
                ['Điểm danh', 'teacher', 'attendance'],
                ['Nhập điểm', 'teacher', 'scores']],
  'student' => [['Thời khóa biểu', 'student', 'schedule'],
                ['Bảng điểm', 'student', 'scores'],
                ['Học phí', 'student', 'tuitions']],
  'parent'  => [['Con của tôi', 'parent', 'index'],
                ['Chuyên cần', 'parent', 'attendance'],
                ['Điểm số', 'parent', 'scores'],
                ['Học phí', 'parent', 'tuitions']],
];
$currentController = $_GET['controller'] ?? '';
$currentAction = $_GET['action'] ?? '';

// Banner quảng cáo: sửa nội dung ở đây
$showBanner = $showBanner ?? true;
$firstMenu = $menus[$role][0] ?? null;
$layoutBanners = [
  ['class' => 'banner-1',
   'title' => 'Chào mừng đến với Trung tâm tiếng Anh Thủ Khoa',
   'text'  => 'Theo dõi lịch học, điểm số và chuyên cần ngay trên hệ thống.',
   'cta'   => true],
  ['class' => 'banner-2',
   'title' => 'Thông báo từ trung tâm',
   'text'  => 'Các thông báo và lịch thay đổi sẽ được cập nhật tại đây.',
   'cta'   => false],
  ['class' => 'banner-3',
   'title' => 'Học mỗi ngày, tiến bộ mỗi ngày',
   'text'  => 'Khu vực dành cho nội dung quảng cáo, sự kiện của trung tâm.',
   'cta'   => false],
];
?>
<!-- SIDEBAR -->
<aside class="app-sidebar bg-white border-end">
  <ul class="nav flex-column p-2">
    <?php foreach ($menus[$role] ?? [] as [$label, $ctrl, $act]): ?>
      <?php $active = ($currentController === $ctrl && $currentAction === $act) ? 'active' : ''; ?>
      <li class="nav-item">
        <a class="nav-link <?= $active ?>"
           href="<?= $base ?>index.php?controller=<?= $ctrl ?>&action=<?= $act ?>">
          <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</aside>

<!-- MAIN: chức năng chính (đóng ở footer.php) -->
<main class="app-main flex-grow-1 p-4">

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info">
      <?= htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>

  <?php if ($showBanner): ?>
  <!-- BANNER: slider quảng cáo -->
  <div id="appBanner" class="carousel slide app-banner mb-4" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <?php foreach ($layoutBanners as $i => $b): ?>
        <button type="button" data-bs-target="#appBanner" data-bs-slide-to="<?= $i ?>"
                class="<?= $i === 0 ? 'active' : '' ?>"></button>
      <?php endforeach; ?>
    </div>
    <div class="carousel-inner">
      <?php foreach ($layoutBanners as $i => $b): ?>
        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
          <div class="banner-slide <?= htmlspecialchars($b['class'], ENT_QUOTES, 'UTF-8') ?>">
            <h3 class="mb-2"><?= htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="mb-3"><?= htmlspecialchars($b['text'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php if ($b['cta'] && $firstMenu): ?>
              <div>
                <a class="btn btn-warning fw-semibold"
                   href="<?= $base ?>index.php?controller=<?= $firstMenu[1] ?>&action=<?= $firstMenu[2] ?>">
                  Xem <?= htmlspecialchars(mb_strtolower($firstMenu[0], 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#appBanner" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#appBanner" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
  <?php endif; ?>

  <?php if (!empty($pageTitle)): ?>
    <h4 class="mb-3"><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h4>
  <?php endif; ?>