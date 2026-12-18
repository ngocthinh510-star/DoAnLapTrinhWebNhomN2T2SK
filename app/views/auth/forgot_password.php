<?php
declare(strict_types=1);

$e       = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$flash   = isset($flash) && is_array($flash) ? $flash : null;
$notice  = isset($notice) && is_array($notice) ? $notice : null;

$noticeTitle = (string) ($notice['title'] ?? 'Yêu cầu đặt lại mật khẩu');
$noticeBody  = (string) ($notice['body'] ?? 'Vui lòng đến trực tiếp trung tâm tiếng Anh Thủ Khoa để được hỗ trợ cấp lại mật khẩu.');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Trung tâm tiếng Anh Thủ Khoa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
            color: #1e293b;
        }
        .auth-card {
            max-width: 480px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card auth-card w-100 shadow-sm">
        <div class="card-body p-4 p-sm-5">
            <div class="mb-4">
                <div class="fw-bold text-primary small text-uppercase mb-1">THỦ KHOA | Trung tâm tiếng Anh</div>
                <h4 class="fw-bold mb-1">Quên mật khẩu</h4>
            </div>

            <?php if ($flash !== null): ?>
                <?php
                $type = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
                    ? $flash['type']
                    : 'info';
                ?>
                <div class="alert alert-<?= $e($type) ?> small" role="alert">
                    <?= $e($flash['message'] ?? '') ?>
                </div>
            <?php endif; ?>

            <div class="alert alert-success border-success-subtle mb-3" role="alert">
                <div class="fw-semibold mb-1"><?= $e($noticeTitle) ?></div>
                <div class="small mb-0"><?= $e($noticeBody) ?></div>
            </div>

            <p class="text-secondary small mb-4">
                Lưu ý: Tài khoản Quản trị viên không áp dụng hỗ trợ qua mục này; các tài khoản khác vui lòng lên trực tiếp trung tâm để được cấp lại mật khẩu.
            </p>

            <div class="d-grid">
                <a href="<?= $e($baseUrl . 'index.php?controller=auth&action=login') ?>" class="btn btn-primary">
                    Quay lại đăng nhập
                </a>
            </div>
        </div>
    </div>
</body>
</html>