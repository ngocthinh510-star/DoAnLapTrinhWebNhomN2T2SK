<?php
/**
- Form chỉnh sửa tài khoản (BT-03)
- Biến nhận từ Controller: $user, $profile, $parents, $roles, $old, $errors, $csrfField
 */

/** @var array $user */
/** @var array $profile */
/** @var array $parents */
/** @var array $roles */
/** @var array $old */
/** @var array $errors */
/** @var string $csrfField */

$user      = $user ?? [];
$profile   = $profile ?? [];
$parents   = $parents ?? [];
$roles     = $roles ?? [];
$old       = $old ?? [];
$errors    = $errors ?? [];
$csrfField = $csrfField ?? '';

$userId   = (int) ($user['id'] ?? 0);
$roleCode = (string) ($user['role'] ?? '');
$roleText = (string) ($roles[$roleCode] ?? $roleCode);

$fullName    = (string) ($old['full_name'] ?? $user['full_name'] ?? '');
$email       = (string) ($old['email'] ?? $user['email'] ?? '');
$phone       = (string) ($old['phone'] ?? $profile['phone'] ?? '');
$parentId    = (string) ($old['parent_id'] ?? $profile['parent_id'] ?? '');
$dateOfBirth = (string) ($old['date_of_birth'] ?? $profile['date_of_birth'] ?? '');
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold m-0">Chỉnh sửa tài khoản</h4>
        <div class="text-secondary small mt-1">
            Tên đăng nhập: <strong><?= htmlspecialchars((string) ($user['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
            · Vai trò:
            <span class="badge text-bg-light border text-primary">
                <?= htmlspecialchars($roleText, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>
    </div>
    <a href="index.php?controller=admin&action=users" class="btn btn-outline-secondary btn-sm">Quay lại</a>
</div>

<form method="POST" action="index.php?controller=admin&action=updateUser" class="card-clean p-3 p-md-4" novalidate>
    <?= $csrfField ?>
    <input type="hidden" name="id" value="<?= $userId ?>">

    <div class="row g-3">
        <div class="col-md-6">
            <label for="full_name" class="form-label small fw-semibold">
                Họ và tên <span class="text-danger">*</span>
            </label>
            <input type="text" id="full_name" name="full_name"
                   class="form-control form-control-sm <?= !empty($errors['full_name']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>">
            <?php if (!empty($errors['full_name'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <input type="email" id="email" name="email"
                   class="form-control form-control-sm <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
            <?php if (!empty($errors['email'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['email'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <?php if ($roleCode === 'teacher' || $roleCode === 'parent'): ?>
            <div class="col-md-6">
                <label for="phone" class="form-label small fw-semibold">
                    Số điện thoại (10 chữ số)
                    <?= $roleCode === 'parent' ? '<span class="text-danger">*</span>' : '' ?>
                </label>
                <input type="text" id="phone" name="phone" maxlength="10" inputmode="numeric"
                       class="form-control form-control-sm <?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-text small text-secondary">Lưu ý: nhập đúng 10 chữ số.</div>
                <?php if (!empty($errors['phone'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['phone'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($roleCode === 'student'): ?>
            <div class="col-md-6">
                <label for="parent_id" class="form-label small fw-semibold">Phụ huynh</label>
                <select id="parent_id" name="parent_id"
                        class="form-select form-select-sm <?= !empty($errors['parent_id']) ? 'is-invalid' : '' ?>">
                    <option value="">-- Không chọn phụ huynh --</option>
                    <?php foreach ($parents as $parent): ?>
                        <?php $pid = (string) ($parent['id'] ?? ''); ?>
                        <option value="<?= htmlspecialchars($pid, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $parentId === $pid ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) ($parent['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['parent_id'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['parent_id'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="date_of_birth" class="form-label small fw-semibold">Ngày sinh</label>
                <input type="date" id="date_of_birth" name="date_of_birth"
                       class="form-control form-control-sm <?= !empty($errors['date_of_birth']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($dateOfBirth, ENT_QUOTES, 'UTF-8') ?>">
                <?php if (!empty($errors['date_of_birth'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['date_of_birth'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="col-md-6">
            <label for="new_password" class="form-label small fw-semibold">
                Mật khẩu mới <span class="text-secondary fw-normal">(để trống nếu không đổi)</span>
            </label>
            <input type="password" id="new_password" name="new_password"
                   autocomplete="new-password"
                   class="form-control form-control-sm <?= !empty($errors['new_password']) ? 'is-invalid' : '' ?>">
            <div class="form-text small text-secondary">
                Tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.
            </div>
            <?php if (!empty($errors['new_password'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['new_password'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="confirm_new_password" class="form-label small fw-semibold">
                Nhập lại mật khẩu mới
            </label>
            <input type="password" id="confirm_new_password" name="confirm_new_password"
                   autocomplete="new-password"
                   class="form-control form-control-sm <?= !empty($errors['confirm_new_password']) ? 'is-invalid' : '' ?>">
            <?php if (!empty($errors['confirm_new_password'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars((string) $errors['confirm_new_password'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm">Lưu thay đổi</button>
        <a href="index.php?controller=admin&action=users" class="btn btn-outline-secondary btn-sm">Hủy</a>
    </div>
</form>