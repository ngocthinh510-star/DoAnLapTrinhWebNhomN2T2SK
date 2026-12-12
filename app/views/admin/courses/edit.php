<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$old = $old ?? [];
// Ưu tiên dữ liệu vừa nhập (khi lỗi), nếu không thì lấy từ CSDL
$val = fn($key) => $old[$key] ?? $course[$key] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sửa khóa học | Anh ngữ Thủ Khoa</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="layout">
  <nav class="sidebar">
    <strong>THỦ KHOA ADMIN</strong>
    <a class="active" href="index.php?controller=admin&amp;action=courses">Khóa học</a>
  </nav>

  <main>
    <h1>Sửa khóa học</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert error" role="alert">
        <ul>
          <?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form class="form-card" method="post" action="index.php?controller=admin&amp;action=updateCourse">
      <?= $csrfField ?? '' ?>
      <input type="hidden" name="id" value="<?= $e($course['id'] ?? '') ?>">
      <label>Tên khóa học *
        <input name="course_name" required maxlength="100" value="<?= $e($val('course_name')) ?>">
      </label>
      <label>Ngày bắt đầu
        <input type="date" name="start_date" value="<?= $e($val('start_date')) ?>"
               onchange="this.form.end_date.min = this.value">
      </label>
      <label>Ngày kết thúc
        <input type="date" name="end_date" value="<?= $e($val('end_date')) ?>"
               min="<?= $e($val('start_date')) ?>">
      </label>
      <div class="actions">
        <a class="btn" href="index.php?controller=admin&amp;action=courses">Hủy</a>
        <button class="btn primary">Cập nhật</button>
      </div>
    </form>
  </main>
</div>
</body>
</html>