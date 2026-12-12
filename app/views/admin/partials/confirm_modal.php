<?php
declare(strict_types=1);

$baseUrl   = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
$csrfField = class_exists('CsrfMiddleware') && method_exists('CsrfMiddleware', 'field')
    ? CsrfMiddleware::field()
    : '<input type="hidden" name="csrf_token" value="' . htmlspecialchars((string) ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8') . '">';
?>
<div class="modal fade" id="adminConfirmModal" tabindex="-1" aria-labelledby="adminConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="adminConfirmModalLabel">Xác nhận thao tác</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0" id="adminConfirmModalMessage">Bạn có chắc chắn muốn thực hiện thao tác này không?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Hủy</button>
                <form method="POST" id="adminConfirmModalForm" action="" class="m-0">
                    <?= $csrfField ?>
                    <button type="submit" class="btn btn-primary" id="adminConfirmModalSubmit">Xác nhận</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('adminConfirmModal');
    if (!modalEl) return;

    const baseUrl   = <?= json_encode($baseUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const titleEl   = document.getElementById('adminConfirmModalLabel');
    const messageEl = document.getElementById('adminConfirmModalMessage');
    const formEl    = document.getElementById('adminConfirmModalForm');
    const submitEl  = document.getElementById('adminConfirmModalSubmit');

    modalEl.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        const action  = trigger.getAttribute('data-action') || '';
        const id      = trigger.getAttribute('data-id') || '';
        const title   = trigger.getAttribute('data-title') || 'Xác nhận thao tác';
        const message = trigger.getAttribute('data-message') || 'Bạn có chắc chắn muốn thực hiện thao tác này không?';
        const btnText = trigger.getAttribute('data-btn-text') || 'Xác nhận';
        const btnTone = trigger.getAttribute('data-btn-tone') || 'danger';

        titleEl.textContent   = title;
        messageEl.textContent = message;
        submitEl.textContent  = btnText;
        submitEl.className    = 'btn btn-' + btnTone;

        const idParam = id !== '' ? '&id=' + encodeURIComponent(id) : '';
        formEl.setAttribute('action', baseUrl + 'index.php?controller=admin&action=' + encodeURIComponent(action) + idParam);
    });
});
</script>