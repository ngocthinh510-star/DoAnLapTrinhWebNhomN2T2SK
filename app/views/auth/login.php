<?php
declare(strict_types=1);

$baseUrl   = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$error     = $error ?? null;
$username  = $username ?? '';
$csrfField = class_exists('CsrfMiddleware') && method_exists('CsrfMiddleware', 'field')
    ? CsrfMiddleware::field()
    : '<input type="hidden" name="csrf_token" value="' . htmlspecialchars((string) ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8') . '">';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Trung tâm tiếng Anh Thủ Khoa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.06);
        }
        .brand-badge {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            display: inline-block;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
            <div class="card login-card p-4">
                <div class="text-center mb-4">
                    <span class="brand-badge mb-2">TRUNG TÂM TIẾNG ANH THỦ KHOA</span>
                    <h1 class="h4 fw-bold mb-1">Đăng nhập hệ thống</h1>
                    <p class="text-secondary small mb-0">Vui lòng nhập tài khoản được cấp để tiếp tục</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 px-3 small" role="alert">
                        <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= htmlspecialchars($baseUrl . 'index.php?controller=auth&action=login', ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
                    <?= $csrfField ?>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-medium">Tên đăng nhập</label>
                        <input type="text"
                               id="username"
                               name="username"
                               class="form-control"
                               value="<?= htmlspecialchars((string) $username, ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="Nhập tên đăng nhập"
                               required
                               autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-medium">Mật khẩu</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Nhập mật khẩu"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        Đăng nhập
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>