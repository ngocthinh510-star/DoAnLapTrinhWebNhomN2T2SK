<?php
/** @var array $stats */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - Tổng quan</title>
</head>
<body>
    <h1>Trang quản trị</h1>
    <ul>
        <li>Tổng tài khoản: <?= (int) $stats['total_users'] ?></li>
        <li>Tổng khóa học: <?= (int) $stats['total_courses'] ?></li>
        <li>Tổng lớp học: <?= (int) $stats['total_classes'] ?></li>
    </ul>
    <p><a href="index.php?controller=admin&action=users">Quản lý tài khoản</a></p>
</body>
</html>