<?php
declare(strict_types=1);

$e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$base = $baseUrl ?? '';

$scores = $scores ?? [
    [
        'id'         => 1,
        'class_id'   => 1,
        'class_name' => 'Lớp A1',
        'exam_name'  => 'Kiểm tra 15 phút',
        'score'      => 8.50,
    ],
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kết quả học tập</h4>
        <p class="text-secondary small mb-0">Bảng điểm các bài kiểm tra theo từng lớp học</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge text-bg-light border text-primary px-3 py-2">Thang điểm 10</span>
        <a href="<?= $e($base) ?>index.php?controller=student&action=schedule" class="btn btn-outline-primary btn-sm">Thời khóa biểu</a>
        <a href="<?= $e($base) ?>index.php?controller=student&action=tuitions" class="btn btn-outline-secondary btn-sm">Học phí</a>
    </div>
</div>

<div class="card-clean p-3 p-lg-4">
    <?php if (empty($scores)): ?>
        <div class="text-center py-5 text-secondary">
            <p class="fw-semibold mb-1">Chưa có dữ liệu điểm số.</p>
            <p class="small mb-0">Điểm sẽ hiển thị ngay sau khi giáo viên cập nhật kết quả bài kiểm tra.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;" class="text-center">STT</th>
                        <th>Lớp học</th>
                        <th>Bài kiểm tra</th>
                        <th style="width: 150px;" class="text-center">Điểm số</th>
                        <th style="width: 150px;" class="text-center">Đánh giá</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($scores as $index => $row): ?>
                        <?php
                        $scoreNum = (float) ($row['score'] ?? 0);
                        $isPass   = $scoreNum >= 5.0;
                        ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td class="fw-semibold text-primary">
                                <?= $e($row['class_name'] ?? '') ?>
                                <?php if (!empty($row['course_name'])): ?>
                                    <div class="small text-secondary fw-normal"><?= $e($row['course_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= $e($row['exam_name'] ?? '') ?></td>
                            <td class="text-center fw-bold fs-6"><?= number_format($scoreNum, 2) ?></td>
                            <td class="text-center">
                                <?php if ($isPass): ?>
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