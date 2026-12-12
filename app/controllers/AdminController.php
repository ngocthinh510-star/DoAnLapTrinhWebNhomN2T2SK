<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/AdminModel.php';

class AdminController extends BaseController
{
    private AdminModel $model;

    private const ROLES = [
        'admin'   => 'Quản trị viên',
        'teacher' => 'Giáo viên',
        'student' => 'Học viên',
        'parent'  => 'Phụ huynh',
    ];

    public function __construct()
    {
        $this->requireRole('admin');
        $this->model = new AdminModel();
    }

    /** GET: Trang tổng quan Admin */
    public function index(): void
    {
        $this->render('admin/index', [
            'stats' => $this->model->getDashboardStats(),
        ]);
    }

    /** GET: Danh sách, tìm kiếm & lọc tài khoản */
    public function users(): void
    {
        $keyword = trim((string) ($_GET['keyword'] ?? ''));
        $role    = trim((string) ($_GET['role'] ?? ''));
        $status  = trim((string) ($_GET['status'] ?? ''));
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $limit   = 10;

        if (!array_key_exists($role, self::ROLES)) {
            $role = '';
        }
        if (!in_array($status, ['active', 'locked'], true)) {
            $status = '';
        }

        $result     = $this->model->searchUsers($keyword, $role, $status, $page, $limit);
        $total      = $result['total'];
        $totalPages = max(1, (int) ceil($total / $limit));

        if ($page > $totalPages) {
            $page   = $totalPages;
            $result = $this->model->searchUsers($keyword, $role, $status, $page, $limit);
        }

        $this->render('admin/users/index', [
            'users'   => $result['users'],
            'roles'   => self::ROLES,
            'filters' => [
                'keyword' => $keyword,
                'role'    => $role,
                'status'  => $status,
            ],
            'pagination' => [
                'page'        => $page,
                'total_pages' => $totalPages,
                'total'       => $total,
            ],
        ]);
    }

    /** GET: Form tạo tài khoản */
    public function createUser(): void
    {
        $this->render('admin/users/create', [
            'roles'   => self::ROLES,
            'parents' => $this->model->getAllParents(),
            'old'     => [],
            'errors'  => [],
        ]);
    }

    /** POST: Xử lý tạo tài khoản */
    public function storeUser(): void
    {
        $this->requirePostWithCsrf();

        $old = [
            'username'      => trim((string) ($_POST['username'] ?? '')),
            'email'         => trim((string) ($_POST['email'] ?? '')),
            'full_name'     => trim((string) ($_POST['full_name'] ?? '')),
            'role'          => trim((string) ($_POST['role'] ?? '')),
            'phone'         => trim((string) ($_POST['phone'] ?? '')),
            'parent_id'     => trim((string) ($_POST['parent_id'] ?? '')),
            'date_of_birth' => trim((string) ($_POST['date_of_birth'] ?? '')),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['confirm_password'] ?? '');
        $errors   = [];

        // 1. Validate username
        if ($old['username'] === '') {
            $errors['username'] = 'Vui lòng nhập tên đăng nhập.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $old['username'])) {
            $errors['username'] = 'Tên đăng nhập từ 3–50 ký tự, chỉ gồm chữ, số và dấu gạch dưới.';
        } elseif ($this->model->isUsernameUsed($old['username'])) {
            $errors['username'] = 'Tên đăng nhập đã tồn tại.';
        }

        // 2. Validate full_name
        if ($old['full_name'] === '') {
            $errors['full_name'] = 'Vui lòng nhập họ và tên.';
        } elseif (mb_strlen($old['full_name']) > 100) {
            $errors['full_name'] = 'Họ và tên không được vượt quá 100 ký tự.';
        }

        // 3. Validate role
        if (!array_key_exists($old['role'], self::ROLES)) {
            $errors['role'] = 'Vai trò không hợp lệ.';
        }

        // 4. Validate email (không bắt buộc)
        if ($old['email'] !== '') {
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 100) {
                $errors['email'] = 'Email không đúng định dạng.';
            } elseif ($this->model->isEmailUsed($old['email'])) {
                $errors['email'] = 'Email đã được sử dụng.';
            }
        }

