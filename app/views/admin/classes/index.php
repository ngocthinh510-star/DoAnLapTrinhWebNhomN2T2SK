<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField = $csrfField ?? (class_exists('CsrfMiddleware') ? CsrfMiddleware::field() : '');

$classes    = $classes ?? [];
$courses    = $courses ?? [];
$teachers   = $teachers ?? [];
$total      = (int) ($total ?? count($classes));
$page       = max(1, (int) ($page ?? 1));
$totalPages = max(1, (int) ($totalPages ?? 1));
$keyword    = (string) ($keyword ?? '');
$courseId   = (int) ($courseId ?? 0);
$teacherId  = (int) ($teacherId ?? 0);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Quản lý lớp học</h4>
        <p class="text-secondary small mb-0">Danh sách lớp học, khóa học trực thuộc và giáo viên phụ trách (Tổng: <strong><?= $total ?></strong> lớp)</p>
    </div>
    <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=createClass') ?>" class="btn btn-primary">
        + Thêm lớp học mới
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
    <form method="GET" action="<?= $e($baseUrl . 'index.php') ?>" class="row g-2 align-items-end">
        <input type="hidden" name="controller" value="admin">
        <input type="hidden" name="action" value="classes">

        <div class="col-md-4">
            <label for="filter_keyword" class="form-label small fw-semibold text-secondary mb-1">Tên lớp học</label>
            <input type="text"
                   id="filter_keyword"
                   name="keyword"
                   class="form-control"
                   placeholder="Nhập tên lớp..."
                   value="<?= $e($keyword) ?>">
        </div>

        <div class="col-md-3">
            <label for="filter_course" class="form-label small fw-semibold text-secondary mb-1">Khóa học</label>
            <select id="filter_course" name="course_id" class="form-select">
                <option value="0">-- Tất cả khóa học --</option>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= ((int) $c['id'] === $courseId) ? 'selected' : '' ?>>
                        <?= $e($c['course_name'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label for="filter_teacher" class="form-label small fw-semibold text-secondary mb-1">Giáo viên</label>
            <select id="filter_teacher" name="teacher_id" class="form-select">
                <option value="0">-- Tất cả giáo viên --</option>
                <?php foreach ($teachers as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" <?= ((int) $t['id'] === $teacherId) ? 'selected' : '' ?>>
                        <?= $e($t['full_name'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-outline-primary flex-grow-1">Lọc</button>
            <?php if ($keyword !== '' || $courseId > 0 || $teacherId > 0): ?>
                <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=classes') ?>" class="btn btn-outline-secondary">Xóa</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($classes)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">Không tìm thấy lớp học nào.</p>
            <p class="small mb-0">Bấm nút <strong>+ Thêm lớp học mới</strong> ở góc trên để tạo lớp học mới.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;" class="text-center">ID</th>
                        <th>Tên lớp học</th>
                        <th>Khóa học</th>
                        <th>Giáo viên phụ trách</th>
                        <th class="text-end" style="width: 180px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $row): ?>
                        <?php $id = (int) ($row['id'] ?? 0); ?>
                        <tr>
                            <td class="text-center text-secondary">#<?= $id ?></td>
                            <td class="fw-semibold text-primary"><?= $e($row['class_name'] ?? '') ?></td>
                            <td>
                                <?php if (!empty($row['course_name'])): ?>
                                    <?= $e($row['course_name']) ?>
                                <?php else: ?>
                                    <span class="text-secondary small">Chưa gắn khóa học</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($row['teacher_name'])): ?>
                                    <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">
                                        <?= $e($row['teacher_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-secondary small">Chưa phân công</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= $e($baseUrl . 'index.php?controller=admin&action=editClass&id=' . $id) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        Sửa
                                    </a>
                                    <form method="POST"
                                          action="<?= $e($baseUrl . 'index.php?controller=admin&action=deleteClass') ?>"
                                          class="d-inline m-0"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa lớp &quot;<?= $e($row['class_name'] ?? '') ?>&quot; không?');">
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
            <?php
            $queryBase = 'index.php?controller=admin&action=classes&keyword=' . urlencode($keyword)
                . '&course_id=' . $courseId . '&teacher_id=' . $teacherId . '&page=';
            ?>
            <nav aria-label="Phân trang lớp học" class="mt-4">
                <ul class="pagination pagination-sm justify-content-end mb-0">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= $e($baseUrl . $queryBase . ($page - 1)) ?>">Trước</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= ($p === $page) ? 'active' : '' ?>">
                            <a class="page-link" href="<?= $e($baseUrl . $queryBase . $p) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= $e($baseUrl . $queryBase . ($page + 1)) ?>">Sau</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>