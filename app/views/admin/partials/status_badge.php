<?php
declare(strict_types=1);

$status = strtolower(trim((string) ($status ?? $value ?? '')));

$map = [
    'active'    => ['Hoạt động', 'student-status is-success'],
    'enabled'   => ['Hoạt động', 'student-status is-success'],
    'paid'      => ['Đã nộp', 'student-status is-success'],
    'present'   => ['Có mặt', 'student-status is-success'],
    'pending'   => ['Chờ xử lý', 'student-status is-warning'],
    'unpaid'    => ['Chưa nộp', 'student-status is-warning'],
    'late'      => ['Đi muộn', 'student-status is-warning'],
    'inactive'  => ['Ngừng hoạt động', 'student-status is-danger'],
    'disabled'  => ['Đã khóa', 'student-status is-danger'],
    'absent'    => ['Vắng', 'student-status is-danger'],
    'cancelled' => ['Đã hủy', 'student-status is-danger'],
];

[$label, $class] = $map[$status] ?? [
    $status !== '' ? ucfirst($status) : '—',
    'student-status',
];
?>
<span class="<?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>