<?php
declare(strict_types=1);

$flash = $_SESSION['flash'] ?? null;
if (isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}

if (!is_array($flash) || empty($flash['message'])) {
    return;
}

$rawType   = (string) ($flash['type'] ?? 'info');
$alertType = match ($rawType) {
    'success' => 'success',
    'danger', 'error' => 'danger',
    'warning' => 'warning',
    default   => 'primary',
};
?>
<div class="alert alert-<?= htmlspecialchars($alertType, ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars((string) $flash['message'], ENT_QUOTES, 'UTF-8') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
</div>