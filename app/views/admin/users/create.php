<?php
/**
 * Form tạo tài khoản mới (BT-03)
 * Biến nhận từ Controller: $roles, $parents, $old, $errors, $csrfField
 */

/** @var array $roles */
/** @var array $parents */
/** @var array $old */
/** @var array $errors */
/** @var string $csrfField */

$roles        = $roles ?? [];
$parents      = $parents ?? [];
$old          = $old ?? [];
$errors       = $errors ?? [];
$csrfField    = $csrfField ?? '';
$selectedRole = (string) ($old['role'] ?? '');
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold m-0">Thêm tài khoản</h4>
    <a href="index.php?controller=admin&action=users" class="btn btn-outline-secondary btn-sm">Quay lại</a>
</div>

<form method="POST" action="index.php?controller=admin&action=storeUser" class="card-clean p-3 p-md-4" novalidate>
    <?= $csrfField ?>

    <div class="row g-3">
        <div class="col-md-6">
            <label for="username" class="form-label small fw-semibold">
                Tên đăng nhập <span class="text-danger">*</span>
            </label>
            <input type="text" id="username" name="username"
                   class="form-control form-control-sm <?= !empty($errors['username']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars((string) ($old['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <?php if (!empty($errors['username'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['username'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="full_name" class="form-label small fw-semibold">
                Họ và tên <span class="text-danger">*</span>
            </label>
            <input type="text" id="full_name" name="full_name"
                   class="form-control form-control-sm <?= !empty($errors['full_name']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars((string) ($old['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <?php if (!empty($errors['full_name'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input type="email" id="email" name="email"
                   class="form-control form-control-sm <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars((string) ($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <?php if (!empty($errors['email'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['email'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="role" class="form-label small fw-semibold">
                Vai trò <span class="text-danger">*</span>
            </label>
            <select id="role" name="role"
                    class="form-select form-select-sm <?= !empty($errors['role']) ? 'is-invalid' : '' ?>">
                <option value="">-- Chọn vai trò --</option>
                <?php foreach ($roles as $roleKey => $roleLabel): ?>
                    <option value="<?= htmlspecialchars((string) $roleKey, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $selectedRole === (string) $roleKey ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) $roleLabel, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['role'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['role'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="password" class="form-label small fw-semibold">
                Mật khẩu <span class="text-danger">*</span>
            </label>
            <input type="password" id="password" name="password"
                   class="form-control form-control-sm <?= !empty($errors['password']) ? 'is-invalid' : '' ?>">
            <?php if (!empty($errors['password'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['password'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="confirm_password" class="form-label small fw-semibold">
                Nhập lại mật khẩu <span class="text-danger">*</span>
            </label>
            <input type="password" id="confirm_password" name="confirm_password"
                   class="form-control form-control-sm <?= !empty($errors['confirm_password']) ? 'is-invalid' : '' ?>">
            <?php if (!empty($errors['confirm_password'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <!-- Hồ sơ theo vai trò: Giáo viên / Phụ huynh -->
        <div class="col-md-6" id="field-phone">
            <label for="phone" class="form-label small fw-semibold">Số điện thoại</label>
            <input type="text" id="phone" name="phone"
                   class="form-control form-control-sm <?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars((string) ($old['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Ví dụ: 0901234567">
            <?php if (!empty($errors['phone'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['phone'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <!-- Hồ sơ theo vai trò: Học viên -->
        <div class="col-md-6" id="field-parent">
            <label for="parent_id" class="form-label small fw-semibold">Phụ huynh</label>
            <select id="parent_id" name="parent_id"
                    class="form-select form-select-sm <?= !empty($errors['parent_id']) ? 'is-invalid' : '' ?>">
                <option value="">-- Không chọn phụ huynh --</option>
                <?php foreach ($parents as $parent): ?>
                    <?php $pid = (string) ($parent['id'] ?? ''); ?>
                    <option value="<?= htmlspecialchars($pid, ENT_QUOTES, 'UTF-8') ?>"
                        <?= (string) ($old['parent_id'] ?? '') === $pid ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) ($parent['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['parent_id'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['parent_id'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6" id="field-dob">
            <label for="date_of_birth" class="form-label small fw-semibold">Ngày sinh</label>
            <input type="date" id="date_of_birth" name="date_of_birth"
                   class="form-control form-control-sm <?= !empty($errors['date_of_birth']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars((string) ($old['date_of_birth'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <?php if (!empty($errors['date_of_birth'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['date_of_birth'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm">Tạo tài khoản</button>
        <a href="index.php?controller=admin&action=users" class="btn btn-outline-secondary btn-sm">Hủy</a>
    </div>
</form>

<script>
(function () {
    const roleSelect  = document.getElementById('role');
    const phoneBox    = document.getElementById('field-phone');
    const phoneInput  = document.getElementById('phone');
    const parentBox   = document.getElementById('field-parent');
    const parentInput = document.getElementById('parent_id');
    const dobBox      = document.getElementById('field-dob');
    const dobInput    = document.getElementById('date_of_birth');

    function toggleProfileFields() {
        if (!roleSelect) return;
        const role = roleSelect.value;
        const isPhoneRole   = role === 'teacher' || role === 'parent';
        const isStudentRole = role === 'student';

        if (phoneBox)   phoneBox.style.display   = isPhoneRole   ? '' : 'none';
        if (phoneInput) phoneInput.disabled      = !isPhoneRole;

        if (parentBox)   parentBox.style.display   = isStudentRole ? '' : 'none';
        if (parentInput) parentInput.disabled      = !isStudentRole;

        if (dobBox)   dobBox.style.display   = isStudentRole ? '' : 'none';
        if (dobInput) dobInput.disabled      = !isStudentRole;
    }

    if (roleSelect) {
        roleSelect.addEventListener('change', toggleProfileFields);
        toggleProfileFields();
    }
})();
</script>