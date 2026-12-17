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

    private const VALID_DAYS = [
        2 => 'Thứ 2',
        3 => 'Thứ 3',
        4 => 'Thứ 4',
        5 => 'Thứ 5',
        6 => 'Thứ 6',
        7 => 'Thứ 7',
        8 => 'Chủ nhật',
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
        if (in_array($old['role'], ['teacher', 'parent'], true)) {
            $phoneError = $this->validatePhone($old['phone'], false);
            if ($phoneError !== null) {
                $errors['phone'] = $phoneError;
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
        $newPassword    = (string) ($_POST['new_password'] ?? '');
        $confirmNewPass = (string) ($_POST['confirm_new_password'] ?? '');
        $errors         = [];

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

        if (in_array($user['role'], ['teacher', 'parent'], true)) {
            $phoneError = $this->validatePhone($old['phone'], false);
            if ($phoneError !== null) {
                $errors['phone'] = $phoneError;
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

        // 1. Kiểm tra mật khẩu mới nếu Admin có nhập
        if ($newPassword !== '' || $confirmNewPass !== '') {
            if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $newPassword)) {
                $errors['new_password'] = 'Mật khẩu tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.';
            } elseif ($newPassword !== $confirmNewPass) {
                $errors['confirm_new_password'] = 'Mật khẩu nhập lại không khớp.';
            }
        }

        if (!empty($errors)) {
            $this->render('admin/users/edit', [
                'user'    => $user,
                'profile' => $profile,
                'parents' => $this->model->getAllParents(),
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
                'old'     => $old,
                'errors'  => $errors,
            ]);
            return;
        }

        // 2. Lưu mật khẩu mới vào DB nếu có nhập
        if ($newPassword !== '') {
            $this->model->resetPassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
            $this->setFlash('success', 'Cập nhật tài khoản và mật khẩu mới thành công.');
        } else {
            $this->setFlash('success', 'Cập nhật tài khoản thành công.');
        }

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
        } elseif ($currentUser !== null && $id === $currentUser['id']) {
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

    private function validatePhone(string $rawPhone, bool $required = false): ?string
    {
        $trimmed = trim($rawPhone);

        if ($trimmed === '') {
            return $required ? 'Vui lòng nhập số điện thoại (10 chữ số).' : null;
        }

        // 1. Chỉ cho phép ký tự số (0-9), không nhận chữ, khoảng trắng hay ký tự khác
        if (!preg_match('/^\d+$/', $trimmed)) {
            return 'Số điện thoại chỉ được chứa ký tự số, không được có ký tự khác.';
        }

        // 2. Bắt đầu bằng 0 và gồm đúng 10 chữ số
        if (!preg_match('/^0\d{9}$/', $trimmed)) {
            return 'Số điện thoại phải bắt đầu bằng 0 và gồm đúng 10 chữ số.';
        }

        // 3. Chặn đầu số 02 (thường là số cảnh báo/lừa đảo) và danh sách số chặn cụ thể
        $blockedPrefixes = [
            '02',
        ];

        $blockedNumbers = [
            // '0900000000',
        ];

        foreach ($blockedPrefixes as $prefix) {
            if ($prefix !== '' && str_starts_with($trimmed, $prefix)) {
                return 'Số điện thoại không được bắt đầu bằng 02 (đầu số cảnh báo/lừa đảo).';
            }
        }

        if (in_array($trimmed, $blockedNumbers, true)) {
            return 'Số điện thoại nằm trong danh sách cảnh báo/lừa đảo.';
        }

        return null;
    }

    // ==================== 2. QUẢN LÝ KHÓA HỌC (COURSES) ====================

    public function courses(): void
    {
        $keyword = trim((string) ($_GET['keyword'] ?? ''));
        $page    = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $limit   = 10;

        $result     = $this->model->searchCourses($keyword, $page, $limit);
        $total      = $result['total'];
        $totalPages = max(1, (int) ceil($total / $limit));

        if ($page > $totalPages) {
            $page   = $totalPages;
            $result = $this->model->searchCourses($keyword, $page, $limit);
        }

        $this->render('admin/courses/index', [
            'courses'    => $result['courses'],
            'total'      => $total,
            'page'       => $page,
            'totalPages' => $totalPages,
            'keyword'    => $keyword,
            'csrfField'  => CsrfMiddleware::field(),
        ]);
    }

    public function createCourse(): void
    {
        $this->render('admin/courses/create', [
            'old'       => [],
            'errors'    => [],
            'csrfField' => CsrfMiddleware::field(),
        ]);
    }

    public function storeCourse(): void
    {
        $this->requirePostWithCsrf();

        $input = [
            'course_name' => trim((string) ($_POST['course_name'] ?? '')),
            'start_date'  => trim((string) ($_POST['start_date'] ?? '')),
            'end_date'    => trim((string) ($_POST['end_date'] ?? '')),
        ];

        $errors = $this->validateCourseInput($input);

        if (!empty($errors)) {
            $this->render('admin/courses/create', [
                'old'       => $input,
                'errors'    => $errors,
                'csrfField' => CsrfMiddleware::field(),
            ]);
            return;
        }

        if ($this->model->createCourse($input)) {
            $this->setFlash('success', 'Thêm khóa học "' . $input['course_name'] . '" thành công.');
        } else {
            $this->setFlash('error', 'Không thể thêm khóa học, vui lòng thử lại.');
        }

        header('Location: index.php?controller=admin&action=courses');
        exit;
    }

    public function editCourse(): void
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            $this->setFlash('error', 'ID khóa học không hợp lệ.');
            header('Location: index.php?controller=admin&action=courses');
            exit;
        }

        $course = $this->model->getCourseById((int) $id);
        if (!$course) {
            $this->setFlash('error', 'Không tìm thấy khóa học.');
            header('Location: index.php?controller=admin&action=courses');
            exit;
        }

        $this->render('admin/courses/edit', [
            'course'    => $course,
            'old'       => $course,
            'errors'    => [],
            'csrfField' => CsrfMiddleware::field(),
        ]);
    }

    public function updateCourse(): void
    {
        $this->requirePostWithCsrf();

        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            $this->setFlash('error', 'ID khóa học không hợp lệ.');
            header('Location: index.php?controller=admin&action=courses');
            exit;
        }

        $course = $this->model->getCourseById((int) $id);
        if (!$course) {
            $this->setFlash('error', 'Không tìm thấy khóa học.');
            header('Location: index.php?controller=admin&action=courses');
            exit;
        }

        $input = [
            'course_name' => trim((string) ($_POST['course_name'] ?? '')),
            'start_date'  => trim((string) ($_POST['start_date'] ?? '')),
            'end_date'    => trim((string) ($_POST['end_date'] ?? '')),
        ];

        $errors = $this->validateCourseInput($input, (int) $id);

        if (!empty($errors)) {
            $this->render('admin/courses/edit', [
                'course'    => $course,
                'old'       => $input,
                'errors'    => $errors,
                'csrfField' => CsrfMiddleware::field(),
            ]);
            return;
        }

        if ($this->model->updateCourse((int) $id, $input)) {
            $this->setFlash('success', 'Cập nhật khóa học thành công.');
        } else {
            $this->setFlash('error', 'Không thể cập nhật khóa học, vui lòng thử lại.');
        }

        header('Location: index.php?controller=admin&action=courses');
        exit;
    }

    public function deleteCourse(): void
    {
        $this->requirePostWithCsrf();

        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            $this->setFlash('error', 'ID khóa học không hợp lệ.');
            header('Location: index.php?controller=admin&action=courses');
            exit;
        }

        $course = $this->model->getCourseById((int) $id);
        if (!$course) {
            $this->setFlash('error', 'Khóa học không tồn tại.');
            header('Location: index.php?controller=admin&action=courses');
            exit;
        }

        if ($this->model->countClassesByCourse((int) $id) > 0) {
            $this->setFlash('error', 'Không thể xóa khóa học "' . $course['course_name'] . '" vì đang có lớp học trực thuộc.');
            header('Location: index.php?controller=admin&action=courses');
            exit;
        }

        if ($this->model->deleteCourse((int) $id)) {
            $this->setFlash('success', 'Đã xóa khóa học "' . $course['course_name'] . '".');
        } else {
            $this->setFlash('error', 'Không thể xóa khóa học, vui lòng thử lại.');
        }

        header('Location: index.php?controller=admin&action=courses');
        exit;
    }

    private function validateCourseInput(array $input, ?int $exceptId = null): array
    {
        $errors = [];

        if ($input['course_name'] === '') {
            $errors[] = 'Tên khóa học không được để trống.';
        } elseif (mb_strlen($input['course_name'], 'UTF-8') > 100) {
            $errors[] = 'Tên khóa học tối đa 100 ký tự.';
        } elseif ($this->model->isCourseNameUsed($input['course_name'], $exceptId)) {
            $errors[] = 'Tên khóa học đã tồn tại.';
        }

        $startObj = null;
        $endObj   = null;

        if ($input['start_date'] !== '') {
            $startObj = DateTime::createFromFormat('Y-m-d', $input['start_date']);
            if (!$startObj || $startObj->format('Y-m-d') !== $input['start_date']) {
                $errors[] = 'Ngày bắt đầu không đúng định dạng YYYY-MM-DD.';
                $startObj = null;
            }
        }

        if ($input['end_date'] !== '') {
            $endObj = DateTime::createFromFormat('Y-m-d', $input['end_date']);
            if (!$endObj || $endObj->format('Y-m-d') !== $input['end_date']) {
                $errors[] = 'Ngày kết thúc không đúng định dạng YYYY-MM-DD.';
                $endObj = null;
            }
        }

        if (($input['start_date'] !== '' && $input['end_date'] === '') || ($input['start_date'] === '' && $input['end_date'] !== '')) {
            $errors[] = 'Vui lòng nhập đầy đủ cả ngày bắt đầu và ngày kết thúc (hoặc để trống cả hai).';
        } elseif ($startObj !== null && $endObj !== null && $endObj < $startObj) {
            $errors[] = 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.';
        }

        return $errors;
    }

    // ==================== 3. QUẢN LÝ LỚP HỌC (CLASSES) ====================

    public function classes(): void
    {
        $keyword   = trim((string) ($_GET['keyword'] ?? ''));
        $courseId  = max(0, (int) ($_GET['course_id'] ?? 0));
        $teacherId = max(0, (int) ($_GET['teacher_id'] ?? 0));
        $status    = trim((string) ($_GET['status'] ?? ''));
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = '';
        }

        $page      = max(1, (int) ($_GET['page'] ?? 1));
        $limit     = 10;

        $result     = $this->model->searchClasses($keyword, $courseId, $teacherId, $status, $page, $limit);
        $total      = $result['total'];
        $totalPages = max(1, (int) ceil($total / $limit));

        $this->render('admin/classes/index', [
            'classes'    => $result['classes'],
            'courses'    => $this->model->getAllCoursesForSelect(),
            'teachers'   => $this->model->getAllTeachersForSelect(),
            'total'      => $total,
            'page'       => $page,
            'totalPages' => $totalPages,
            'keyword'    => $keyword,
            'courseId'   => $courseId,
            'teacherId'  => $teacherId,
            'status'     => $status,
            'flash'      => method_exists($this, 'getFlash') ? $this->getFlash() : null,
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
            'csrfField'  => CsrfMiddleware::field(),
        ]);
    }

    public function createClass(): void
    {
        $this->render('admin/classes/create', [
            'courses'    => $this->model->getAllCoursesForSelect(),
            'teachers'   => $this->model->getAllTeachersForSelect(),
            'daysMap'    => self::VALID_DAYS,
            'old'        => [],
            'errors'     => [],
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
            'csrfField'  => CsrfMiddleware::field(),
        ]);
    }

    public function storeClass(): void
    {
        $this->requirePostWithCsrf();

        $input  = $this->sanitizeClassInput($_POST);
        $errors = $this->validateClassInput($input, null);

        if (!empty($errors)) {
            $this->render('admin/classes/create', [
                'courses'    => $this->model->getAllCoursesForSelect(),
                'teachers'   => $this->model->getAllTeachersForSelect(),
                'daysMap'    => self::VALID_DAYS,
                'old'        => $input,
                'errors'     => $errors,
                'csrf_token' => $_SESSION['csrf_token'] ?? '',
                'csrfField'  => CsrfMiddleware::field(),
            ]);
            return;
        }

        if ($this->model->createClass($input)) {
            $this->setFlash('success', 'Thêm lớp học và lịch học thành công.');
        } else {
            $this->setFlash('error', 'Không thể thêm lớp học, vui lòng thử lại.');
        }

        header('Location: index.php?controller=admin&action=classes');
        exit;
    }

    public function editClass(): void
    {
        $id    = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $class = $id ? $this->model->getClassById((int) $id) : null;

        if (!$class) {
            $this->setFlash('error', 'Lớp học không tồn tại.');
            header('Location: index.php?controller=admin&action=classes');
            exit;
        }

        $schedules = $this->model->getSchedulesByClassId((int) $id);
        $oldData   = $class;
        $oldData['days_of_week'] = array_map(fn($s) => (int) $s['day_of_week'], $schedules);
        $oldData['start_time']   = !empty($schedules[0]['start_time']) ? substr((string) $schedules[0]['start_time'], 0, 5) : '';
        $oldData['end_time']     = !empty($schedules[0]['end_time']) ? substr((string) $schedules[0]['end_time'], 0, 5) : '';
        $oldData['room']         = (string) ($schedules[0]['room'] ?? '');

        $this->render('admin/classes/edit', [
            'class'      => $class,
            'courses'    => $this->model->getAllCoursesForSelect(),
            'teachers'   => $this->model->getAllTeachersForSelect(),
            'daysMap'    => self::VALID_DAYS,
            'old'        => $oldData,
            'errors'     => [],
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
            'csrfField'  => CsrfMiddleware::field(),
        ]);
    }

    public function updateClass(): void
    {
        $this->requirePostWithCsrf();

        $id    = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $class = $id ? $this->model->getClassById((int) $id) : null;

        if (!$class) {
            $this->setFlash('error', 'Lớp học không tồn tại.');
            header('Location: index.php?controller=admin&action=classes');
            exit;
        }

        $input  = $this->sanitizeClassInput($_POST);
        $errors = $this->validateClassInput($input, (int) $id);

        if (!empty($errors)) {
            $this->render('admin/classes/edit', [
                'class'      => $class,
                'courses'    => $this->model->getAllCoursesForSelect(),
                'teachers'   => $this->model->getAllTeachersForSelect(),
                'daysMap'    => self::VALID_DAYS,
                'old'        => $input,
                'errors'     => $errors,
                'csrf_token' => $_SESSION['csrf_token'] ?? '',
                'csrfField'  => CsrfMiddleware::field(),
            ]);
            return;
        }

        if ($this->model->updateClass((int) $id, $input)) {
            $this->setFlash('success', 'Cập nhật lớp học và lịch học thành công.');
        } else {
            $this->setFlash('error', 'Không thể cập nhật lớp học, vui lòng thử lại.');
        }

        header('Location: index.php?controller=admin&action=classes');
        exit;
    }

    public function deleteClass(): void
    {
        $this->requirePostWithCsrf();

        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) {
            $this->setFlash('error', 'ID lớp học không hợp lệ.');
            header('Location: index.php?controller=admin&action=classes');
            exit;
        }

        $class = $this->model->getClassById((int) $id);
        if (!$class) {
            $this->setFlash('error', 'Lớp học không tồn tại.');
            header('Location: index.php?controller=admin&action=classes');
            exit;
        }

        $deps = $this->model->countClassDependencies((int) $id);
        if ($deps['enrollments'] > 0) {
            $this->setFlash('error', 'Không thể xóa lớp học đang có học viên đăng ký.');
            header('Location: index.php?controller=admin&action=classes');
            exit;
        }

        if ($this->model->deleteClass((int) $id)) {
            $this->setFlash('success', 'Xóa lớp học thành công.');
        } else {
            $this->setFlash('error', 'Không thể xóa lớp học, vui lòng thử lại.');
        }

        header('Location: index.php?controller=admin&action=classes');
        exit;
    }

    private function sanitizeClassInput(array $post): array
    {
        $rawCourseId  = trim((string) ($post['course_id'] ?? ''));
        $rawTeacherId = trim((string) ($post['teacher_id'] ?? ''));
        $rawDays      = $post['days_of_week'] ?? [];

        $days = [];
        if (is_array($rawDays)) {
            foreach ($rawDays as $d) {
                $dayInt = (int) $d;
                if (array_key_exists($dayInt, self::VALID_DAYS) && !in_array($dayInt, $days, true)) {
                    $days[] = $dayInt;
                }
            }
            sort($days);
        }

        $targetRaw = filter_var($post['target_students'] ?? 15, FILTER_VALIDATE_INT);

        return [
            'class_name'      => trim((string) ($post['class_name'] ?? '')),
            'course_id'       => ($rawCourseId !== '' && (int) $rawCourseId > 0) ? (int) $rawCourseId : null,
            'teacher_id'      => ($rawTeacherId !== '' && (int) $rawTeacherId > 0) ? (int) $rawTeacherId : null,
            'target_students' => ($targetRaw !== false) ? (int) $targetRaw : 0,
            'days_of_week'    => $days,
            'start_time'      => trim((string) ($post['start_time'] ?? '')),
            'end_time'        => trim((string) ($post['end_time'] ?? '')),
            'room'            => trim((string) ($post['room'] ?? '')),
        ];
    }

    private function normalizeTimeToSeconds(string $timeStr): ?string
    {
        if (preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $timeStr)) {
            return $timeStr . ':00';
        }
        if (preg_match('/^([01]\d|2[0-3]):([0-5]\d):([0-5]\d)$/', $timeStr)) {
            return $timeStr;
        }
        return null;
    }

    private function validateClassInput(array $input, ?int $exceptId): array
    {
        $errors = [];

        if ($input['class_name'] === '') {
            $errors[] = 'Tên lớp học không được để trống.';
        } elseif (mb_strlen($input['class_name'], 'UTF-8') > 50) {
            $errors[] = 'Tên lớp học tối đa 50 ký tự.';
        } elseif ($this->model->isClassNameUsed($input['class_name'], $input['course_id'], $exceptId)) {
            $errors[] = 'Tên lớp học đã tồn tại trong khóa học này.';
        }

        $targetStudents = (int) ($input['target_students'] ?? 0);
        if ($targetStudents < 0) {
            $errors[] = 'Sĩ số cố định không được là số âm.';
        } elseif ($targetStudents === 0) {
            $errors[] = 'Sĩ số cố định phải lớn hơn 0 (từ 1 đến 60 học viên).';
        } elseif ($targetStudents > 60) {
            $errors[] = 'Sĩ số cố định tối đa là 60 học viên.';
        } elseif ($exceptId !== null) {
            $enrolledCount = $this->model->getClassStudentCount($exceptId);
            if ($targetStudents < $enrolledCount) {
                $errors[] = 'Sĩ số cố định (' . $targetStudents . ') không thể nhỏ hơn số học viên hiện có trong lớp (' . $enrolledCount . ').';
            }
        }

        $course = null;
        if ($input['course_id'] !== null) {
            $course = $this->model->getCourseById($input['course_id']);
            if ($course === null) {
                $errors[] = 'Khóa học được chọn không tồn tại.';
            } elseif (!empty($course['end_date'])) {
                $today = new DateTimeImmutable('today');
                $courseEnd = DateTimeImmutable::createFromFormat('Y-m-d', (string) $course['end_date']);
                if ($courseEnd !== false && $courseEnd < $today) {
                    $errors[] = 'Khóa học "' . ($course['course_name'] ?? '') . '" đã kết thúc vào ngày ' . $courseEnd->format('d/m/Y') . ', không phù hợp để mở lớp mới.';
                }
            }
        }

        if ($input['teacher_id'] !== null && !$this->model->teacherExists($input['teacher_id'])) {
            $errors[] = 'Giáo viên phụ trách không tồn tại.';
        }

        if (empty($input['days_of_week'])) {
            $errors[] = 'Vui lòng chọn ít nhất một thứ học trong tuần.';
        }

        $startNorm = $this->normalizeTimeToSeconds($input['start_time']);
        $endNorm   = $this->normalizeTimeToSeconds($input['end_time']);

        if ($startNorm === null || $endNorm === null) {
            $errors[] = 'Giờ bắt đầu và giờ kết thúc không hợp lệ (định dạng HH:MM).';
        } else {
            if ($startNorm < '06:00:00' || $endNorm > '22:30:00') {
                $errors[] = 'Khung giờ học phải nằm trong thời gian hoạt động thực tế (06:00 – 22:30).';
            }

            $startSec = strtotime('1970-01-01 ' . $startNorm);
            $endSec   = strtotime('1970-01-01 ' . $endNorm);

            if ($endSec <= $startSec) {
                $errors[] = 'Giờ kết thúc phải lớn hơn giờ bắt đầu.';
            } elseif (($endSec - $startSec) < 30 * 60) {
                $errors[] = 'Thời lượng mỗi buổi học phải tối thiểu 30 phút.';
            } elseif (($endSec - $startSec) > 6 * 3600) {
                $errors[] = 'Thời lượng một buổi học không vượt quá 6 tiếng (kiểm tra lại giờ nhập).';
            }
        }

        if ($input['room'] !== '' && mb_strlen($input['room'], 'UTF-8') > 50) {
            $errors[] = 'Tên phòng học tối đa 50 ký tự.';
        }

        if (empty($errors) && $input['teacher_id'] !== null && $startNorm !== null && $endNorm !== null) {
            if ($this->model->hasTeacherScheduleConflict((int) $input['teacher_id'], $input['days_of_week'], $startNorm, $endNorm, $exceptId)) {
                $errors[] = 'Giáo viên đã có lịch dạy trùng thứ và khung giờ này ở lớp khác.';
            }
        }

        return $errors;
    }
}