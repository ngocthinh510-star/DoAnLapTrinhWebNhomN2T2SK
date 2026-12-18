<?php
declare(strict_types=1);

/**
 * Trang giới thiệu công khai của Trung tâm Ngoại ngữ THỦ KHOA.
 * Không yêu cầu đăng nhập; các trang quản lý vẫn được bảo vệ bởi middleware hiện tại.
 */
class HomeController extends BaseController
{
    public function index(): void
    {
        $this->render('home/index', [], false);
    }
}
