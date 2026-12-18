<?php
declare(strict_types=1);

$e = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$scores = is_array($scores ?? null) ? $scores : [];
$studentIcon = static function (string $name): string {
    $icons = [
        'chart' => '<path d="M4 19V5M4 19h16"/><path d="m7 15 3-4 3 2 5-7"/><path d="M18 6h-3m3 0v3"/>',
        'clipboard' => '<rect x="6" y="5" width="12" height="16" rx="2"/><path d="M9 5.5V4h6v1.5M9 11h6M9 15h6"/>',
        'check' => '<path d="M20 7 10 17l-5-5"/><circle cx="12" cy="12" r="9"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'x' => '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/>',
        'trend' => '<path d="M3 17 9 11l4 4 8-9"/><path d="M15 6h6v6"/>',
        'filter' => '<path d="M4 5h16l-6.5 7.5v5L10.5 19v-6.5L4 5Z"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h7"/>',
        'calendar-x' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m6 4 4 4m0-4-4 4"/>',
        'wallet' => '<rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9h18m-5 5h2"/>',
        'receipt' => '<path d="M6 3 8 5l4-2 4 2 2-2v18l-2-2-4 2-4-2-2 2V3Z"/><path d="M9 9h6m-6 4h6"/>',
    ];
    $paths = $icons[$name] ?? $icons['clipboard'];
    return '<svg class="student-inline-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$paths.'</svg>';
};
?>

<div class="student-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="student-eyebrow mb-2">KẾT QUẢ HỌC TẬP</div>
        <h1 class="student-title mb-1">Kết quả học tập</h1>
        <p class="student-subtitle mb-0">Theo dõi điểm số và kết quả các bài kiểm tra của bạn.</p>
    </div>
    <span class="student-meta-pill">Thang điểm 10</span>
</div>

<?php
$scoreCount = count($scores);
$scoreValues = array_map(static fn ($row): float => (float) ($row['score'] ?? 0), $scores);
$averageScore = $scoreCount > 0 ? array_sum($scoreValues) / $scoreCount : null;
$passedCount = count(array_filter($scoreValues, static fn (float $score): bool => $score >= 5));
?>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-4">
        <div class="student-stat">
            <div class="student-stat-label mb-2">Bài kiểm tra đã có điểm</div>
            <div class="student-stat-value"><?= $scoreCount ?></div>
            <div class="small text-secondary mt-1">Theo dữ liệu hiện có</div>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="student-stat">
            <div class="student-stat-label mb-2">Điểm trung bình</div>
            <div class="student-stat-value"><?= $averageScore !== null ? number_format($averageScore, 2) : '—' ?></div>
            <div class="small text-secondary mt-1">Trên thang điểm 10</div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="student-stat">
            <div class="student-stat-label mb-2">Số bài đạt</div>
            <div class="student-stat-value"><?= $passedCount ?></div>
            <div class="small text-secondary mt-1">Từ 5,0 điểm trở lên</div>
        </div>
    </div>
</div>

<section class="card-clean p-3 p-lg-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="student-stat-icon"><?= $studentIcon('chart') ?></span>
        <div>
            <h2 class="student-section-title mb-0">Bảng điểm chi tiết</h2>
            <div class="small text-secondary">Kết quả do giáo viên cập nhật</div>
        </div>
    </div>

    <?php if ($scoreCount === 0): ?>
        <div class="empty-state">
            <?= $studentIcon('clipboard') ?>
            <div class="fw-semibold mb-1">Chưa có dữ liệu điểm số</div>
            <div class="small">Điểm sẽ hiển thị tại đây sau khi giáo viên cập nhật kết quả kiểm tra.</div>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr>
                    <th class="text-center" style="width:64px">STT</th>
                    <th>Lớp học</th>
                    <th>Bài kiểm tra</th>
                    <th class="text-center" style="width:130px">Điểm số</th>
                    <th class="text-center" style="width:130px">Đánh giá</th>
                </tr></thead>
                <tbody>
                <?php foreach ($scores as $index => $row): ?>
                    <?php $score = (float) ($row['score'] ?? 0); $passed = $score >= 5; ?>
                    <tr>
                        <td class="text-center text-secondary"><?= $index + 1 ?></td>
                        <td class="fw-semibold"><?= $e($row['class_name'] ?? '—') ?></td>
                        <td><?= $e($row['exam_name'] ?? '—') ?></td>
                        <td class="text-center fw-bold"><?= number_format($score, 2) ?></td>
                        <td class="text-center"><span class="student-status <?= $passed ? 'is-success' : 'is-danger' ?>"><?= $passed ? 'Đạt' : 'Chưa đạt' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
