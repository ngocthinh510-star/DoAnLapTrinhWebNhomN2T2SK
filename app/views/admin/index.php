<?php
// --- PHẦN CỦA BẠN (HEAD) ---
/** @var array $stats */

$totalUsers = (int) ($stats['total_users'] ?? 0);
$totalCourses = (int) ($stats['total_courses'] ?? 0);
$totalClasses = (int) ($stats['total_classes'] ?? 0);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tổng quan</title>
    <style>
* {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
        }

        .dashboard-container {
            max-width: 1080px;
            margin: 0 auto;
        }

        .dashboard-header {
            margin-bottom: 24px;
        }

        .dashboard-title {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }

        .dashboard-subtitle {
            margin: 4px 0 0;
            font-size: 14px;
            color: #64748b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .stat-label {
            font-size: 14px;
            font-weight: 500;
            color: #64748b;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #2563eb;
            line-height: 1.2;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Trang quản trị</h1>
            <p class="dashboard-subtitle">Tổng quan dữ liệu hệ thống trung tâm tiếng Anh</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Tổng tài khoản</div>
                <div class="stat-value"><?= $totalUsers ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Tổng khóa học</div>
                <div class="stat-value"><?= $totalCourses ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Tổng lớp học</div>
                <div class="stat-value"><?= $totalClasses ?></div>
            </div>
        </div>

<!-- --- PHẦN BỔ SUNG TỪ BẢN CỦA TRÂN (origin/feat/admin) --- -->
        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
            <h3>Admin Dashboard (Test OK)</h3>
            <p><a href="index.php?controller=admin&action=users">Vào Quản lý Tài khoản</a></p>
            <pre><?php var_dump($stats ?? []); ?></pre>
        </div>
    </div>
</body>
</html>