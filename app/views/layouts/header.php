<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trung tâm tiếng Anh Thủ Khoa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand mb-0 h1">N2T2SK</span>
  <div class="d-flex align-items-center gap-3 text-white">
    <!-- Chừa chỗ cho chuông thông báo (tính năng dạy thay) -->
    <span id="notification-bell"></span>
    <span><?= htmlspecialchars($_SESSION['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
    <form method="POST" action="<?= $base ?>index.php?controller=auth&action=logout" class="m-0">
      <input type="hidden" name="csrf_token"
             value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      <button type="submit" class="btn btn-outline-light btn-sm">Đăng xuất</button>
    </form>
  </div>
</nav>
<div class="d-flex">