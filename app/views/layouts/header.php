<?php
$base = defined('BASE_URL') ? BASE_URL : '';
$titleText = $pageTitle ?? 'Trang chủ';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8') ?> - Trung tâm Thủ Khoa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<!-- HEADER: dính trên cùng -->
<header class="sticky-top">
  <nav class="navbar navbar-dark app-navbar px-3">
    <span class="navbar-brand mb-0 h1">Thủ Khoa <span class="brand-accent">English Center</span></span>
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
</header>

<!-- Vùng thân trang: sidebar + main (đóng ở footer.php) -->
<div class="d-flex flex-grow-1">