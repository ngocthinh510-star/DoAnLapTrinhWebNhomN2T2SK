<?php
declare(strict_types=1);

$baseUrl   = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$error     = $error ?? null;
$username  = $username ?? '';
$flash     = (isset($flash) && is_array($flash)) ? $flash : (($_SESSION['flash'] ?? null) ?: null);
if (isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}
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
        .btn-toggle-password {
            border-color: #ced4da;
            color: #64748b;
            background-color: #ffffff;
        }
        .btn-toggle-password:hover,
        .btn-toggle-password:focus {
            color: #2563eb;
            background-color: #f8fafc;
            border-color: #93c5fd;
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

                <?php if (is_array($flash) && !empty($flash['message'])): ?>
                    <?php
                    $flashType = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
                        ? $flash['type']
                        : 'info';
                    ?>
                    <div class="alert alert-<?= htmlspecialchars((string) $flashType, ENT_QUOTES, 'UTF-8') ?> py-2 px-3 small" role="alert">
                        <?= htmlspecialchars((string) $flash['message'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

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

                    <div class="mb-3">
                        <label for="password" class="form-label fw-medium">Mật khẩu</label>
                        <div class="input-group">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Nhập mật khẩu"
                                   required>
                            <button type="button"
                                    class="btn btn-toggle-password btn-toggle-password-trigger"
                                    data-target="password"
                                    aria-label="Hiện hoặc ẩn mật khẩu"
                                    aria-pressed="false"
                                    title="Hiện/ẩn mật khẩu">
                                <svg class="icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="icon-eye-off d-none" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                        <div class="d-flex justify-content-start mt-1">
                            <a href="<?= htmlspecialchars($baseUrl . 'index.php?controller=auth&action=forgotPassword', ENT_QUOTES, 'UTF-8') ?>"
                               class="small text-decoration-none text-primary fw-medium">
                                Quên mật khẩu
                            </a>
                        </div>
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
<script>
document.querySelectorAll('.btn-toggle-password-trigger').forEach((btn) => {
    btn.addEventListener('click', () => {
        const targetId = btn.dataset.target;
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        btn.setAttribute('aria-pressed', showPassword ? 'true' : 'false');

        btn.querySelector('.icon-eye')?.classList.toggle('d-none', showPassword);
        btn.querySelector('.icon-eye-off')?.classList.toggle('d-none', !showPassword);
    });
});
</script>
</body>
</html>