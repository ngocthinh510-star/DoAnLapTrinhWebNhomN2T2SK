<?php
declare(strict_types=1);

$baseUrl         = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$classes         = $classes ?? [];
$selectedClassId = (int) ($selectedClassId ?? 0);
$examName        = (string) ($examName ?? '');
$students        = $students ?? [];
$oldScores       = $oldScores ?? [];
$savedEntries    = $savedEntries ?? [];
$showList        = !empty($showList);
$flashSuccess    = $flashSuccess ?? null;
$flashError      = $flashError ?? null;

$csrfField = class_exists('CsrfMiddleware') && method_exists('CsrfMiddleware', 'field')
    ? CsrfMiddleware::field()
    : '<input type="hidden" name="csrf_token" value="' . htmlspecialchars((string) ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8') . '">';

$formatScore = static function ($val): string {
    if ($val === null || $val === '') {
        return '';
    }
    $normalized = str_replace(',', '.', trim((string) $val));
    if (!is_numeric($normalized)) {
        return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
    }
    return number_format((float) $normalized, 2, ',', '');
};

$examColumnLabel = $examName !== ''
    ? mb_strtoupper($examName, 'UTF-8') . ' (0 – 10)'
    : 'ĐIỂM BÀI KIỂM TRA (0 – 10)';
?>

<style>
    .scores-card {
        background: #ffffff;
        border: 1px solid #dfe6dc;
        border-radius: 14px;
    }
    .scores-table thead th {
        background: #eef3ec;
        color: #2d4f3e;
        font-size: 0.78rem;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        border-bottom: 1px solid #d5dfd2;
    }
    .score-preview-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        background: #eef5f0;
        color: #1e3529;
        font-weight: 700;
        font-size: 0.875rem;
        border: 1px solid #cfe0d5;
    }
    .center-toast-backdrop {
        position: fixed;
        inset: 0;
        z-index: 2050;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(30, 53, 41, 0.18);
        backdrop-filter: blur(2px);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.22s ease;
    }
    .center-toast-backdrop.is-visible {
        opacity: 1;
        pointer-events: auto;
    }
    .center-toast-card {
        min-width: 320px;
        max-width: 440px;
        background: #ffffff;
        border: 1px solid #cfe0d5;
        border-left: 5px solid #2d4f3e;
        border-radius: 14px;
        padding: 1.15rem 1.4rem;
        box-shadow: 0 18px 45px rgba(30, 53, 41, 0.22);
        display: flex;
        align-items: center;
        gap: 0.95rem;
        transform: translateY(10px) scale(0.97);
        transition: transform 0.22s ease;
    }
    .center-toast-backdrop.is-visible .center-toast-card {
        transform: translateY(0) scale(1);
    }
    .center-toast-icon {
        width: 42px;
        height: 42px;
        border-radius: 999px;
        background: #e8f2ec;
        color: #2d4f3e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .center-toast-title {
        margin: 0;
        font-weight: 700;
        font-size: 1.05rem;
        color: #1e3529;
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: #1e3529;">Nhập điểm kiểm tra</h1>
        <p class="text-secondary mb-0">Cập nhật điểm số (thang điểm 0 – 10) cho học viên trong lớp phụ trách</p>
    </div>
    <a href="<?= htmlspecialchars($baseUrl . 'index.php?controller=teacher&action=schedule', ENT_QUOTES, 'UTF-8') ?>"
       class="btn btn-outline-secondary btn-sm">
        Quay lại lịch dạy
    </a>
</div>

<?php if (!empty($flashError)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars((string) $flashError, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
<?php endif; ?>

<form method="GET" action="<?= htmlspecialchars($baseUrl . 'index.php', ENT_QUOTES, 'UTF-8') ?>" class="scores-card p-3 p-md-4 mb-3">
    <input type="hidden" name="controller" value="teacher">
    <input type="hidden" name="action" value="scores">
    <input type="hidden" name="show_list" value="1">
    <div class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label fw-semibold">Lớp học phụ trách <span class="text-danger">*</span></label>
            <select name="class_id" class="form-select" required>
                <option value="">-- Chọn lớp học --</option>
                <?php foreach ($classes as $cls): ?>
                    <?php $cid = (int) ($cls['id'] ?? 0); ?>
                    <option value="<?= $cid ?>" <?= $cid === $selectedClassId ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string) ($cls['class_name'] ?? ('Lớp #' . $cid)), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Tên bài kiểm tra <span class="text-danger">*</span></label>
            <input type="text" name="exam_name" class="form-control"
                   value="<?= htmlspecialchars($examName, ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Ví dụ: Kiểm tra 15 phút" required>
        </div>
        <div class="col-md-3 d-grid">
            <button type="submit" class="btn btn-outline-dark">Hiển thị danh sách</button>
        </div>
    </div>
</form>

<form method="POST"
      action="<?= htmlspecialchars($baseUrl . 'index.php?controller=teacher&action=saveScores', ENT_QUOTES, 'UTF-8') ?>"
      id="scoresSaveForm"
      class="scores-card p-3 p-md-4 mb-3">
    <?= $csrfField ?>
    <input type="hidden" name="class_id" value="<?= $selectedClassId ?>">

    <div class="row g-3 align-items-center mb-3">
        <div class="col-md-5">
            <label class="form-label fw-semibold">Tên bài kiểm tra <span class="text-danger">*</span></label>
            <input type="text" name="exam_name" class="form-control"
                   value="<?= htmlspecialchars($examName, ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Kiểm tra 15 phút" required>
        </div>
        <div class="col-md-7 small text-secondary">
            <div>Quy định: Nhập điểm từ <strong>0</strong> đến <strong>10</strong>.</div>
            <div>Mỗi lần bấm <strong>Lưu bảng điểm</strong> sẽ tạo thêm 1 lần lưu mới vào danh sách.</div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table scores-table align-middle mb-3">
            <thead>
                <tr>
                    <th style="width: 80px;">STT</th>
                    <th>Họ và tên học viên</th>
                    <th style="width: 280px;"><?= htmlspecialchars($examColumnLabel, ENT_QUOTES, 'UTF-8') ?> <span class="text-danger">*</span></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $idx => $st): ?>
                        <?php
                        $sid      = (int) ($st['student_id'] ?? $st['id'] ?? 0);
                        $sname    = (string) ($st['full_name'] ?? '');
                        $rawScore = $st['score'] ?? ($oldScores[$sid] ?? '');
                        $display  = $formatScore($rawScore);
                        $inputVal = $rawScore === null ? '' : str_replace(',', '.', trim((string) $rawScore));
                        ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($sname, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($display !== ''): ?>
                                        <span class="score-preview-badge flex-shrink-0"><?= htmlspecialchars($display, ENT_QUOTES, 'UTF-8') ?> / 10</span>
                                    <?php endif; ?>
                                    <input type="text"
                                           inputmode="decimal"
                                           name="scores[<?= $sid ?>]"
                                           class="form-control"
                                           value="<?= htmlspecialchars($display !== '' ? $display : $inputVal, ENT_QUOTES, 'UTF-8') ?>"
                                           placeholder="0,00 - 10,00">
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-secondary py-4">
                            Chọn lớp học và bấm <strong>Hiển thị danh sách</strong> để xem và nhập điểm.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn px-4 py-2 fw-semibold text-white" style="background-color: #2d4f3e;">
            Lưu bảng điểm
        </button>
    </div>
</form>

<div class="scores-card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h6 fw-bold mb-0" style="color: #1e3529;">Danh sách điểm đã lưu của lớp</h2>
        <span class="small text-secondary"><?= count($savedEntries) ?> lần lưu</span>
    </div>

    <?php if (!empty($savedEntries)): ?>
        <div class="accordion" id="savedScoresAccordion">
            <?php foreach ($savedEntries as $i => $entry): ?>
                <?php
                $collapseId = 'savedScoreCollapse_' . $i;
                $isOpen     = $showList ? true : ($i === 0);
                $entryExam  = (string) ($entry['exam_name'] ?? 'Bài kiểm tra');
                $createdAt  = (string) ($entry['created_at'] ?? '');
                $items      = is_array($entry['items'] ?? null) ? $entry['items'] : [];
                ?>
                <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button <?= $isOpen ? '' : 'collapsed' ?> py-2 px-3 bg-light"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?= $collapseId ?>"
                                aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
                            <span class="fw-semibold me-2"><?= htmlspecialchars($entryExam, ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="badge text-bg-secondary"><?= htmlspecialchars($createdAt, ENT_QUOTES, 'UTF-8') ?></span>
                        </button>
                    </h3>
                    <div id="<?= $collapseId ?>" class="accordion-collapse collapse <?= $isOpen ? 'show' : '' ?>">
                        <div class="accordion-body py-2 px-3">
                            <ul class="list-group list-group-flush">
                                <?php foreach ($items as $it): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                                        <span><?= htmlspecialchars((string) ($it['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="score-preview-badge"><?= htmlspecialchars($formatScore($it['score'] ?? ''), ENT_QUOTES, 'UTF-8') ?> / 10</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-secondary small mb-0">
            Chưa có bản ghi điểm nào được lưu. Bấm <strong>Lưu bảng điểm</strong> để tạo lần lưu mới.
        </p>
    <?php endif; ?>
</div>

<script>
window.showCenterSuccessStickyToast = function (titleText) {
    var old = document.getElementById('centerSuccessToast');
    if (old) {
        old.remove();
    }

    var backdrop = document.createElement('div');
    backdrop.id = 'centerSuccessToast';
    backdrop.className = 'center-toast-backdrop';
    backdrop.setAttribute('role', 'dialog');
    backdrop.setAttribute('aria-modal', 'true');
    backdrop.setAttribute('aria-live', 'polite');

    backdrop.innerHTML =
        '<div class="center-toast-card">' +
            '<div class="center-toast-icon">&#10003;</div>' +
            '<div class="d-flex align-items-center justify-content-between gap-3 flex-grow-1">' +
                '<p class="center-toast-title"></p>' +
                '<button type="button" class="btn-close" aria-label="Đóng" id="closeCenterToastBtn"></button>' +
            '</div>' +
        '</div>';

    backdrop.querySelector('.center-toast-title').textContent = titleText || 'Lưu điểm thành công.';
    document.body.appendChild(backdrop);

    requestAnimationFrame(function () {
        backdrop.classList.add('is-visible');
    });

    function closeToast() {
        backdrop.classList.remove('is-visible');
        setTimeout(function () {
            if (backdrop.parentNode) {
                backdrop.remove();
            }
        }, 220);
    }

    backdrop.querySelector('#closeCenterToastBtn').addEventListener('click', closeToast);
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) {
            closeToast();
        }
    });
};

document.addEventListener('DOMContentLoaded', function () {
    <?php if (!empty($flashSuccess)): ?>
    window.showCenterSuccessStickyToast(
        <?= json_encode((string) $flashSuccess, JSON_UNESCAPED_UNICODE) ?>
    );
    <?php endif; ?>
});
</script>