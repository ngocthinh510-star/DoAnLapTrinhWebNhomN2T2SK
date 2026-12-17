<?php
declare(strict_types=1);

$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

if (!isset($children) || !is_array($children)) {
    $children = [];
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 mb-1">Danh sách học viên (Con)</h1>
        <p class="text-secondary small mb-0">Chọn học viên để xem chuyên cần, bảng điểm và tình trạng học phí.</p>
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

<div class="card-clean p-3 p-md-4">
    <?php if ($children === []): ?>
        <div class="text-secondary py-3">Chưa có hồ sơ học viên nào được liên kết với tài khoản phụ huynh này.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Họ và tên</th>
                        <th scope="col">Ngày sinh</th>
                        <th scope="col">Email</th>
                        <th scope="col" class="text-end">Tra cứu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($children as $child): ?>
                        <?php $studentId = (int) ($child['id'] ?? 0); ?>
                        <tr>
                            <td><?= $studentId ?></td>
                            <td class="fw-semibold"><?= e($child['full_name'] ?? '') ?></td>
                            <td><?= e($child['date_of_birth'] ?? '') ?></td>
                            <td><?= e($child['email'] ?? '') ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="<?= e($baseUrl . 'index.php?controller=parent&action=attendance&id=' . $studentId) ?>">
                                        Chuyên cần
                                    </a>
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="<?= e($baseUrl . 'index.php?controller=parent&action=scores&id=' . $studentId) ?>">
                                        Điểm số
                                    </a>
                                    <a class="btn btn-sm btn-outline-secondary"
                                       href="<?= e($baseUrl . 'index.php?controller=parent&action=tuitions&id=' . $studentId) ?>">
                                        Học phí
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>