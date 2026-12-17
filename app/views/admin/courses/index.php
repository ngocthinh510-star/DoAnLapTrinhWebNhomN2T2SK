<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');

$courses    = $courses ?? [];
$total      = (int) ($total ?? count($courses));
$page       = max(1, (int) ($page ?? 1));
$totalPages = max(1, (int) ($totalPages ?? 1));
$keyword    = (string) ($keyword ?? '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Quản lý khóa học</h4>
        <p class="text-secondary small mb-0">Danh sách các khóa đào tạo tiếng Anh tại trung tâm (Tổng: <strong><?= $total ?></strong> khóa học)</p>
    </div>
    <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=createCourse') ?>" class="btn btn-primary">
        + Thêm khóa học mới
    </a>
</div>

<?php if (!empty($flash) && is_array($flash)): ?>
    <?php
    $flashType = (($flash['type'] ?? 'info') === 'error') ? 'danger' : (string) ($flash['type'] ?? 'info');
    ?>
    <div class="alert alert-<?= $e($flashType) ?> alert-dismissible fade show" role="alert">
        <?= $e($flash['message'] ?? '') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<div class="card-clean p-3 p-lg-4 mb-4">
    <form method="GET" action="<?= $e($baseUrl . 'index.php') ?>" class="row g-2 align-items-center">
        <input type="hidden" name="controller" value="admin">
        <input type="hidden" name="action" value="courses">

        <div class="col-md-8 col-lg-6">
            <input type="text"
                   name="keyword"
                   class="form-control"
                   placeholder="Tìm theo tên khóa học..."
                   value="<?= $e($keyword) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Tìm kiếm</button>
        </div>
        <?php if ($keyword !== ''): ?>
            <div class="col-auto">
                <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses') ?>" class="btn btn-outline-secondary">Xóa lọc</a>
            </div>
        <?php endif; ?>
    </form>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($courses)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">Không tìm thấy khóa học nào.</p>
            <p class="small mb-0">Bấm nút <strong>+ Thêm khóa học mới</strong> ở góc trên để tạo khóa học đầu tiên.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;" class="text-center">ID</th>
                        <th>Tên khóa học</th>
                        <th style="width: 160px;">Ngày bắt đầu</th>
                        <th style="width: 160px;">Ngày kết thúc</th>
                        <th class="text-end" style="width: 180px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $row): ?>
                        <?php $id = (int) ($row['id'] ?? 0); ?>
                        <tr>
                            <td class="text-center text-secondary">#<?= $id ?></td>
                            <td class="fw-semibold text-primary"><?= $e($row['course_name'] ?? '') ?></td>
                            <td><?= !empty($row['start_date']) ? $e($row['start_date']) : '<span class="text-secondary small">Chưa đặt</span>' ?></td>
                            <td><?= !empty($row['end_date']) ? $e($row['end_date']) : '<span class="text-secondary small">Chưa đặt</span>' ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=editCourse&id=' . $id) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        Sửa
                                    </a>
                                    <form method="POST"
                                          action="<?= $e($baseUrl . 'index.php?controller=admin&action=deleteCourse') ?>"
                                          class="d-inline m-0"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa khóa học &quot;<?= $e($row['course_name'] ?? '') ?>&quot; không?');">
                                        <?= $csrfField ?>
                                        <input type="hidden" name="id" value="<?= $id ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Phân trang khóa học" class="mt-4">
                <ul class="pagination pagination-sm justify-content-end mb-0">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses&keyword=' . urlencode($keyword) . '&page=' . ($page - 1)) ?>">Trước</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= ($p === $page) ? 'active' : '' ?>">
                            <a class="page-link" href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses&keyword=' . urlencode($keyword) . '&page=' . $p) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= $e($baseUrl . 'index.php?controller=admin&action=courses&keyword=' . urlencode($keyword) . '&page=' . ($page + 1)) ?>">Sau</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>