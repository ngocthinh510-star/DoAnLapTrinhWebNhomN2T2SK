<?php var_dump($flash ?? null, $_SESSION); ?>
<p><a href="index.php?controller=admin&action=createUser">+ Thêm tài khoản mới</a></p>

<?php if (!empty($_SESSION['flash'])): ?>
    <?php
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    if (isset($flash['message'])) {
        $color = (($flash['type'] ?? '') === 'success') ? 'green' : 'red';
        echo '<p style="color:' . $color . ';"><strong>' . htmlspecialchars((string)$flash['message']) . '</strong></p>';
    } else {
        foreach ($flash as $type => $msg) {
            $color = ($type === 'success') ? 'green' : 'red';
            echo '<p style="color:' . $color . ';"><strong>' . htmlspecialchars((string)$msg) . '</strong></p>';
        }
    }
    ?>
<?php endif; ?>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ID</th><th>Username</th><th>Họ tên</th><th>Role</th><th>Trạng thái</th><th>Hành động</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['full_name']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>
        <td><?= htmlspecialchars($u['status']) ?></td>
        <td>
            <a href="index.php?controller=admin&action=editUser&id=<?= (int)$u['id'] ?>">Sửa</a> |
            <?php if ($u['status'] === 'active'): ?>
                <form method="post" action="index.php?controller=admin&action=lockUser" style="display:inline;">
                    <?= $csrfField ?? CsrfMiddleware::field() ?>
                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                    <button type="submit">Khóa</button>
                </form>
            <?php else: ?>
                <form method="post" action="index.php?controller=admin&action=unlockUser" style="display:inline;">
                    <?= $csrfField ?? CsrfMiddleware::field() ?>
                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                    <button type="submit">Mở khóa</button>
                </form>
            <?php endif; ?>
            |
            <form method="post" action="index.php?controller=admin&action=resetPassword" style="display:inline;">
                <?= $csrfField ?? CsrfMiddleware::field() ?>
                <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                <button type="submit">Reset Pass</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>