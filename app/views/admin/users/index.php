<?php
$kw     = (string) ($filters['keyword'] ?? '');
$role   = (string) ($filters['role'] ?? '');
$status = (string) ($filters['status'] ?? '');

$page       = (int) ($pagination['page'] ?? 1);
$totalPages = (int) ($pagination['total_pages'] ?? 1);
$total      = (int) ($pagination['total'] ?? count($users ?? []));

$roleLabels = [
    'admin'   => 'Quản trị viên',
    'teacher' => 'Giáo viên',
    'student' => 'Học viên',
    'parent'  => 'Phụ huynh',
];
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Quản lý tài khoản</h2>
    <a href="index.php?controller=admin&action=createUser" class="btn btn-primary btn-sm">+ Thêm tài khoản mới</a>
</div>

<form method="get" action="index.php" class="row g-2 mb-3">
    <input type="hidden" name="controller" value="admin">
    <input type="hidden" name="action" value="users">

    <div class="col-md-4">
        <input type="text" name="keyword" class="form-control form-control-sm"
               placeholder="Tìm username, họ tên, email..."
               value="<?= htmlspecialchars($kw, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="col-md-3">
        <select name="role" class="form-select form-select-sm">
            <option value="">-- Tất cả vai trò --</option>
            <?php foreach ($roleLabels as $rKey => $rText): ?>
                <option value="<?= $rKey ?>" <?= $role === $rKey ? 'selected' : '' ?>>
                    <?= $rText ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
            <option value="">-- Tất cả trạng thái --</option>
            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Hoạt động</option>
            <option value="locked" <?= $status === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
        </select>
    </div>

    <div class="col-md-2 d-flex gap-1">
        <button type="submit" class="btn btn-secondary btn-sm w-100">Lọc</button>
        <a href="index.php?controller=admin&action=users" class="btn btn-outline-secondary btn-sm">Xóa</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">Không có tài khoản nào phù hợp.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <?php
                    $uid     = (int) $u['id'];
                    $uRole   = (string) ($u['role'] ?? '');
                    $uStatus = (string) ($u['status'] ?? '');
                    ?>
                    <tr>
                        <td><?= $uid ?></td>
                        <td><?= htmlspecialchars((string) $u['username'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $u['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($u['email'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($roleLabels[$uRole] ?? $uRole, ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?php if ($uStatus === 'active'): ?>
                                <span class="badge bg-success">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Đã khóa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?controller=admin&action=editUser&id=<?= $uid ?>"
                               class="btn btn-sm btn-outline-primary">Sửa</a>

                            <?php if ($uStatus === 'active'): ?>
                                <form method="post" action="index.php?controller=admin&action=lockUser" class="d-inline"
                                      onsubmit="return confirm('Xác nhận khóa tài khoản này?');">
                                    <?= $csrfField ?? CsrfMiddleware::field() ?>
                                    <input type="hidden" name="id" value="<?= $uid ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-warning">Khóa</button>
                                </form>
                            <?php else: ?>
                                <form method="post" action="index.php?controller=admin&action=unlockUser" class="d-inline">
                                    <?= $csrfField ?? CsrfMiddleware::field() ?>
                                    <input type="hidden" name="id" value="<?= $uid ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Mở khóa</button>
                                </form>
                            <?php endif; ?>

                            <form method="post" action="index.php?controller=admin&action=resetPassword" class="d-inline"
                                  onsubmit="return confirm('Cấp lại mật khẩu tạm mới cho tài khoản này?');">
                                <?= $csrfField ?? CsrfMiddleware::field() ?>
                                <input type="hidden" name="id" value="<?= $uid ?>">
                                <button type="submit" class="btn btn-sm btn-outline-secondary">Reset Pass</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <nav aria-label="Phân trang tài khoản" class="d-flex justify-content-between align-items-center">
        <small class="text-muted">Tổng cộng: <?= $total ?> tài khoản</small>
        <ul class="pagination pagination-sm mb-0">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php
                $query = http_build_query([
                    'controller' => 'admin',
                    'action'     => 'users',
                    'keyword'    => $kw,
                    'role'       => $role,
                    'status'     => $status,
                    'page'       => $p,
                ]);
                ?>
                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                    <a class="page-link" href="index.php?<?= $query ?>"><?= $p ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>