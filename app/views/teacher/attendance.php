<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$baseUrl = isset($baseUrl) && is_string($baseUrl) && $baseUrl !== ''
    ? rtrim($baseUrl, '/') . '/'
    : (defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '');

$classes         = is_array($classes ?? null) ? $classes : [];
$students        = is_array($students ?? null) ? $students : [];
$attendances     = is_array($attendances ?? null) ? $attendances : [];
$selectedClassId = isset($selectedClassId) ? (int) $selectedClassId : 0;
$date            = (string) ($attendanceDate ?? $date ?? date('Y-m-d'));
$csrfField       = class_exists('CsrfMiddleware') && method_exists('CsrfMiddleware', 'field')
    ? CsrfMiddleware::field()
    : '<input type="hidden" name="csrf_token" value="' . $e((string) ($_SESSION['csrf_token'] ?? '')) . '">';

$statusMap = [
    'present' => ['Có mặt', 'student-status is-success'],
    'late'    => ['Đi muộn', 'student-status is-warning'],
    'absent'  => ['Vắng', 'student-status is-danger'],
];
$flash = is_array($flash ?? null) ? $flash : null;
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">KHÔNG GIAN GIẢNG DẠY</div>
        <h1 class="student-title mb-1">Điểm danh lớp học</h1>
        <p class="student-subtitle mb-0">Ghi nhận trạng thái chuyên cần của học viên theo ngày.</p>
    </div>
    <span class="student-meta-pill"><?= $e($date) ?></span>
</div>

<?php if (!empty($flash['message'])): ?>
    <?php $flashType = in_array($flash['type'] ?? '', ['success', 'danger', 'warning', 'info'], true) ? $flash['type'] : 'info'; ?>
    <div class="alert alert-<?= $e($flashType) ?>" role="status"><?= $e($flash['message']) ?></div>
<?php endif; ?>

<section class="card-clean p-3 p-lg-4 mb-4">
    <form method="GET" action="<?= $e($baseUrl . 'index.php') ?>" class="row g-2 align-items-end">
        <input type="hidden" name="controller" value="teacher">
        <input type="hidden" name="action" value="attendance">
        <div class="col-12 col-md-5">
            <label class="form-label small text-secondary mb-1" for="class_id">Chọn lớp</label>
            <select id="class_id" name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Chọn lớp phụ trách --</option>
                <?php foreach ($classes as $c): ?>
                    <?php $cid = (int) ($c['id'] ?? 0); ?>
                    <option value="<?= $cid ?>" <?= $selectedClassId === $cid ? 'selected' : '' ?>>
                        <?= $e($c['class_name'] ?? ('Lớp #' . $cid)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label small text-secondary mb-1" for="date">Ngày điểm danh</label>
            <input type="date" id="date" name="date" class="form-control form-control-sm" value="<?= $e($date) ?>">
        </div>
        <div class="col-12 col-md-3">
            <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Tải danh sách</button>
        </div>
    </form>
</section>

<section class="card-clean p-3 p-lg-4">
    <?php if ($students === []): ?>
        <div class="empty-state">
            <div class="fw-semibold mb-1">Chưa có danh sách học viên</div>
            <div class="small">Hãy chọn lớp và ngày điểm danh ở phía trên.</div>
        </div>
    <?php else: ?>
        <form method="POST" action="<?= $e($baseUrl . 'index.php?controller=teacher&action=saveAttendance') ?>">
            <?= $csrfField ?>
            <input type="hidden" name="class_id" value="<?= $selectedClassId ?>">
            <input type="hidden" name="attendance_date" value="<?= $e($date) ?>">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-3">
                    <thead>
                        <tr>
                            <th scope="col">STT</th>
                            <th scope="col">Học viên</th>
                            <th scope="col">Trạng thái hiện tại</th>
                            <th scope="col">Cập nhật</th>
                            <th scope="col">Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $i => $st): ?>
                            <?php
                            $sid = (int) ($st['id'] ?? $st['student_id'] ?? 0);
                            $cur = (string) ($attendances[$sid]['status'] ?? $st['status'] ?? 'present');
                            $note = (string) ($attendances[$sid]['note'] ?? $st['note'] ?? '');
                            [$label, $statusClass] = $statusMap[$cur] ?? ['Chưa rõ', 'student-status'];
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= $e($st['full_name'] ?? ('Học viên #' . $sid)) ?></td>
                                <td><span class="<?= $e($statusClass) ?>"><?= $e($label) ?></span></td>
                                <td>
                                    <select name="attendance[<?= $sid ?>][status]" class="form-select form-select-sm">
                                        <option value="present" <?= $cur === 'present' ? 'selected' : '' ?>>Có mặt</option>
                                        <option value="late" <?= $cur === 'late' ? 'selected' : '' ?>>Đi muộn</option>
                                        <option value="absent" <?= $cur === 'absent' ? 'selected' : '' ?>>Vắng</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="attendance[<?= $sid ?>][note]" class="form-control form-control-sm"
                                           value="<?= $e($note) ?>" placeholder="Ghi chú (nếu có)">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-sm px-4">Lưu điểm danh</button>
            </div>
        </form>
    <?php endif; ?>
</section>
