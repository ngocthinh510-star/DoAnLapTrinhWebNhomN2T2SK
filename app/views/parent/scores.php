<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$student = is_array($student ?? null) ? $student : [];
$classes = is_array($classes ?? null) ? $classes : [];
$scores = is_array($scores ?? null) ? $scores : [];
$selectedClassId = isset($selectedClassId) ? (int) $selectedClassId : 0;
$studentId = (int) ($student['id'] ?? 0);
$studentName = (string) ($student['full_name'] ?? 'Học viên');

$avgScore = null;
if ($scores !== []) {
    $sum = 0.0;
    $count = 0;
    foreach ($scores as $s) {
        if (isset($s['score']) && is_numeric($s['score'])) {
            $sum += (float) $s['score'];
            $count++;
        }
    }
    if ($count > 0) {
        $avgScore = round($sum / $count, 2);
    }
}
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">THEO DÕI HỌC TẬP</div>
        <h1 class="student-title mb-1">Bảng điểm của con</h1>
        <p class="student-subtitle mb-0">Học viên: <strong><?= $e($studentName) ?></strong></p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="student-meta-pill"><?= count($scores) ?> bài kiểm tra</span>
        <a class="btn btn-sm btn-outline-secondary"
           href="<?= $e($baseUrl . 'index.php?controller=parent&action=index') ?>">
            Quay lại tổng quan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Tổng số bài điểm</div>
            <div class="student-stat-value"><?= count($scores) ?></div>
            <div class="small text-secondary mt-1">Theo bộ lọc lớp hiện tại</div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100">
            <div class="student-stat-label mb-2">Điểm trung bình</div>
            <div class="student-stat-value"><?= $avgScore !== null ? $e((string) $avgScore) : '—' ?></div>
            <div class="small text-secondary mt-1"><?= $avgScore !== null ? 'Tính trên các bài đã có điểm' : 'Chưa có dữ liệu điểm' ?></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="student-stat h-100 d-flex flex-column justify-content-center">
            <form method="GET" action="<?= $e($baseUrl . 'index.php') ?>" class="d-flex flex-wrap gap-2 align-items-end">
                <input type="hidden" name="controller" value="parent">
                <input type="hidden" name="action" value="scores">
                <input type="hidden" name="id" value="<?= $studentId ?>">
                <div class="flex-grow-1">
                    <label class="student-stat-label d-block mb-1" for="class_id">Lọc theo lớp</label>
                    <select id="class_id" name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Tất cả các lớp</option>
                        <?php foreach ($classes as $c): ?>
                            <?php $cid = (int) ($c['id'] ?? 0); ?>
                            <option value="<?= $cid ?>" <?= $selectedClassId === $cid ? 'selected' : '' ?>>
                                <?= $e($c['class_name'] ?? ('Lớp #' . $cid)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="mb-3">
        <h2 class="student-section-title mb-0">Chi tiết điểm số</h2>
        <div class="small text-secondary">Kết quả các bài kiểm tra và ghi chú từ giáo viên</div>
    </div>

    <?php if ($scores === []): ?>
        <div class="empty-state">
            <div class="fw-semibold mb-1">Chưa có dữ liệu điểm</div>
            <div class="small">Hiện chưa có bài kiểm tra nào được nhập điểm cho học viên này.</div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col">Lớp</th>
                        <th scope="col">Bài kiểm tra</th>
                        <th scope="col" class="text-center">Điểm số</th>
                        <th scope="col">Ngày nhập / Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($scores as $i => $row): ?>
                        <?php
                        $scoreVal = $row['score'] ?? '—';
                        $noteOrDate = $row['note'] ?? $row['exam_date'] ?? $row['created_at'] ?? '—';
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= $e($row['class_name'] ?? '—') ?></td>
                            <td class="fw-semibold"><?= $e($row['exam_name'] ?? '—') ?></td>
                            <td class="text-center fw-semibold"><?= $e((string) $scoreVal) ?></td>
                            <td class="text-secondary"><?= $e((string) $noteOrDate) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>