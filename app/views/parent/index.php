<?php
declare(strict_types=1);

$profile  = is_array($profile ?? null) ? $profile : [];
$children = is_array($children ?? null) ? $children : [];

$statusValue = (string) ($profile['status'] ?? 'active');
$statusLabel = $statusValue === 'locked' ? 'Bị khóa' : 'Hoạt động';
$statusBadge = $statusValue === 'locked' ? 'bg-danger' : 'bg-success';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Thông tin cá nhân</h1>
        <p class="text-secondary small mb-0">Thông tin tài khoản phụ huynh và danh sách học viên liên kết.</p>
    </div>
</div>

<?php if (!empty($flash) && is_array($flash)): ?>
    <?php
    $flashType = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true)
        ? $flash['type']
        : 'info';
    ?>
    <div class="alert alert-<?= e($flashType) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message'] ?? '') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<div class="card-clean p-3 p-md-4 mb-4">
    <h2 class="h6 text-uppercase text-secondary fw-semibold mb-3">Hồ sơ phụ huynh</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="small text-secondary">Họ và tên</div>
            <div class="fw-semibold"><?= e((string) ($profile['full_name'] ?? '—')) ?></div>
        </div>
        <div class="col-md-6">
            <div class="small text-secondary">Tên đăng nhập</div>
            <div class="fw-semibold"><?= e((string) ($profile['username'] ?? '—')) ?></div>
        </div>
        <div class="col-md-6">
            <div class="small text-secondary">Email</div>
            <div><?= e((string) (($profile['email'] ?? '') !== '' ? $profile['email'] : '—')) ?></div>
        </div>
        <div class="col-md-6">
            <div class="small text-secondary">Số điện thoại</div>
            <div><?= e((string) (($profile['phone'] ?? '') !== '' ? $profile['phone'] : '—')) ?></div>
        </div>
        <div class="col-md-6">
            <div class="small text-secondary">Trạng thái tài khoản</div>
            <div><span class="badge <?= $statusBadge ?>"><?= e($statusLabel) ?></span></div>
        </div>
        <div class="col-md-6">
            <div class="small text-secondary">Ngày tạo tài khoản</div>
            <div><?= e((string) ($profile['created_at'] ?? '—')) ?></div>
        </div>
    </div>
</div>

<div class="card-clean p-3 p-md-4">
    <h2 class="h6 text-uppercase text-secondary fw-semibold mb-3">Danh sách học viên (Con)</h2>

    <?php if ($children === []): ?>
        <div class="text-secondary py-2">Tài khoản chưa được liên kết với hồ sơ học viên nào.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Họ và tên</th>
                        <th scope="col">Ngày sinh</th>
                        <th scope="col">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($children as $child): ?>
                        <?php $childId = (int) ($child['id'] ?? 0); ?>
                        <tr>
                            <td><?= $childId ?></td>
                            <td class="fw-semibold"><?= e((string) ($child['full_name'] ?? '')) ?></td>
                            <td><?= e((string) (($child['date_of_birth'] ?? '') !== '' ? $child['date_of_birth'] : '—')) ?></td>
                            <td><?= e((string) (($child['email'] ?? '') !== '' ? $child['email'] : '—')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

