<h3>Sửa User #<?= $user['id'] ?? '' ?></h3>
<?php if (!empty($errors)): ?><pre style="color:red"><?php print_r($errors); ?></pre><?php endif; ?>
<form method="POST" action="index.php?controller=admin&action=updateUser">
    <?= $csrfField ?? CsrfMiddleware::field() ?> value="<?= htmlspecialchars($csrf_token ?? '') ?>">
    <input type="hidden" name="id" value="<?= $user['id'] ?? '' ?>">
    <p>Username: <b><?= htmlspecialchars($user['username'] ?? '') ?></b> (Role: <?= htmlspecialchars($user['role'] ?? '') ?>)</p>
    <p>Họ tên: <input name="full_name" value="<?= htmlspecialchars($old['full_name'] ?? $user['full_name'] ?? '') ?>"></p>
    <p>Email: <input name="email" value="<?= htmlspecialchars($old['email'] ?? $user['email'] ?? '') ?>"></p>
    <p>SĐT: <input name="phone" value="<?= htmlspecialchars($old['phone'] ?? $user['phone'] ?? '') ?>"></p>
    <p>Chuyên môn (Teacher): <input name="specialization" value="<?= htmlspecialchars($old['specialization'] ?? $user['specialization'] ?? '') ?>"></p>
    <p>Địa chỉ (Parent): <input name="address" value="<?= htmlspecialchars($old['address'] ?? $user['address'] ?? '') ?>"></p>
    <p>Ngày sinh (Student): <input type="date" name="date_of_birth" value="<?= htmlspecialchars($old['date_of_birth'] ?? $user['date_of_birth'] ?? '') ?>"></p>
    <p>Parent ID (Student): <input name="parent_id" value="<?= htmlspecialchars($old['parent_id'] ?? $user['parent_id'] ?? '') ?>"></p>
    <button type="submit">Cập nhật</button>
</form>