        // 5. Validate password
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
            $errors['password'] = 'Mật khẩu tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.';
        } elseif ($password !== $confirm) {
            $errors['confirm_password'] = 'Mật khẩu nhập lại không khớp.';
        }

        // 6. Validate hồ sơ theo role
        if (in_array($old['role'], ['teacher', 'parent'], true) && $old['phone'] !== '') {
            if (!preg_match('/^0\d{9}$/', $old['phone'])) {
                $errors['phone'] = 'Số điện thoại phải gồm 10 số, bắt đầu bằng số 0.';
            }
        }

        if ($old['role'] === 'student') {
            if ($old['parent_id'] !== '' && !$this->model->parentExists((int) $old['parent_id'])) {
                $errors['parent_id'] = 'Phụ huynh được chọn không tồn tại.';
            }
            if ($old['date_of_birth'] !== '' && !$this->isValidDate($old['date_of_birth'])) {
                $errors['date_of_birth'] = 'Ngày sinh không hợp lệ.';
            }
        }

        if (!empty($errors)) {
            $this->render('admin/users/create', [
                'roles'   => self::ROLES,
                'parents' => $this->model->getAllParents(),
                'old'     => $old,
                'errors'  => $errors,
            ]);
            return;
        }

        $payload = $old;
        $payload['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        $result = $this->model->createUserWithProfile($payload);

        if (!$result['ok']) {
            $errors['username'] = $result['error'];
            $this->render('admin/users/create', [
                'roles'   => self::ROLES,
                'parents' => $this->model->getAllParents(),
                'old'     => $old,
                'errors'  => $errors,
            ]);
            return;
        }

        $this->setFlash('success', 'Tạo tài khoản thành công.');
        $this->redirect('admin', 'users');
    }

    /** GET: Form sửa tài khoản (&id= trên URL) */
    public function editUser(): void
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $user = $this->model->getUserById($id);

        if ($user === null) {
            $this->setFlash('danger', 'Không tìm thấy tài khoản cần chỉnh sửa.');
            $this->redirect('admin', 'users');
        }

        $this->render('admin/users/edit', [
            'user'    => $user,
            'profile' => $this->model->getUserProfile((int) $user['id'], $user['role']),
            'parents' => $this->model->getAllParents(),
            'roles'   => self::ROLES,
            'old'     => [],
            'errors'  => [],
        ]);
    }

    /** POST: Xử lý cập nhật tài khoản (id từ $_POST['id'], không đổi role) */
    public function updateUser(): void
    {
        $this->requirePostWithCsrf();

        $id   = (int) ($_POST['id'] ?? 0);
        $user = $this->model->getUserById($id);

        if ($user === null) {
            $this->setFlash('danger', 'Tài khoản không tồn tại.');
            $this->redirect('admin', 'users');
        }

        $profile = $this->model->getUserProfile((int) $user['id'], $user['role']);

        $old = [
            'full_name'     => trim((string) ($_POST['full_name'] ?? '')),
            'email'         => trim((string) ($_POST['email'] ?? '')),
            'phone'         => trim((string) ($_POST['phone'] ?? '')),
            'parent_id'     => trim((string) ($_POST['parent_id'] ?? '')),
            'date_of_birth' => trim((string) ($_POST['date_of_birth'] ?? '')),
        ];
        $errors = [];

        if ($old['full_name'] === '') {
            $errors['full_name'] = 'Vui lòng nhập họ và tên.';
        } elseif (mb_strlen($old['full_name']) > 100) {
            $errors['full_name'] = 'Họ và tên không được vượt quá 100 ký tự.';
        }

        if ($old['email'] !== '') {
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 100) {
                $errors['email'] = 'Email không đúng định dạng.';
            } elseif ($this->model->isEmailUsed($old['email'], $id)) {
                $errors['email'] = 'Email đã được sử dụng.';
            }
        }

        if (in_array($user['role'], ['teacher', 'parent'], true) && $old['phone'] !== '') {
            if (!preg_match('/^0\d{9}$/', $old['phone'])) {
                $errors['phone'] = 'Số điện thoại phải gồm 10 số, bắt đầu bằng số 0.';
            }
        }

        if ($user['role'] === 'student') {
            if ($old['parent_id'] !== '' && !$this->model->parentExists((int) $old['parent_id'])) {
                $errors['parent_id'] = 'Phụ huynh không tồn tại.';
            }
            if ($old['date_of_birth'] !== '' && !$this->isValidDate($old['date_of_birth'])) {
                $errors['date_of_birth'] = 'Ngày sinh không hợp lệ.';
            }
        }

        if (!empty($errors)) {
            $this->render('admin/users/edit', [
                'user'    => $user,
                'profile' => $profile,
                'parents' => $this->model->getAllParents(),
                'roles'   => self::ROLES,
                'old'     => $old,
                'errors'  => $errors,
            ]);
            return;
        }

        $result = $this->model->updateUserWithProfile($id, $old);
            if (!$result['ok']) {
                $errors['email'] = $result['error'];
                $this->render('admin/users/edit', [
                'user'    => $user,
                'profile' => $profile,
                'parents' => $this->model->getAllParents(),
                'roles'   => self::ROLES,
                'old'     => $old,
                'errors'  => $errors,
    ]);
    return;
        }

        $this->setFlash('success', 'Cập nhật tài khoản thành công.');
        $this->redirect('admin', 'users');
    }

    /** POST: Khóa tài khoản (id từ $_POST['id']) */
    public function lockUser(): void
    {
        $this->requirePostWithCsrf();

        $id          = (int) ($_POST['id'] ?? 0);
        $user        = $this->model->getUserById($id);
        $currentUser = $this->currentUser();

        if ($user === null || $user['status'] !== 'active') {
            $this->setFlash('danger', 'Tài khoản không hợp lệ hoặc đã bị khóa.');
        } elseif ($currentUser !== null && $id === (int) $currentUser['id']) {
            $this->setFlash('danger', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
        } elseif ($user['role'] === 'admin' && $this->model->countActiveAdmins() <= 1) {
            $this->setFlash('danger', 'Không thể khóa tài khoản Admin hoạt động cuối cùng.');
        } else {
            $this->model->updateUserStatus($id, 'locked');
            $this->setFlash('success', 'Đã khóa tài khoản "' . $user['username'] . '".');
        }

        $this->redirect('admin', 'users');
    }

    /** POST: Mở khóa tài khoản (id từ $_POST['id']) */
    public function unlockUser(): void
    {
        $this->requirePostWithCsrf();

        $id   = (int) ($_POST['id'] ?? 0);
        $user = $this->model->getUserById($id);

        if ($user === null || $user['status'] !== 'locked') {
            $this->setFlash('danger', 'Tài khoản không hợp lệ hoặc đang hoạt động.');
        } else {
            $this->model->updateUserStatus($id, 'active');
            $this->setFlash('success', 'Đã mở khóa tài khoản "' . $user['username'] . '".');
        }

        $this->redirect('admin', 'users');
    }

    /** POST: Cấp lại mật khẩu tạm ngẫu nhiên 1 lần (id từ $_POST['id']) */
    public function resetPassword(): void
    {
        $this->requirePostWithCsrf();

        $id   = (int) ($_POST['id'] ?? 0);
        $user = $this->model->getUserById($id);

        if ($user === null) {
            $this->setFlash('danger', 'Tài khoản không tồn tại.');
        } else {
            $tempPassword = $this->generateTempPassword();
            $this->model->resetPassword($id, password_hash($tempPassword, PASSWORD_DEFAULT));
            $this->setFlash(
                'success',
                'Đã cấp lại mật khẩu cho "' . $user['username'] . '". Mật khẩu tạm (chỉ hiển thị 1 lần): ' . $tempPassword
            );
        }

        $this->redirect('admin', 'users');
    }

    // ==================== HELPER PRIVATE ====================

    private function generateTempPassword(int $length = 10): string
    {
        $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lower   = 'abcdefghijkmnpqrstuvwxyz';
        $digit   = '23456789';
        $special = '!@#$%';
        $all     = $upper . $lower . $digit . $special;

        $chars = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digit[random_int(0, strlen($digit) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];
        for ($i = 4; $i < $length; $i++) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }
        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }
        return implode('', $chars);
    }

    private function isValidDate(string $date): bool
    {
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }
}