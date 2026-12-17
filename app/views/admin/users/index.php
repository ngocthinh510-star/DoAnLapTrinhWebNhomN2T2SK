<?php
// --- PHẦN CỦA BẠN (HEAD) ---
/**
- Trang danh sách & tìm kiếm tài khoản (BT-03)
- Biến nhận từ Controller: $users, $roles, $filters, $pagination, $flash, $csrfField
 */

/** @var array $users */
/** @var array $roles */
/** @var array $filters */
/** @var array $pagination */
/** @var array|null $flash */
/** @var string $csrfField */

$users      = $users ?? [];
$roles      = $roles ?? [];
$flash      = $flash ?? null;
$csrfField  = $csrfField ?? '';

$statusLabels = [
    'active' => 'Hoạt động',
    'locked' => 'Đã khóa',
];
$statusClass = [
    'active' => 'success',
    'locked' => 'danger',
];

$filters    = $filters ?? ['keyword' => '', 'role' => '', 'status' => ''];
$pagination = $pagination ?? ['page' => 1, 'total_pages' => 1, 'total' => 0];

/** Giữ nguyên các bộ lọc khi chuyển trang */
$buildPageUrl = static function (int $page) use ($filters): string {
    $params = array_merge(
        ['controller' => 'admin', 'action' => 'users', 'page' => $page],
        array_filter([
            'keyword' => $filters['keyword'],
            'role'    => $filters['role'],
            'status'  => $filters['status'],
        ], static fn($v) => $v !== '')
    );
    return 'index.php?' . http_build_query($params);
};
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold m-0">Quản lý tài khoản</h4>
    <a href="index.php?controller=admin&action=createUser" class="btn btn-primary btn-sm">+ Thêm tài khoản</a>
</div>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<!-- Form tìm kiếm (GET) -->
<form method="GET" action="index.php" class="card-clean p-3 mb-3">
    <input type="hidden" name="controller" value="admin">
    <input type="hidden" name="action" value="users">

    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Tìm theo tên, tên đăng nhập, email</label>
            <input type="text" name="keyword" class="form-control form-control-sm"
                   value="<?= htmlspecialchars($filters['keyword'], ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Nhập từ khóa...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Vai trò</label>
            <select name="role" class="form-select form-select-sm">
                <option value="">-- Tất cả --</option>
                <?php foreach ($roles as $key => $label): ?>
                    <option value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $filters['role'] === $key ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Trạng thái</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Tất cả --</option>
                <option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                <option value="locked" <?= $filters['status'] === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-fill">Tìm</button>
            <a href="index.php?controller=admin&action=users" class="btn btn-outline-secondary btn-sm flex-fill">Xóa lọc</a>
        </div>
    </div>
</form>

