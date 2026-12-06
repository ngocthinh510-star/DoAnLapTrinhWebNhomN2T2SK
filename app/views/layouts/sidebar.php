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
?>
<aside class="bg-white border-end" style="width:240px; min-height:calc(100vh - 56px);">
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
<main class="flex-grow-1 p-4">
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-info">
      <?= htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>