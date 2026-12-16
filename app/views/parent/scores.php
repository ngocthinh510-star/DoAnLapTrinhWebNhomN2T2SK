<?php
declare(strict_types=1);

$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$studentId       = (int) ($student['id'] ?? 0);
$studentName     = (string) ($student['full_name'] ?? '');
$classes         = is_array($classes ?? null) ? $classes : [];
$selectedClassId = isset($selectedClassId) && $selectedClassId !== null ? (int) $selectedClassId : null;
$scores          = is_array($scores ?? null) ? $scores : [];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Bảng điểm: <?= e($studentName) ?></h1>
        <p class="text-secondary small mb-0">Kết quả các bài kiểm tra theo từng lớp học.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-secondary" href="<?= e($baseUrl . 'index.php?controller=parent&action=index') ?>">
            Danh sách con
        </a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($baseUrl . 'index.php?controller=parent&action=attendance&id=' . $studentId) ?>">
            Chuyên cần
        </a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e($baseUrl . 'index.php?controller=parent&action=tuitions&id=' . $studentId) ?>">
            Học phí
        </a>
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

<div class="card-clean p-3 p-md-4 mb-3">
    <form method="get" action="<?= e($baseUrl . 'index.php') ?>" class="row g-3 align-items-end">
        <input type="hidden" name="controller" value="parent">
        <input type="hidden" name="action" value="scores">
        <input type="hidden" name="id" value="<?= $studentId ?>">

        <div class="col-md-5">
            <label for="score_class_id" class="form-label small fw-semibold">Lớp học</label>
            <select id="score_class_id" name="class_id" class="form-select form-select-sm">
                <option value="">Tất cả lớp</option>
                <?php foreach ($classes as $cls): ?>
                    <?php $cid = (int) ($cls['id'] ?? 0); ?>
                    <option value="<?= $cid ?>" <?= $selectedClassId === $cid ? 'selected' : '' ?>>
                        <?= e($cls['class_name'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-sm btn-primary">Lọc</button>
        </div>
    </form>
</div>

<div class="card-clean p-3 p-md-4">
    <?php if ($scores === []): ?>
        <div class="text-secondary py-2">Chưa có dữ liệu điểm số cho học viên này.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Lớp học</th>
                        <th scope="col">Bài kiểm tra</th>
                        <th scope="col" class="text-center">Điểm số</th>
                        <th scope="col" class="text-center">Đánh giá</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($scores as $item): ?>
                        <?php
                        $isNum    = is_numeric($item['score'] ?? null);
                        $scoreVal = $isNum ? (float) $item['score'] : null;
                        $isPass   = $scoreVal !== null && $scoreVal >= 5.0;
                        ?>
                        <tr>
                            <td class="fw-semibold text-primary"><?= e($item['class_name'] ?? '') ?></td>
                            <td><?= e($item['exam_name'] ?? '') ?></td>
                            <td class="text-center fw-semibold">
                                <?= $scoreVal !== null ? e(number_format($scoreVal, 2)) : e($item['score'] ?? '') ?>
                            </td>
                            <td class="text-center">
                                <?php if ($scoreVal === null): ?>
                                    <span class="badge text-bg-secondary">—</span>
                                <?php elseif ($isPass): ?>
                                    <span class="badge text-bg-success">Đạt</span>
                                <?php else: ?>
                                    <span class="badge text-bg-danger">Chưa đạt</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>