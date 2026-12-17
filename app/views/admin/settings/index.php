<?php
$tab = $activeTab ?? 'notification';
$s = $settings ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Cấu hình hệ thống</h3>
        <p class="text-muted mb-0">Quản lý kênh thông báo, các mẫu thông báo tự động và thông tin chung của trung tâm.</p>
    </div>
</div>

<!-- Thanh Tab -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'notification' ? 'active fw-semibold' : '' ?>"
           href="index.php?controller=admin&action=settings&tab=notification">
            Thông báo & Mẫu tin
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'website' ? 'active fw-semibold' : '' ?>"
           href="index.php?controller=admin&action=settings&tab=website">
            Thông tin Website
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab === 'general' ? 'active fw-semibold' : '' ?>"
           href="index.php?controller=admin&action=settings&tab=general">
            Cấu hình chung
        </a>
    </li>
</ul>

<?php if ($tab === 'notification'): ?>
    <div class="row g-4">
        <!-- Cột trái: Kênh thông báo & 3 Mẫu thông báo -->
        <div class="col-lg-8">
            <form method="POST" action="index.php?controller=admin&action=saveSettings">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <input type="hidden" name="group" value="notification">

                <!-- 1. Bật/tắt kênh thông báo -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0">1. Kênh thông báo trong website</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="notify_internal" name="notify_internal"
                                   <?= ($s['notify_internal'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_internal">
                                <strong>Thông báo nội bộ</strong> (hiển thị trong bảng tin/trang chủ)
                            </label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notify_bell" name="notify_bell"
                                   <?= ($s['notify_bell'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_bell">
                                <strong>Biểu tượng chuông</strong> (thông báo nhanh trên thanh tiêu đề)
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 2. Mẫu thông báo tài khoản mới -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">2. Mẫu thông báo tài khoản mới</h6>
                        <small class="text-muted">Biến hỗ trợ: <code>{HoTen}</code>, <code>{TenDangNhap}</code></small>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tiêu đề mẫu</label>
                            <input type="text" name="tpl_account_title" class="form-control"
                                   value="<?= htmlspecialchars($s['tpl_account_title'] ?? 'Chào mừng {HoTen} đến với hệ thống') ?>">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Nội dung mẫu</label>
                            <textarea name="tpl_account_body" rows="3" class="form-control"><?= htmlspecialchars($s['tpl_account_body'] ?? 'Xin chào {HoTen}, tài khoản của bạn là: {TenDangNhap}.') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- 3. Mẫu thông báo đặt lại mật khẩu -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">3. Mẫu thông báo đặt lại mật khẩu</h6>
                        <small class="text-muted">Biến hỗ trợ: <code>{LinkReset}</code>, <code>{ThoiGianHieuLuc}</code></small>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tiêu đề mẫu</label>
                            <input type="text" name="tpl_reset_title" class="form-control"
                                   value="<?= htmlspecialchars($s['tpl_reset_title'] ?? 'Yêu cầu đặt lại mật khẩu') ?>">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Nội dung mẫu</label>
                            <textarea name="tpl_reset_body" rows="3" class="form-control"><?= htmlspecialchars($s['tpl_reset_body'] ?? 'Nhấn vào {LinkReset} để đặt lại mật khẩu (hiệu lực {ThoiGianHieuLuc}).') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- 4. Mẫu thông báo lỗi hệ thống -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0">4. Mẫu thông báo lỗi / bảo trì hệ thống</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tiêu đề thông báo</label>
                            <input type="text" name="tpl_error_title" class="form-control"
                                   value="<?= htmlspecialchars($s['tpl_error_title'] ?? 'Hệ thống đang bảo trì') ?>">
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Nội dung hiển thị cho người dùng</label>
                            <textarea name="tpl_error_msg" rows="2" class="form-control"><?= htmlspecialchars($s['tpl_error_msg'] ?? 'Hệ thống đang bảo trì, vui lòng quay lại sau ít phút.') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">Lưu cấu hình thông báo</button>
                </div>
            </form>
        </div>

        <!-- Cột phải: Xem trước thông báo trên web -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0">Xem trước thông báo</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?controller=admin&action=testNotification">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Chọn mẫu cần xem thử</label>
                            <select name="test_type" class="form-select">
                                <option value="account">Mẫu tài khoản mới</option>
                                <option value="reset">Mẫu đặt lại mật khẩu</option>
                                <option value="error">Mẫu lỗi / bảo trì hệ thống</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-outline-primary w-100">Hiển thị thử trên web</button>
                    </form>
                    <small class="text-muted d-block mt-3">
                        Mọi thông báo sẽ hiển thị trực tiếp trên giao diện web (bảng tin / biểu tượng chuông), tự động thay thế các biến mẫu (<code>{HoTen}</code>, <code>{TenDangNhap}</code>, <code>{LinkReset}</code>...).
                    </small>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($tab === 'website'): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="fw-bold mb-0">Thông tin website & SEO</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?controller=admin&action=saveSettings" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <input type="hidden" name="group" value="website">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tên trung tâm</label>
                    <input type="text" name="site_name" class="form-control" value="<?= htmlspecialchars($s['site_name'] ?? 'Trung tâm tiếng Anh Thủ Khoa') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Hotline</label>
                    <input type="text" name="hotline" class="form-control" value="<?= htmlspecialchars($s['hotline'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Email hỗ trợ</label>
                    <input type="email" name="support_email" class="form-control" value="<?= htmlspecialchars($s['support_email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Fanpage Link</label>
                    <input type="url" name="fanpage_url" class="form-control" value="<?= htmlspecialchars($s['fanpage_url'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">ZaloOA Link</label>
                    <input type="url" name="zalo_oa_url" class="form-control" value="<?= htmlspecialchars($s['zalo_oa_url'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($s['meta_title'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Từ khóa SEO</label>
                    <input type="text" name="meta_keywords" class="form-control" value="<?= htmlspecialchars($s['meta_keywords'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Meta Description</label>
                    <textarea name="meta_description" rows="2" class="form-control"><?= htmlspecialchars($s['meta_description'] ?? '') ?></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-4">Lưu thông tin website</button>
                </div>
            </form>
        </div>
    </div>

<?php elseif ($tab === 'general'): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="fw-bold mb-0">Cấu hình chung</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?controller=admin&action=saveSettings" class="row g-3">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <input type="hidden" name="group" value="general">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Định dạng ngày tháng</label>
                    <select name="date_format" class="form-select">
                        <option value="d/m/Y" <?= ($s['date_format'] ?? 'd/m/Y') === 'd/m/Y' ? 'selected' : '' ?>>DD/MM/YYYY</option>
                        <option value="Y-m-d" <?= ($s['date_format'] ?? '') === 'Y-m-d' ? 'selected' : '' ?>>YYYY-MM-DD</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Múi giờ hệ thống</label>
                    <select name="timezone" class="form-select">
                        <option value="Asia/Ho_Chi_Minh" <?= ($s['timezone'] ?? 'Asia/Ho_Chi_Minh') === 'Asia/Ho_Chi_Minh' ? 'selected' : '' ?>>Asia/Ho_Chi_Minh (GMT+7)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngôn ngữ mặc định</label>
                    <select name="language" class="form-select">
                        <option value="vi" <?= ($s['language'] ?? 'vi') === 'vi' ? 'selected' : '' ?>>Tiếng Việt</option>
                        <option value="en" <?= ($s['language'] ?? '') === 'en' ? 'selected' : '' ?>>English</option>
                    </select>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-4">Lưu cấu hình chung</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>