<?php $base = defined('BASE_URL') ? BASE_URL : ''; ?>
</main>
</div> <!-- đóng vùng thân trang -->

<!-- FOOTER: luôn nằm ở đáy trang -->
<footer class="app-footer mt-auto pt-4">
  <div class="container-fluid px-4">
    <div class="row g-4 pb-3">
      <div class="col-md-5">
        <h6 class="text-white">Trung tâm tiếng Anh Thủ Khoa</h6>
        <p class="small mb-0">Hệ thống quản lý lớp học dành cho quản trị viên, giáo viên, học viên và phụ huynh.</p>
      </div>
      <div class="col-md-3">
        <h6 class="text-white">Liên kết</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="<?= $base ?>index.php">Trang chủ</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="text-white">Liên hệ</h6>
        <p class="small mb-0">Địa chỉ, hotline, email: đang cập nhật.</p>
      </div>
    </div>
    <div class="border-top border-secondary py-3 small d-flex justify-content-between">
      <span>&copy; <?= date('Y') ?> Trung tâm tiếng Anh Thủ Khoa</span>
      <span>Nhóm N2T2SK</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>