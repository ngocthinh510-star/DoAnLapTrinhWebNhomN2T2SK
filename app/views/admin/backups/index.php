<?php
$csrf_token = (string) ($csrf_token ?? ($_SESSION['csrf_token'] ?? ''));
$files      = (isset($files) && is_array($files)) ? $files : [];
$settings   = (isset($settings) && is_array($settings)) ? $settings : [];
$filters    = (isset($filters) && is_array($filters)) ? $filters : [];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Sao lưu</h3>
        <p class="text-muted mb-0">
            Tra cứu lịch sử và quản lý các bản sao lưu hệ thống (tự động xóa sau <strong><?= (int) ($settings['retention_days'] ?? 90) ?> ngày</strong>).
        </p>
    </div>
    <form method="POST" action="index.php?controller=admin&action=createBackup">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <button type="submit" class="btn btn-primary">+ Tạo bản sao lưu ngay</button>
    </form>
</div>

<!-- Tra cứu lịch sử các lần sao lưu -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0">Lịch sử các bản sao lưu (<?= count($files) ?>)</h6>

        <form method="GET" action="index.php" class="d-flex flex-wrap gap-2">
            <input type="hidden" name="controller" value="admin">
            <input type="hidden" name="action" value="backups">

            <input type="text" name="keyword" class="form-control form-control-sm" style="width: 180px;"
                   placeholder="Tìm tên file..." value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>">

            <input type="date" name="date" class="form-control form-control-sm" style="width: 145px;"
                   value="<?= htmlspecialchars($filters['date'] ?? '') ?>">

            <select name="status" class="form-select form-select-sm" style="width: 135px;">
                <option value="">Tất cả trạng thái</option>
                <option value="Thành công" <?= ($filters['status'] ?? '') === 'Thành công' ? 'selected' : '' ?>>Thành công</option>
            </select>

            <button type="submit" class="btn btn-sm btn-primary">Lọc</button>
            <a href="index.php?controller=admin&action=backups" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Tên file</th>
                        <th>Dung lượng</th>
                        <th>Thời gian tạo</th>
                        <th>Loại sao lưu</th>
                        <th>Trạng thái</th>
                        <th>Tự xóa sau</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($files)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Không có bản sao lưu nào phù hợp. Hãy bấm <strong>+ Tạo bản sao lưu ngay</strong>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($files as $f): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-primary"><?= htmlspecialchars($f['name']) ?></td>
                                <td><?= number_format($f['size'] / 1024, 2) ?> KB</td>
                                <td><?= date('d/m/Y H:i:s', $f['created_at']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($f['type']) ?></span></td>
                                <td><span class="badge bg-success"><?= htmlspecialchars($f['status']) ?></span></td>
                                <td>Còn <?= (int) $f['remaining_days'] ?> ngày</td>
                                <td class="text-end pe-4">
                                    <a href="index.php?controller=admin&action=downloadBackup&file=<?= urlencode($f['name']) ?>"
                                       class="btn btn-sm btn-outline-primary">Tải về</a>
                                    <form method="POST" action="index.php?controller=admin&action=restoreBackup"
                                          class="d-inline"
                                          onsubmit="return confirm('Phục hồi CSDL từ bản <?= htmlspecialchars($f['name']) ?>? Dữ liệu hiện tại sẽ bị ghi đè.');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="file" value="<?= htmlspecialchars($f['name']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Phục hồi</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>