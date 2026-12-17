<?php
$tab = $activeTab ?? 'roles';
if ($tab === 'scopes') {
    $tab = 'roles';
}
$roles = $roles ?? [];
$modules = $modules ?? [];
$rolePermIds = $rolePermIds ?? [];
$selectedRole = $selectedRole ?? 'teacher';
$roleKeyword = $roleKeyword ?? '';
$userAudit = $userAudit ?? null;
$anomalies = $anomalies ?? [];
$logs = $logs ?? [];
$logFilters = $logFilters ?? ['logActor' => '', 'logTarget' => '', 'logFrom' => '', 'logTo' => ''];
$csrf_token = $csrf_token ?? ($_SESSION['csrf_token'] ?? '');

$flash = $flash ?? ($_SESSION['flash'] ?? null);
if (isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}

$actionLabels = [
    'view'   => 'Xem',
    'create' => 'Thêm',
    'edit'   => 'Sửa',
    'delete' => 'Xóa',
    'export' => 'Xuất',
];
?>

<?php if (is_array($flash) && !empty($flash['message'])): ?>
    <?php
    $flashType = match ((string) ($flash['type'] ?? 'success')) {
        'success' => 'success',
        'danger', 'error' => 'danger',
        'warning' => 'warning',
        default => 'info',
    };
    ?>
    <div class="alert alert-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars((string) $flash['message'], ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý phân quyền</h3>
        <p class="text-muted mb-0">Quản lý vai trò, ma trận quyền chức năng và kiểm soát truy cập.</p>
    </div>
</div>

<!-- Thanh 4 Tab -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'roles' ? 'active fw-semibold' : '' ?>"
           href="index.php?controller=admin&action=permissions&tab=roles">
1. Vai trò người dùng
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'matrix' ? 'active fw-semibold' : '' ?>"
           href="index.php?controller=admin&action=permissions&tab=matrix">
2. Ma trận quyền
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'audit' ? 'active fw-semibold' : '' ?>"
           href="index.php?controller=admin&action=permissions&tab=audit">
3. Kiểm soát & Bất thường
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'logs' ? 'active fw-semibold' : '' ?>"
           href="index.php?controller=admin&action=permissions&tab=logs">
4. Lịch sử thay đổi
        </a>
    </li>
</ul>

<?php if ($tab === 'roles'): ?>
    <!-- TAB 1: QUẢN LÝ VAI TRÒ -->
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0">Tạo vai trò mới</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?controller=admin&action=storeRole">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mã vai trò <span class="text-danger">*</span></label>
                            <input type="text" name="role_code" class="form-control" placeholder="VD: tro_giang, tu_van" required>
                            <small class="text-muted">Chỉ chữ thường, số và dấu gạch dưới (_).</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên vai trò <span class="text-danger">*</span></label>
                            <input type="text" name="role_name" class="form-control" placeholder="VD: Trợ giảng, Tư vấn viên" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mô tả</label>
                            <textarea name="description" rows="2" class="form-control" placeholder="Mô tả ngắn trách nhiệm vai trò..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Tạo vai trò</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Danh sách vai trò</h6>
                    <form method="GET" action="index.php" class="d-flex gap-2">
                        <input type="hidden" name="controller" value="admin">
                        <input type="hidden" name="action" value="permissions">
                        <input type="hidden" name="tab" value="roles">
                        <input type="text" name="role_keyword" class="form-control form-control-sm"
                               placeholder="Tìm tên/mã vai trò..." value="<?= htmlspecialchars($roleKeyword) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-primary">Tìm</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã</th>
                                <th>Tên vai trò</th>
                                <th>Mô tả</th>
                                <th class="text-center">Số TK</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roles as $r): ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($r['role_code']) ?></code></td>
                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($r['role_name']) ?>
                                        <?php if ((int)$r['is_system'] === 1): ?>
                                            <span class="badge bg-secondary ms-1">Hệ thống</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?= htmlspecialchars($r['description'] ?? '') ?></td>
                                    <td class="text-center"><span class="badge bg-primary"><?= (int)$r['user_count'] ?></span></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-edit-role"
                                                data-role-id="<?= (int)$r['id'] ?>">Sửa</button>
                                        <?php if ((int)$r['is_system'] === 0): ?>
                                            <form method="POST" action="index.php?controller=admin&action=deleteRole" class="d-inline"
                                                  onsubmit="return confirm('Xóa vai trò này?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Danh sách Modal Sửa vai trò đặt ngoài bảng để tránh lỗi chồng nền/bố cục -->
    <?php foreach ($roles as $r): ?>
        <div class="modal fade" id="editRole<?= (int)$r['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="index.php?controller=admin&action=updateRole" class="modal-content">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold">Cập nhật vai trò: <?= htmlspecialchars($r['role_code']) ?></h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên vai trò mới</label>
                            <input type="text" name="role_name" class="form-control"
                                   value="<?= htmlspecialchars($r['role_name']) ?>" required>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Mô tả mới</label>
                            <textarea name="description" rows="2" class="form-control"><?= htmlspecialchars($r['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btn-edit-role').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const roleId = btn.getAttribute('data-role-id');
                    const modalEl = document.getElementById('editRole' + roleId);
                    if (!modalEl) return;
                    if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
                        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    } else {
                        modalEl.classList.add('show');
                        modalEl.style.display = 'block';
                    }
                });
            });
        });
    </script>

