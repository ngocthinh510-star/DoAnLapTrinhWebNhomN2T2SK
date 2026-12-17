<?php
/** @var array<int, array<string, mixed>> $receivers */
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$isAdmin = ($userRole ?? '') === 'admin';
$canSend = in_array($userRole ?? '', ['admin', 'teacher'], true);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-1">Thông báo</h4>
        <p class="text-secondary small mb-0">
            <?php if ($isAdmin): ?>
                Gửi thông báo khẩn hoặc thông báo hệ thống đến Giáo viên, Học viên và Phụ huynh.
            <?php elseif (($userRole ?? '') === 'teacher'): ?>
                Nhận thông báo từ Admin và gửi báo cáo khẩn lại cho Admin.
            <?php else: ?>
                Xem các thông báo khẩn và cập nhật hệ thống từ trung tâm.
            <?php endif; ?>
        </p>
    </div>

    <?php if (!empty($unreadCount) && $unreadCount > 0): ?>
        <a href="<?= $e(($baseUrl ?? '') . 'index.php?controller=notification&action=markAllRead') ?>"
           class="btn btn-sm btn-outline-secondary">
            Đánh dấu tất cả đã đọc (<?= (int) $unreadCount ?>)
        </a>
    <?php endif; ?>
</div>

<?php if ($canSend): ?>
    <div class="card-clean p-3 mb-4">
        <h6 class="fw-bold mb-3">Gửi thông báo mới</h6>
        <form method="POST" action="<?= $e(($baseUrl ?? '') . 'index.php?controller=notification&action=send') ?>">
            <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">

            <div class="row g-3">
                <div class="col-md-<?= $isAdmin ? '4' : '5' ?>">
                    <label class="form-label small fw-semibold">Người nhận <span class="text-danger">*</span></label>
                    <?php if ($isAdmin): ?>
                        <select name="receiver_id" class="form-select form-select-sm" required>
                            <option value="" selected disabled hidden>-- Chọn người nhận --</option>
                            <optgroup label="Gửi theo nhóm">
                                <option value="all">Tất cả người dùng</option>
                                <option value="role_teacher">Tất cả Giáo viên</option>
                                <option value="role_student">Tất cả Học viên</option>
                                <option value="role_parent">Tất cả Phụ huynh</option>
                            </optgroup>
                            <optgroup label="Gửi cá nhân">
                                <?php foreach ($receivers as $r): ?>
                                    <?php
                                    $roleLabel = match ($r['role']) {
                                        'admin'   => 'Admin',
                                        'teacher' => 'Giáo viên',
                                        'student' => 'Học viên',
                                        'parent'  => 'Phụ huynh',
                                        default   => $r['role'],
                                    };
                                    ?>
                                    <option value="<?= (int) $r['id'] ?>">
                                        [<?= $e($roleLabel) ?>] <?= $e($r['full_name']) ?> (<?= $e($r['username']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    <?php else: ?>
                        <?php $admin = $receivers[0] ?? null; ?>
                        <?php if ($admin): ?>
                            <input type="hidden" name="receiver_id" value="<?= (int) $admin['id'] ?>">
                            <input type="text" class="form-control form-control-sm bg-light"
                                   value="[Admin] <?= $e($admin['full_name']) ?> (<?= $e($admin['username']) ?>)" readonly>
                        <?php else: ?>
                            <input type="text" class="form-control form-control-sm bg-light text-danger"
                                   value="Không tìm thấy tài khoản Admin" disabled>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <?php if ($isAdmin): ?>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Loại thông báo</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="system">Thường</option>
                            <option value="urgent">Khẩn cấp</option>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="col-md-<?= $isAdmin ? '5' : '7' ?>">
                    <label class="form-label small fw-semibold">Tiêu đề <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-sm"
                           placeholder="Ví dụ: Bảo trì hệ thống lúc 23:00 tối nay" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
                    <textarea name="message" class="form-control form-control-sm" rows="3"
                              placeholder="Nhập nội dung thông báo..." required></textarea>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-sm btn-primary px-3">
                        Gửi thông báo
                    </button>
                </div>
            </div>
        </form>
    </div>
<?php endif; ?>

<div class="card-clean p-3">
    <h6 class="fw-bold mb-3">Hộp thư thông báo đến</h6>

    <?php if (empty($notifications)): ?>
        <div class="text-center text-secondary py-4 small">
            Hiện tại bạn chưa có thông báo nào.
        </div>
    <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($notifications as $n): ?>
                <?php
                $isUnread = (int) $n['is_read'] === 0;
                $isSystem = ($n['type'] ?? 'urgent') === 'system';
                ?>
                <div class="list-group-item px-2 py-3 <?= $isUnread ? ($isSystem ? 'bg-primary-subtle bg-opacity-10' : 'bg-danger-subtle bg-opacity-10') : '' ?>">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <?php if ($isSystem): ?>
                                    <span class="badge bg-primary rounded-pill" style="font-size: 0.7rem;">Hệ thống</span>
                                <?php else: ?>
                                    <span class="badge bg-danger rounded-pill" style="font-size: 0.7rem;">Khẩn</span>
                                <?php endif; ?>

                                <?php if ($isUnread): ?>
                                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.65rem;">Mới</span>
                                <?php endif; ?>
                                <strong class="text-dark"><?= $e($n['title']) ?></strong>
                            </div>
                            <p class="mb-1 small text-secondary" style="white-space: pre-line;"><?= $e($n['message']) ?></p>
                            <div class="small text-muted">
                                Từ: <strong><?= $e($n['sender_name']) ?></strong>
                                · <?= $e($n['created_at']) ?>
                            </div>
                        </div>

                        <?php if ($isUnread): ?>
                            <a href="<?= $e(($baseUrl ?? '') . 'index.php?controller=notification&action=markRead&id=' . (int) $n['id']) ?>"
                               class="btn btn-sm btn-outline-primary flex-shrink-0">
                                Đã đọc
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>