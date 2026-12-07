<?php
class StudentController
{
    public function schedule(): void
    {
        if (($_SESSION['role'] ?? '') !== 'student') {
            http_response_code(403);
            exit('Không có quyền truy cập');
        }
        $pageTitle = 'Thời khóa biểu';
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        echo '<div class="card"><div class="card-body">Đăng nhập thành công.</div></div>';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}