<?php elseif ($tab === 'matrix'): ?>
    <!-- TAB 2: MA TRẬN PHÂN QUYỀN -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Thiết lập quyền thao tác theo vai trò</h6>
            <form method="GET" action="index.php" class="d-flex align-items-center gap-2">
                <input type="hidden" name="controller" value="admin">
                <input type="hidden" name="action" value="permissions">
                <input type="hidden" name="tab" value="matrix">
                <label class="small fw-semibold mb-0">Chọn vai trò:</label>
                <select name="role_code" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= htmlspecialchars($r['role_code']) ?>" <?= $selectedRole === $r['role_code'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['role_name']) ?> (<?= htmlspecialchars($r['role_code']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        <form method="POST" action="index.php?controller=admin&action=saveRolePermissions">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            <input type="hidden" name="role_code" value="<?= htmlspecialchars($selectedRole) ?>">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th class="text-start">Chức năng / Module</th>
                            <?php foreach ($actionLabels as $label): ?>
                                <th style="width: 110px;"><?= $label ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modules as $mod): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($mod['module_name']) ?></td>
                                <?php foreach ($actionLabels as $actKey => $label): ?>
                                    <td class="text-center">
                                        <?php if (isset($mod['actions'][$actKey])): ?>
                                            <?php $pid = (int)$mod['actions'][$actKey]['id']; ?>
                                            <input class="form-check-input" type="checkbox"
                                                   name="permission_ids[]" value="<?= $pid ?>"
                                                   <?= in_array($pid, $rolePermIds, true) ? 'checked' : '' ?>>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white text-end py-3">
                <button type="submit" class="btn btn-primary px-4">Lưu cấu hình phân quyền</button>
            </div>
        </form>
    </div>

