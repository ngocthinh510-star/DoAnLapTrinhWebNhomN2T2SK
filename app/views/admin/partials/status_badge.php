<?php
declare(strict_types=1);

$statusValue = strtolower(trim((string) ($status ?? '')));

if ($statusValue === 'active') {
    $badgeClass = 'bg-primary-subtle text-primary border border-primary-subtle';
    $badgeText  = 'Hoạt động (active)';
} elseif ($statusValue === 'locked') {
    $badgeClass = 'bg-secondary-subtle text-secondary border border-secondary-subtle';
    $badgeText  = 'Đã khóa (locked)';
} else {
    $badgeClass = 'bg-light text-muted border';
    $badgeText  = $statusValue !== '' ? $statusValue : 'Không rõ';
}
?>
<span class="badge rounded-pill px-2 py-1 <?= htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8') ?>">
    <?= htmlspecialchars($badgeText, ENT_QUOTES, 'UTF-8') ?>
</span>