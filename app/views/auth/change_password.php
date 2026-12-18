<?php
declare(strict_types=1);

$e         = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$flash     = isset($flash) && is_array($flash) ? $flash : null;
$csrfField = (string) ($csrfField ?? '');
if ($csrfField === '') {
    $csrfToken = (string) ($csrfToken ?? ($_SESSION['csrf_token'] ?? ''));
    $csrfField = '<input type="hidden" name="csrf_token" value="' . $e($csrfToken) . '">';
}
?>

<style>
    .pw-toggle-btn {
        border-color: #dee2e6;
        background-color: #fff;
        color: #495057;
    }
    .pw-toggle-btn:hover,
    .pw-toggle-btn:focus {
        background-color: #f8f9fa;
        color: #0d6efd;
        border-color: #dee2e6;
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

<div class="container py-4" style="max-width: 560px;">
    <div class="mb-3">
        <h4 class="fw-bold mb-1">Cập nhật mật khẩu</h4>
        <p class="text-secondary small mb-0">
            Đổi mật khẩu tài khoản được áp dụng ngay, không cần chờ quản trị viên duyệt.
        </p>
    </div>

    <?php if ($flash !== null): ?>
        <?php
        $type = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
            ? $flash['type']
            : 'info';
        ?>
        <div class="alert alert-<?= $e($type) ?> alert-dismissible fade show shadow-sm" role="alert">
            <?= $e($flash['message'] ?? '') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>

    <div class="alert alert-danger d-none" id="pwClientError" role="alert"></div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form id="changePasswordForm" method="post" action="index.php?controller=auth&action=changePassword" autocomplete="off" novalidate>
                <?= $csrfField ?>

                <div class="mb-3">
                    <label for="current_password" class="form-label fw-medium">Mật khẩu hiện tại</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                        <button type="button" class="btn pw-toggle-btn" data-target="current_password" aria-label="Hiện hoặc ẩn mật khẩu hiện tại" title="Hiện/ẩn mật khẩu">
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
                </div>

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
                        <button type="button" class="btn pw-toggle-btn" data-target="new_password" aria-label="Hiện hoặc ẩn mật khẩu mới" title="Hiện/ẩn mật khẩu">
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
                    <ul class="pw-rules" id="pwRules">
                        <li data-rule="length"><span class="pw-dot"></span>Ít nhất 8 ký tự</li>
                        <li data-rule="upper"><span class="pw-dot"></span>Có ít nhất 1 chữ hoa (A-Z)</li>
                        <li data-rule="lower"><span class="pw-dot"></span>Có ít nhất 1 chữ thường (a-z)</li>
                        <li data-rule="digit"><span class="pw-dot"></span>Có ít nhất 1 chữ số (0-9)</li>
                        <li data-rule="diff"><span class="pw-dot"></span>Khác mật khẩu hiện tại</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="form-label fw-medium">Xác nhận mật khẩu mới</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" required>
                        <button type="button" class="btn pw-toggle-btn" data-target="confirm_password" aria-label="Hiện hoặc ẩn xác nhận mật khẩu" title="Hiện/ẩn mật khẩu">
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
                    <div class="form-text d-none" id="matchFeedback"></div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border">Quay lại</a>
                    <button type="submit" class="btn btn-primary px-4">Lưu mật khẩu mới</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('changePasswordForm');
    const currentInput = document.getElementById('current_password');
    const newInput = document.getElementById('new_password');
    const confirmInput = document.getElementById('confirm_password');
    const errorBox = document.getElementById('pwClientError');
    const matchFeedback = document.getElementById('matchFeedback');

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
        const cur = currentInput.value;
        const val = newInput.value;

        const checks = {
            length: val.length >= 8,
            upper: /[A-Z]/.test(val),
            lower: /[a-z]/.test(val),
            digit: /\d/.test(val),
            diff: val.length > 0 && val !== cur,
        };

        Object.entries(checks).forEach(([key, ok]) => {
            const li = document.querySelector('#pwRules li[data-rule="' + key + '"]');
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

    [currentInput, newInput, confirmInput].forEach((el) => {
        el.addEventListener('input', () => {
            evaluateRules();
            errorBox.classList.add('d-none');
        });
    });

    form.addEventListener('submit', (e) => {
        const cur = currentInput.value;
        const val = newInput.value;
        const confirmVal = confirmInput.value;
        const checks = evaluateRules();

        let message = '';
        if (!cur) {
            message = 'Vui lòng nhập mật khẩu hiện tại.';
        } else if (!checks.length || !checks.upper || !checks.lower || !checks.digit) {
            message = 'Mật khẩu mới cần tối thiểu 8 ký tự, gồm chữ hoa, chữ thường và chữ số.';
        } else if (val === cur) {
            message = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
        } else if (val !== confirmVal) {
            message = 'Mật khẩu xác nhận không khớp.';
        }

        if (message !== '') {
            e.preventDefault();
            errorBox.textContent = message;
            errorBox.classList.remove('d-none');
            errorBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    });
})();
</script>