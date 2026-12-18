<?php
declare(strict_types=1);

$e         = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$flash     = isset($flash) && is_array($flash) ? $flash : null;
$token     = (string) ($token ?? '');
$resetRow  = isset($resetRow) && is_array($resetRow) ? $resetRow : null;
$csrfField = (string) ($csrfField ?? '');
if ($csrfField === '') {
    $csrfToken = (string) ($_SESSION['csrf_token'] ?? '');
    $csrfField = '<input type="hidden" name="csrf_token" value="' . $e($csrfToken) . '">';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - Trung tâm tiếng Anh Thủ Khoa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
            color: #1e293b;
        }
        .auth-card {
            max-width: 500px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
        }
        .pw-toggle-btn {
            border-color: #dee2e6;
            background-color: #fff;
            color: #495057;
        }
        .pw-rules {
            list-style: none;
            padding-left: 0;
            margin: 0.5rem 0 0;
            font-size: 0.85rem;
        }
        .pw-rules li {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            color: #6c757d;
            margin-bottom: 0.2rem;
        }
        .pw-rules li.is-valid {
            color: #198754;
            font-weight: 500;
        }
        .pw-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #adb5bd;
            flex-shrink: 0;
        }
        .pw-rules li.is-valid .pw-dot {
            background-color: #198754;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card auth-card w-100 shadow-sm">
        <div class="card-body p-4 p-sm-5">
            <div class="mb-4">
                <div class="fw-bold text-primary small text-uppercase mb-1">THỦ KHOA | Trung tâm tiếng Anh</div>
                <h4 class="fw-bold mb-1">Đặt lại mật khẩu</h4>
                <?php if ($resetRow !== null): ?>
                    <p class="text-secondary small mb-0">
                        Tài khoản: <strong><?= $e($resetRow['username'] ?? '') ?></strong>
                    </p>
                <?php endif; ?>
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

            <div class="alert alert-danger d-none small" id="resetClientError" role="alert"></div>

            <?php if ($resetRow === null): ?>
                <div class="alert alert-danger small" role="alert">
                    Liên kết đặt lại mật khẩu không hợp lệ hoặc đã được sử dụng.
                </div>
                <div class="d-grid">
                    <a href="index.php?controller=auth&action=forgotPassword" class="btn btn-primary">Yêu cầu liên kết mới</a>
                </div>
            <?php else: ?>
                <form id="resetPasswordForm" method="post" action="index.php?controller=auth&action=resetPassword&token=<?= urlencode($token) ?>" autocomplete="off" novalidate>
                    <?= $csrfField ?>
                    <input type="hidden" name="token" value="<?= $e($token) ?>">

                    <div class="mb-3">
                        <label for="new_password" class="form-label fw-medium">Mật khẩu mới</label>
                        <div class="input-group">
                            <input
                                type="password"
                                class="form-control"
                                id="new_password"
                                name="new_password"
                                minlength="8"
                                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}"
                                required
                            >
                            <button type="button" class="btn pw-toggle-btn" data-target="new_password" aria-label="Hiện hoặc ẩn mật khẩu mới">
                                <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="icon-eye-off d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-5.94"></path>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                        <ul class="pw-rules" id="resetPwRules">
                            <li data-rule="length"><span class="pw-dot"></span>Ít nhất 8 ký tự</li>
                            <li data-rule="upper"><span class="pw-dot"></span>Có ít nhất 1 chữ hoa (A-Z)</li>
                            <li data-rule="lower"><span class="pw-dot"></span>Có ít nhất 1 chữ thường (a-z)</li>
                            <li data-rule="digit"><span class="pw-dot"></span>Có ít nhất 1 chữ số (0-9)</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <label for="confirm_password" class="form-label fw-medium">Xác nhận mật khẩu mới</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" required>
                            <button type="button" class="btn pw-toggle-btn" data-target="confirm_password" aria-label="Hiện hoặc ẩn xác nhận mật khẩu">
                                <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="icon-eye-off d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-5.94"></path>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                        <div class="form-text d-none" id="resetMatchFeedback"></div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Xác nhận đặt lại mật khẩu</button>
                        <a href="index.php?controller=auth&action=login" class="btn btn-light border">Quay lại đăng nhập</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
    (function () {
        const form = document.getElementById('resetPasswordForm');
        if (!form) return;

        const newInput = document.getElementById('new_password');
        const confirmInput = document.getElementById('confirm_password');
        const errorBox = document.getElementById('resetClientError');
        const matchFeedback = document.getElementById('resetMatchFeedback');

        document.querySelectorAll('.pw-toggle-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-target');
                const input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';

                const eyeOpen = btn.querySelector('.icon-eye');
                const eyeOff = btn.querySelector('.icon-eye-off');
                if (eyeOpen && eyeOff) {
                    eyeOpen.classList.toggle('d-none', isHidden);
                    eyeOff.classList.toggle('d-none', !isHidden);
                }
            });
        });

        function evaluateRules() {
            const val = newInput.value;
            const checks = {
                length: val.length >= 8,
                upper: /[A-Z]/.test(val),
                lower: /[a-z]/.test(val),
                digit: /\d/.test(val),
            };

            Object.entries(checks).forEach(([key, ok]) => {
                const li = document.querySelector('#resetPwRules li[data-rule="' + key + '"]');
                if (li) li.classList.toggle('is-valid', ok);
            });

            const confirmVal = confirmInput.value;
            if (confirmVal.length === 0) {
                matchFeedback.classList.add('d-none');
                confirmInput.classList.remove('is-invalid', 'is-valid');
            } else if (val === confirmVal) {
                matchFeedback.textContent = 'Mật khẩu xác nhận khớp.';
                matchFeedback.className = 'form-text text-success';
                confirmInput.classList.remove('is-invalid');
                confirmInput.classList.add('is-valid');
            } else {
                matchFeedback.textContent = 'Mật khẩu xác nhận chưa khớp.';
                matchFeedback.className = 'form-text text-danger';
                confirmInput.classList.remove('is-valid');
                confirmInput.classList.add('is-invalid');
            }
            return checks;
        }

        [newInput, confirmInput].forEach((el) => {
            el.addEventListener('input', () => {
                evaluateRules();
                errorBox.classList.add('d-none');
            });
        });

        form.addEventListener('submit', (e) => {
            const checks = evaluateRules();
            let msg = '';
            if (!checks.length || !checks.upper || !checks.lower || !checks.digit) {
                msg = 'Mật khẩu mới cần tối thiểu 8 ký tự, gồm chữ hoa, chữ thường và chữ số.';
            } else if (newInput.value !== confirmInput.value) {
                msg = 'Mật khẩu xác nhận không khớp.';
            }
            if (msg !== '') {
                e.preventDefault();
                errorBox.textContent = msg;
                errorBox.classList.remove('d-none');
            }
        });
    })();
    </script>
</body>
</html>