<!-- Bảng danh sách -->
<div class="card-clean p-0 table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tên đăng nhập</th>
                <th>Họ và tên</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th class="text-end">Thao tác</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr>
                <td colspan="8" class="text-center text-secondary py-4">Không tìm thấy tài khoản phù hợp.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <?php $status = $user['status']; ?>
                <tr>
                    <td><?= (int) $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <span class="badge text-bg-light border text-primary">
                            <?= htmlspecialchars($roles[$user['role']] ?? $user['role'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge text-bg-<?= $statusClass[$status] ?? 'secondary' ?>">
                            <?= htmlspecialchars($statusLabels[$status] ?? $status, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($user['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-end">
                        <a href="index.php?controller=admin&action=editUser&id=<?= (int) $user['id'] ?>"
                           class="btn btn-outline-primary btn-sm">Sửa</a>

                        <?php if ($status === 'active'): ?>
                            <form method="POST" action="index.php?controller=admin&action=lockUser" class="d-inline">
                                <?= $csrfField ?>
                                <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Khóa tài khoản này?');">Khóa</button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="index.php?controller=admin&action=unlockUser" class="d-inline">
                                <?= $csrfField ?>
                                <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                <button type="submit" class="btn btn-outline-success btn-sm">Mở khóa</button>
                            </form>
                        <?php endif; ?>

                        <form method="POST" action="index.php?controller=admin&action=resetPassword" class="d-inline">
                            <?= $csrfField ?>
                            <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                            <button type="submit" class="btn btn-outline-secondary btn-sm"
                                    onclick="return confirm('Cấp lại mật khẩu tạm cho tài khoản này?');">Cấp lại MK</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Phân trang -->
<?php if ($pagination['total_pages'] > 1): ?>
    <nav class="mt-3" aria-label="Phân trang">
        <ul class="pagination pagination-sm justify-content-center mb-0">
            <li class="page-item <?= $pagination['page'] <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($pagination['page'] - 1), ENT_QUOTES, 'UTF-8') ?>">«</a>
            </li>
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($i), ENT_QUOTES, 'UTF-8') ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $pagination['page'] >= $pagination['total_pages'] ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($pagination['page'] + 1), ENT_QUOTES, 'UTF-8') ?>">»</a>
            </li>
        </ul>
    </nav>
<?php endif; ?>

<p class="text-secondary small mt-2">Tổng: <?= (int) $pagination['total'] ?> tài khoản</p>

<!-- --- PHẦN BỔ SUNG TỪ BẢN CỦA TRÂN (origin/feat/admin) --- -->
<?php
$kw_tran     = (string) ($filters['keyword'] ?? '');
$role_tran   = (string) ($filters['role'] ?? '');
$status_tran = (string) ($filters['status'] ?? '');

$page_tran       = (int) ($pagination['page'] ?? 1);
$totalPages_tran = (int) ($pagination['total_pages'] ?? 1);
$total_tran      = (int) ($pagination['total'] ?? count($users ?? []));

$roleLabels_tran = [
    'admin'   => 'Quản trị viên',
    'teacher' => 'Giáo viên',
    'student' => 'Học viên',
    'parent'  => 'Phụ huynh',
];
?>

<div class="mt-4 pt-4 border-top">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Quản lý tài khoản (bản của Trân)</h2>
        <a href="index.php?controller=admin&action=createUser" class="btn btn-primary btn-sm">+ Thêm tài khoản mới</a>
    </div>

    <form method="get" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="controller" value="admin">
        <input type="hidden" name="action" value="users">

        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control form-control-sm"
                   placeholder="Tìm username, họ tên, email..."
                   value="<?= htmlspecialchars($kw_tran, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="col-md-3">
            <select name="role" class="form-select form-select-sm">
                <option value="">-- Tất cả vai trò --</option>
                <?php foreach ($roleLabels_tran as $rKey => $rText): ?>
                    <option value="<?= $rKey ?>" <?= $role_tran === $rKey ? 'selected' : '' ?>>
                        <?= $rText ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="active" <?= $status_tran === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                <option value="locked" <?= $status_tran === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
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
                        $uid_tran     = (int) $u['id'];
                        $uRole_tran   = (string) ($u['role'] ?? '');
                        $uStatus_tran = (string) ($u['status'] ?? '');
                        ?>
                        <tr>
                            <td><?= $uid_tran ?></td>
                            <td><?= htmlspecialchars((string) $u['username'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $u['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($u['email'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($roleLabels_tran[$uRole_tran] ?? $uRole_tran, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if ($uStatus_tran === 'active'): ?>
                                    <span class="badge bg-success">Hoạt động</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Đã khóa</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?controller=admin&action=editUser&id=<?= $uid_tran ?>"
                                   class="btn btn-sm btn-outline-primary">Sửa</a>

                                <?php if ($uStatus_tran === 'active'): ?>
                                    <form method="post" action="index.php?controller=admin&action=lockUser" class="d-inline"
                                          onsubmit="return confirm('Xác nhận khóa tài khoản này?');">
                                        <?= $csrfField ?? CsrfMiddleware::field() ?>
                                        <input type="hidden" name="id" value="<?= $uid_tran ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Khóa</button>
                                    </form>
                                <?php else: ?>
                                    <form method="post" action="index.php?controller=admin&action=unlockUser" class="d-inline">
                                        <?= $csrfField ?? CsrfMiddleware::field() ?>
                                        <input type="hidden" name="id" value="<?= $uid_tran ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Mở khóa</button>
                                    </form>
                                <?php endif; ?>

                                <form method="post" action="index.php?controller=admin&action=resetPassword" class="d-inline"
                                      onsubmit="return confirm('Cấp lại mật khẩu tạm mới cho tài khoản này?');">
                                    <?= $csrfField ?? CsrfMiddleware::field() ?>
                                    <input type="hidden" name="id" value="<?= $uid_tran ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Reset Pass</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages_tran > 1): ?>
        <nav aria-label="Phân trang tài khoản" class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Tổng cộng: <?= $total_tran ?> tài khoản</small>
            <ul class="pagination pagination-sm mb-0">
                <?php for ($p = 1; $p <= $totalPages_tran; $p++): ?>
                    <?php
                    $query_tran = http_build_query([
                        'controller' => 'admin',
                        'action'     => 'users',
                        'keyword'    => $kw_tran,
                        'role'       => $role_tran,
                        'status'     => $status_tran,
                        'page'       => $p,
                    ]);
                    ?>
                    <li class="page-item <?= $p === $page_tran ? 'active' : '' ?>">
                        <a class="page-link" href="index.php?<?= $query_tran ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>