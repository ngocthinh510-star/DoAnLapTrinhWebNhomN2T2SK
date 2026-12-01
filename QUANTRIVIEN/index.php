<?php
// admin/index.php
include 'File_dung_chung/db.php';
include 'File_dung_chung/header.php';

// (Sau này bạn sẽ viết các câu lệnh SQL để đếm số lượng học viên, giáo viên ở đây)
// Ví dụ: $sql_hocvien = "SELECT COUNT(*) FROM students";
?>

<div class="admin-dashboard">
    <h2>Trang Tổng Quan Quản Trị (Dashboard)</h2>
    
    <!-- 1. Các thẻ thống kê nhanh -->
    <div class="stats-cards">
        <div class="card">
            <h3>Tổng số Học viên</h3>
            <p class="number">150</p> <!-- Dữ liệu từ CSDL -->
        </div>
        <div class="card">
            <h3>Tổng số Giáo viên</h3>
            <p class="number">12</p>
        </div>
        <div class="card">
            <h3>Lớp đang hoạt động</h3>
            <p class="number">8</p>
        </div>
        <div class="card">
            <h3>Doanh thu tháng</h3>
            <p class="number">45.000.000 đ</p>
        </div>
    </div>

    <!-- 2. Khu vực biểu đồ và bảng thông tin nhanh -->
    <div class="dashboard-content">
        <div class="left-section">
            <h3>Học viên mới đăng ký gần đây</h3>
            <!-- Bảng hiển thị danh sách học viên -->
        </div>
        <div class="right-section">
            <h3>Thao tác nhanh</h3>
            <a href="manage_users.php" class="btn">Quản lý tài khoản</a>
            <a href="manage_classes.php" class="btn">Thêm lớp học</a>
        </div>
    </div>
</div>

<?php
include 'File_dung_chung/footer.php';
?>