<h2>Thêm User Mới (Test)</h2>
<p><a href="index.php?controller=admin&action=users">← Quay lại danh sách</a></p>

<?php if (!empty($errors) && is_array($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars((string)$err, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="index.php?controller=admin&action=storeUser">
    <?= $csrfField ?? CsrfMiddleware::field() ?>
    <p>Username: <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? 'nana', ENT_QUOTES, 'UTF-8') ?>"></p>
    <p>Password: <input type="password" name="password" value="Admin@123"></p>
    <p>Nhập lại Password: <input type="password" name="confirm_password" value="Admin@123"></p>
    <p>Họ tên: <input type="text" name="full_name" value="<?= htmlspecialchars($old['full_name'] ?? 'Nguyễn Linh Giang', ENT_QUOTES, 'UTF-8') ?>"></p>
    <p>Email: <input type="text" name="email" value="<?= htmlspecialchars($old['email'] ?? 'nana@gmail.com', ENT_QUOTES, 'UTF-8') ?>"></p>
    <p>SĐT (Teacher/Parent): <input type="text" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '0978778463', ENT_QUOTES, 'UTF-8') ?>"></p>
    <p>Role:
        <select name="role">
            <option value="teacher">Teacher</option>
            <option value="student">Student</option>
            <option value="parent">Parent</option>
            <option value="admin">Admin</option>
        </select>
    </p>
    <p>Ngày sinh (Student): <input type="date" name="date_of_birth" value="<?= htmlspecialchars($old['date_of_birth'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></p>
    <p>Parent ID (Student - tùy chọn): <input type="text" name="parent_id" value="<?= htmlspecialchars($old['parent_id'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></p>
    <button type="submit">Lưu</button>
</form>