<?php elseif ($tab === 'audit'): ?>
    <!-- TAB 3: KIỂM SOÁT QUYỀN & BẤT THƯỜNG -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Kiểm tra quyền chi tiết theo tài khoản</h6>
            <form method="GET" action="index.php" class="d-flex gap-2">
                <input type="hidden" name="controller" value="admin">
                <input type="hidden" name="action" value="permissions">
                <input type="hidden" name="tab" value="audit">
                <input type="number" name="user_id" class="form-control form-control-sm" placeholder="Nhập ID tài khoản..."
                       value="<?= htmlspecialchars((string)($_GET['user_id'] ?? '')) ?>" required>
                <button type="submit" class="btn btn-sm btn-primary">Kiểm tra</button>
            </form>
        </div>
        <div class="card-body">
            <?php if ($userAudit === null): ?>
                <p class="text-muted mb-0">Nhập mã ID tài khoản để xem tổng hợp các quyền hiện có và nguồn gốc quyền (từ Vai trò hay Cấp riêng).</p>
            <?php elseif ($userAudit['user'] === null): ?>
                <div class="alert alert-warning mb-0">Không tìm thấy tài khoản với ID này.</div>
            <?php else: ?>
                <div class="mb-3">
                    <strong>Tài khoản:</strong> <?= htmlspecialchars($userAudit['user']['full_name'] ?? $userAudit['user']['username']) ?>
                    (<code><?= htmlspecialchars($userAudit['user']['username']) ?></code>) —
                    Vai trò: <span class="badge bg-primary"><?= htmlspecialchars($userAudit['user']['role']) ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Chức năng</th>
                                <th>Hành động</th>
                                <th>Trạng thái</th>
                                <th>Nguồn</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($userAudit['permissions'] as $up): ?>
                                <tr>
                                    <td><?= htmlspecialchars($up['module_name']) ?></td>
                                    <td><?= htmlspecialchars($actionLabels[$up['action_key']] ?? $up['action_key']) ?></td>
                                    <td>
                                        <?php if ($up['allowed']): ?>
                                            <span class="badge bg-success">Được phép</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Không</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($up['source']) ?></td>
                                    <td class="text-end">
                                        <?php if ($up['allowed']): ?>
                                            <form method="POST" action="index.php?controller=admin&action=revokeUserPermission">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                                <input type="hidden" name="user_id" value="<?= (int)$userAudit['user']['id'] ?>">
                                                <input type="hidden" name="permission_id" value="<?= (int)$up['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Thu hồi</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="fw-bold mb-0 text-danger">Phát hiện tài khoản có phân quyền bất thường (khác chuẩn vai trò)</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tài khoản</th>
                        <th>Vai trò gốc</th>
                        <th>Chức năng / Quyền</th>
                        <th>Bất thường</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($anomalies)): ?>
                        <tr><td colspan="4" class="text-center text-success py-3">Không phát hiện tài khoản nào có quyền bất thường.</td></tr>
                    <?php else: ?>
                        <?php foreach ($anomalies as $an): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($an['full_name']) ?></strong> (<code><?= htmlspecialchars($an['username']) ?></code>)</td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($an['role']) ?></span></td>
                                <td><?= htmlspecialchars($an['module_name']) ?> — <code><?= htmlspecialchars($an['perm_key']) ?></code></td>
                                <td>
                                    <?= (int)$an['is_allowed'] === 1
                                        ? '<span class="badge bg-warning text-dark">Được cấp thêm ngoài vai trò</span>'
                                        : '<span class="badge bg-danger">Bị thu hồi khỏi vai trò</span>' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($tab === 'logs'): ?>
    <!-- TAB 4: LỊCH SỬ THAY ĐỔI PHÂN QUYỀN -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <form method="GET" action="index.php" class="row g-2 align-items-end">
                <input type="hidden" name="controller" value="admin">
                <input type="hidden" name="action" value="permissions">
                <input type="hidden" name="tab" value="logs">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Người thao tác</label>
                    <input type="text" name="log_actor" class="form-control form-control-sm"
                           value="<?= htmlspecialchars($logFilters['logActor']) ?>" placeholder="Tên admin...">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Đối tượng được sửa</label>
                    <input type="text" name="log_target" class="form-control form-control-sm"
                           value="<?= htmlspecialchars($logFilters['logTarget']) ?>" placeholder="Mã vai trò / TK...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Từ ngày</label>
                    <input type="date" name="log_from" class="form-control form-control-sm"
                           value="<?= htmlspecialchars($logFilters['logFrom']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Đến ngày</label>
                    <input type="date" name="log_to" class="form-control form-control-sm"
                           value="<?= htmlspecialchars($logFilters['logTo']) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Lọc lịch sử</button>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Thời gian</th>
                        <th>Người thực hiện</th>
                        <th>Đối tượng</th>
                        <th>Nội dung thay đổi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Chưa có lịch sử thay đổi phân quyền nào.</td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $lg): ?>
                            <tr>
                                <td class="small text-muted"><?= htmlspecialchars($lg['created_at']) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($lg['actor_name']) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($lg['target_type']) ?></span>
                                    <?= htmlspecialchars($lg['target_label']) ?>
                                </td>
                                <td><?= htmlspecialchars($lg['action_desc']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>