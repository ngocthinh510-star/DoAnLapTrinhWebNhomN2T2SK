<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-1">Lớp phụ trách</h4>
        <p class="text-secondary small mb-0">Danh sách các lớp được phân công giảng dạy và lịch học tương ứng</p>
    </div>
    <span class="badge bg-primary-subtle text-primary fs-6">
        Tổng số lớp: <?= count($classes) ?>
    </span>
</div>

<?php if (empty($classes)): ?>
    <div class="card-clean p-4 text-center text-secondary">
        Hiện tại bạn chưa được phân công giảng dạy lớp nào.
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($classes as $cls): ?>
            <?php
            $cid         = (int) $cls['id'];
            $classScheds = $schedulesByClass[$cid] ?? [];
            ?>
            <div class="col-md-6">
                <div class="card-clean p-3 h-100 d-flex flex-column">
                    <div class="mb-2">
                        <h5 class="fw-bold mb-1"><?= $e($cls['class_name']) ?></h5>
                        <?php if (!empty($cls['course_name'])): ?>
                            <div class="text-secondary small">Khóa học: <?= $e($cls['course_name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3 flex-grow-1">
                        <div class="fw-semibold small text-dark mb-1">Lịch dạy:</div>
                        <?php if (empty($classScheds)): ?>
                            <span class="text-muted small fst-italic">Chưa có lịch dạy cụ thể.</span>
                        <?php else: ?>
                            <ul class="list-unstyled mb-0 small">
                                <?php foreach ($classScheds as $s): ?>
                                    <li class="mb-1">
                                        <strong><?= $e($dayNames[(int) $s['day_of_week']] ?? ('Thứ ' . $s['day_of_week'])) ?></strong>:
                                        <?= $e($s['start_time']) ?> - <?= $e($s['end_time']) ?>
                                        (Phòng <?= $e($s['room']) ?>)
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2 mt-auto">
                        <a href="<?= $e($baseUrl . 'index.php?controller=teacher&action=attendance&class_id=' . $cid) ?>" class="btn btn-sm btn-outline-primary">
                            Điểm danh
                        </a>
                        <a href="<?= $e($baseUrl . 'index.php?controller=teacher&action=scores&id=' . $cid) ?>" class="btn btn-sm btn-primary">
                            Nhập điểm
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>