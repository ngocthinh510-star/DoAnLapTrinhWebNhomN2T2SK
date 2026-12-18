<?php
declare(strict_types=1);

$baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';

$defaultSiteName = 'Trung tâm tiếng Anh Thủ Khoa';
// Tự động lấy cấu hình từ bảng system_settings
$footerSettings = [];
try {
    $db = null;
    if (class_exists('Database')) {
        $database = new Database();
        $db = $database->getConnection();
    } elseif (isset($pdo) && $pdo instanceof PDO) {
        $db = $pdo;
    } else {
        $db = null;
    }

    if ($db instanceof PDO) {
        $stmt = $db->query("
            SELECT setting_key, setting_value
            FROM system_settings
            WHERE setting_key IN ('site_name', 'center_name', 'hotline', 'support_email', 'center_address', 'fanpage_url', 'zalo_oa_url')
        ");
        if ($stmt !== false) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $key = (string) ($row['setting_key'] ?? '');
                if ($key !== '') {
                    $footerSettings[$key] = trim((string) ($row['setting_value'] ?? ''));
                }
            }
        }
    }
} catch (Throwable $e) {
    // Giữ nguyên giá trị mặc định nếu có lỗi DB
}

$siteName = ($footerSettings['site_name'] ?? '') !== ''
    ? $footerSettings['site_name']
    : (($footerSettings['center_name'] ?? '') !== '' ? $footerSettings['center_name'] : 'Trung tâm tiếng Anh Thủ Khoa');

$hotline = $footerSettings['hotline'] ?? '';
$supportEmail = $footerSettings['support_email'] ?? '';
$address = $footerSettings['center_address'] ?? '';
$fanpageUrl = $footerSettings['fanpage_url'] ?? '';
$zaloOaUrl = $footerSettings['zalo_oa_url'] ?? '';
$isEnFooter = (($appLang ?? 'vi') === 'en');
$footerRole = strtolower((string) ($_SESSION['role'] ?? ''));
$isFooterPortal = in_array($footerRole, ['student', 'parent', 'teacher', 'admin'], true);
$headingClass = $isFooterPortal ? 'fw-semibold' : 'fw-semibold text-primary';
?>
</main>
</div>

<footer class="app-footer mt-auto pt-4">
  <div class="container-fluid px-4">
    <div class="row g-4 pb-3">
      <div class="col-md-5">
        <h6 class="<?= $headingClass ?>"><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></h6>
        <p class="small mb-0"><?= $isEnFooter ? 'Classroom management system for administrators, teachers, students, and parents.' : 'Hệ thống quản lý lớp học dành cho quản trị viên, giáo viên, học viên và phụ huynh.' ?></p>
      </div>
      <div class="col-md-3">
        <h6 class="<?= $headingClass ?>"><?= $isEnFooter ? 'Links' : 'Liên kết' ?></h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="<?= htmlspecialchars($baseUrl . 'index.php', ENT_QUOTES, 'UTF-8') ?>" class="text-decoration-none"><?= $isEnFooter ? 'Home' : 'Trang chủ' ?></a></li>
          <?php if ($fanpageUrl !== ''): ?>
            <li><a href="<?= htmlspecialchars($fanpageUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">Fanpage</a></li>
          <?php endif; ?>
          <?php if ($zaloOaUrl !== ''): ?>
            <li><a href="<?= htmlspecialchars($zaloOaUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">Zalo OA</a></li>
          <?php endif; ?>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="<?= $headingClass ?>"><?= $isEnFooter ? 'Contact' : 'Liên hệ' ?></h6>
        <?php if ($address !== '' || $hotline !== '' || $supportEmail !== ''): ?>
          <ul class="list-unstyled small mb-0">
            <?php if ($address !== ''): ?>
              <li><?= $isEnFooter ? 'Address' : 'Địa chỉ' ?>: <?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endif; ?>
            <?php if ($hotline !== ''): ?>
              <li>Hotline: <?= htmlspecialchars($hotline, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endif; ?>
            <?php if ($supportEmail !== ''): ?>
              <li>Email: <?= htmlspecialchars($supportEmail, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endif; ?>
          </ul>
        <?php else: ?>
          <p class="small mb-0"><?= $isEnFooter ? 'Address, hotline, email: updating.' : 'Địa chỉ, hotline, email: đang cập nhật.' ?></p>
        <?php endif; ?>
      </div>
    </div>
    <div class="border-top py-3 small d-flex justify-content-between">
      <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></span>
      <span>Nhóm N2T2SK</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= htmlspecialchars($baseUrl . 'assets/js/validation.js', ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
