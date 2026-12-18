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
        $flashSuccess = $_SESSION['flash_success'] ?? null;
        $flashError   = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->render('admin/index', [
            'stats'        => $this->model->getDashboardStats(),
            'flashSuccess' => $flashSuccess,
            'flashError'   => $flashError,
        ]);
    }

    // ==================== 1. QUẢN LÝ TÀI KHOẢN (USERS) ====================

    public function users(): void
    {
        $keyword = trim((string) ($_GET['keyword'] ?? ''));
        $role    = trim((string) ($_GET['role'] ?? ''));
        $status  = trim((string) ($_GET['status'] ?? ''));
        $page    = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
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

    public function createUser(): void
    {
        $roles = self::ROLES;
        if (method_exists($this->model, 'getRoles')) {
            $roleRows = $this->model->getRoles('');
            $dynamicRoles = [];
            foreach ($roleRows as $row) {
                if (!empty($row['role_code']) && !empty($row['role_name'])) {
                    $dynamicRoles[(string) $row['role_code']] = (string) $row['role_name'];
                }
            }
            if ($dynamicRoles !== []) {
                $roles = $dynamicRoles;
            }
        }

        $this->render('admin/users/create', [
            'roles'   => $roles,
            'parents' => $this->model->getAllParents(),
            'old'     => [],
            'errors'  => [],
        ]);
    }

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

        if ($old['username'] === '') {
            $errors['username'] = 'Vui lòng nhập tên đăng nhập.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $old['username'])) {
            $errors['username'] = 'Tên đăng nhập từ 3–50 ký tự, chỉ gồm chữ, số và dấu gạch dưới.';
        } elseif ($this->model->isUsernameUsed($old['username'])) {
            $errors['username'] = 'Tên đăng nhập đã tồn tại.';
        }

        if ($old['full_name'] === '') {
            $errors['full_name'] = 'Vui lòng nhập họ và tên.';
        } elseif (mb_strlen($old['full_name'], 'UTF-8') > 100) {
            $errors['full_name'] = 'Họ và tên không được vượt quá 100 ký tự.';
        }

        if (!array_key_exists($old['role'], self::ROLES)) {
            $errors['role'] = 'Vai trò không hợp lệ.';
        }

        if ($old['email'] !== '') {
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email'], 'UTF-8') > 100) {
                $errors['email'] = 'Email không đúng định dạng.';
            } elseif ($this->model->isEmailUsed($old['email'])) {
                $errors['email'] = 'Email đã được sử dụng.';
            }
        }

        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
            $errors['password'] = 'Mật khẩu tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.';
        } elseif ($password !== $confirm) {
            $errors['confirm_password'] = 'Mật khẩu nhập lại không khớp.';
        }

        if (in_array($old['role'], ['teacher', 'parent'], true)) {
            $phoneError = $this->validatePhone($old['phone'], false);
            if ($phoneError !== null) {
                $errors['phone'] = $phoneError;
            }
        }

        if ($old['role'] === 'student') {
            if ($old['parent_id'] !== '') {
                $pid = filter_var($old['parent_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if (!$pid || !$this->model->parentExists((int) $pid)) {
                    $errors['parent_id'] = 'Phụ huynh được chọn không tồn tại.';
                }
            }
            if ($old['date_of_birth'] !== '') {
                if (!$this->isValidDate($old['date_of_birth'])) {
                    $errors['date_of_birth'] = 'Ngày sinh không hợp lệ.';
                } elseif ($old['date_of_birth'] > date('Y-m-d')) {
                    $errors['date_of_birth'] = 'Ngày sinh không được lớn hơn ngày hiện tại.';
                }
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
            $this->setFlash('danger', $result['error']);
            $this->render('admin/users/create', [
                'roles'   => self::ROLES,
                'parents' => $this->model->getAllParents(),
                'old'     => $old,
                'errors'  => $errors,
            ]);
            return;
        }

        $this->setFlash('success', 'Tạo tài khoản "' . $old['username'] . '" thành công.');
        $this->redirect('admin', 'users');
    }

    public function editUser(): void
    {
        $id   = $this->parsePositiveId($_GET['id'] ?? null);
        $user = $id !== null ? $this->model->getUserById($id) : null;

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

    public function updateUser(): void
    {
        $this->requirePostWithCsrf();

        $id   = $this->parsePositiveId($_POST['id'] ?? null);
        $user = $id !== null ? $this->model->getUserById($id) : null;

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
        } elseif (mb_strlen($old['full_name'], 'UTF-8') > 100) {
            $errors['full_name'] = 'Họ và tên không được vượt quá 100 ký tự.';
        }

        if ($old['email'] !== '') {
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email'], 'UTF-8') > 100) {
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
            if ($old['parent_id'] !== '') {
                $pid = filter_var($old['parent_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if (!$pid || !$this->model->parentExists((int) $pid)) {
                    $errors['parent_id'] = 'Phụ huynh không tồn tại.';
                }
            }
            if ($old['date_of_birth'] !== '') {
                if (!$this->isValidDate($old['date_of_birth'])) {
                    $errors['date_of_birth'] = 'Ngày sinh không hợp lệ.';
                } elseif ($old['date_of_birth'] > date('Y-m-d')) {
                    $errors['date_of_birth'] = 'Ngày sinh không được lớn hơn ngày hiện tại.';
                }
            }
        }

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
            $this->setFlash('danger', $result['error']);
            $this->render('admin/users/edit', [
                'user'    => $user,
                'profile' => $profile,
                'parents' => $this->model->getAllParents(),
                'old'     => $old,
                'errors'  => $errors,
            ]);
            return;
        }

        if ($newPassword !== '') {
            $this->model->resetPassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
            $this->setFlash('success', 'Cập nhật tài khoản "' . $user['username'] . '" và mật khẩu mới thành công.');
        } else {
            $this->setFlash('success', 'Cập nhật tài khoản "' . $user['username'] . '" thành công.');
        }

        $this->redirect('admin', 'users');
    }

    public function lockUser(): void
    {
        $this->requirePostWithCsrf();

        $id          = $this->parsePositiveId($_POST['id'] ?? null);
        $user        = $id !== null ? $this->model->getUserById($id) : null;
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

    public function unlockUser(): void
    {
        $this->requirePostWithCsrf();

        $id   = $this->parsePositiveId($_POST['id'] ?? null);
        $user = $id !== null ? $this->model->getUserById($id) : null;

        if ($user === null || $user['status'] !== 'locked') {
            $this->setFlash('danger', 'Tài khoản không hợp lệ hoặc đang hoạt động.');
        } else {
            $this->model->updateUserStatus($id, 'active');
            $this->setFlash('success', 'Đã mở khóa tài khoản "' . $user['username'] . '".');
        }

        $this->redirect('admin', 'users');
    }

    public function resetPassword(): void
    {
        $this->requirePostWithCsrf();

        $id   = $this->parsePositiveId($_POST['id'] ?? null);
        $user = $id !== null ? $this->model->getUserById($id) : null;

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

        $result = $this->model->createCourse($input);
        if (is_array($result) ? !empty($result['ok']) : (bool) $result) {
            $this->setFlash('success', 'Thêm khóa học "' . $input['course_name'] . '" thành công.');
            $this->redirect('admin', 'courses');
        }

        $errMsg = is_array($result) ? ($result['error'] ?? 'Không thể thêm khóa học.') : 'Không thể thêm khóa học, vui lòng thử lại.';
        $this->setFlash('danger', $errMsg);
        $this->render('admin/courses/create', [
            'old'       => $input,
            'errors'    => $errors,
            'csrfField' => CsrfMiddleware::field(),
        ]);
    }

    public function editCourse(): void
    {
        $id     = $this->parsePositiveId($_GET['id'] ?? null);
        $course = $id !== null ? $this->model->getCourseById($id) : null;

        if ($course === null) {
            $this->setFlash('danger', 'Không tìm thấy khóa học cần chỉnh sửa.');
            $this->redirect('admin', 'courses');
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

        $id     = $this->parsePositiveId($_POST['id'] ?? null);
        $course = $id !== null ? $this->model->getCourseById($id) : null;

        if ($course === null) {
            $this->setFlash('danger', 'Không tìm thấy khóa học.');
            $this->redirect('admin', 'courses');
        }

        $input = [
            'course_name' => trim((string) ($_POST['course_name'] ?? '')),
            'start_date'  => trim((string) ($_POST['start_date'] ?? '')),
            'end_date'    => trim((string) ($_POST['end_date'] ?? '')),
        ];

        $errors = $this->validateCourseInput($input, $id);

        if (!empty($errors)) {
            $this->render('admin/courses/edit', [
                'course'    => $course,
                'old'       => $input,
                'errors'    => $errors,
                'csrfField' => CsrfMiddleware::field(),
            ]);
            return;
        }

        $result = $this->model->updateCourse($id, $input);
        if (is_array($result) ? !empty($result['ok']) : (bool) $result) {
            $this->setFlash('success', 'Cập nhật khóa học "' . $input['course_name'] . '" thành công.');
            $this->redirect('admin', 'courses');
        }

        $errMsg = is_array($result) ? ($result['error'] ?? 'Không thể cập nhật khóa học.') : 'Không thể cập nhật khóa học, vui lòng thử lại.';
        $this->setFlash('danger', $errMsg);
        $this->render('admin/courses/edit', [
            'course'    => $course,
            'old'       => $input,
            'errors'    => $errors,
            'csrfField' => CsrfMiddleware::field(),
        ]);
    }

    public function deleteCourse(): void
    {
        $this->requirePostWithCsrf();

        $id     = $this->parsePositiveId($_POST['id'] ?? null);
        $course = $id !== null ? $this->model->getCourseById($id) : null;

        if ($course === null) {
            $this->setFlash('danger', 'Khóa học không tồn tại.');
            $this->redirect('admin', 'courses');
        }

        if ($this->model->countClassesByCourse($id) > 0) {
            $this->setFlash('danger', 'Không thể xóa khóa học "' . $course['course_name'] . '" vì đang có lớp học trực thuộc.');
            $this->redirect('admin', 'courses');
        }

        $result = $this->model->deleteCourse($id);
        if (is_array($result) ? !empty($result['ok']) : (bool) $result) {
            $this->setFlash('success', 'Đã xóa khóa học "' . $course['course_name'] . '".');
        } else {
            $errMsg = is_array($result) ? ($result['error'] ?? 'Không thể xóa khóa học.') : 'Không thể xóa khóa học, vui lòng thử lại.';
            $this->setFlash('danger', $errMsg);
        }

        $this->redirect('admin', 'courses');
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

        $page  = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $limit = 10;

        $result     = $this->model->searchClasses($keyword, $courseId, $teacherId, $status, $page, $limit);
        $total      = $result['total'];
        $totalPages = max(1, (int) ceil($total / $limit));

        if ($page > $totalPages) {
            $page   = $totalPages;
            $result = $this->model->searchClasses($keyword, $courseId, $teacherId, $status, $page, $limit);
        }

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
            $this->setFlash('success', 'Thêm lớp học "' . $input['class_name'] . '" và lịch học thành công.');
            $this->redirect('admin', 'classes');
        }

        $this->setFlash('danger', 'Không thể thêm lớp học, vui lòng thử lại.');
        $this->render('admin/classes/create', [
            'courses'    => $this->model->getAllCoursesForSelect(),
            'teachers'   => $this->model->getAllTeachersForSelect(),
            'daysMap'    => self::VALID_DAYS,
            'old'        => $input,
            'errors'     => $errors,
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
            'csrfField'  => CsrfMiddleware::field(),
        ]);
    }

    public function editClass(): void
    {
        $id    = $this->parsePositiveId($_GET['id'] ?? null);
        $class = $id !== null ? $this->model->getClassById($id) : null;

        if ($class === null) {
            $this->setFlash('danger', 'Lớp học không tồn tại.');
            $this->redirect('admin', 'classes');
        }

        $schedules = $this->model->getSchedulesByClassId($id);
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

        $id    = $this->parsePositiveId($_POST['id'] ?? null);
        $class = $id !== null ? $this->model->getClassById($id) : null;

        if ($class === null) {
            $this->setFlash('danger', 'Lớp học không tồn tại.');
            $this->redirect('admin', 'classes');
        }

        $input  = $this->sanitizeClassInput($_POST);
        $errors = $this->validateClassInput($input, $id, (int) ($class['teacher_id'] ?? 0));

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

        if ($this->model->updateClass($id, $input)) {
            $this->setFlash('success', 'Cập nhật lớp học "' . $input['class_name'] . '" và lịch học thành công.');
            $this->redirect('admin', 'classes');
        }

        $this->setFlash('danger', 'Không thể cập nhật lớp học, vui lòng thử lại.');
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
    }

    public function deleteClass(): void
    {
        $this->requirePostWithCsrf();

        $id    = $this->parsePositiveId($_POST['id'] ?? null);
        $class = $id !== null ? $this->model->getClassById($id) : null;

        if ($class === null) {
            $this->setFlash('danger', 'Lớp học không tồn tại.');
            $this->redirect('admin', 'classes');
        }

        $deps = $this->model->countClassDependencies($id);
        if (($deps['enrollments'] ?? 0) > 0) {
            $this->setFlash('danger', 'Không thể xóa lớp học đang có học viên đăng ký.');
            $this->redirect('admin', 'classes');
        }

        if ($this->model->deleteClass($id)) {
            $this->setFlash('success', 'Đã xóa lớp học "' . $class['class_name'] . '".');
        } else {
            $this->setFlash('danger', 'Không thể xóa lớp học, vui lòng thử lại.');
        }

        $this->redirect('admin', 'classes');
    }

    // ==================== 4. SAO LƯU & PHỤC HỒI (BACKUPS) ====================

    public function backups(): void
    {
        $settings     = $this->getBackupSettings();
        $deletedCount = $this->cleanupExpiredBackups((int) $settings['retention_days']);

        $dir          = $this->getBackupDir();
        $keyword      = trim((string) ($_GET['keyword'] ?? ''));
        $filterDate   = trim((string) ($_GET['date'] ?? ''));
        $filterStatus = trim((string) ($_GET['status'] ?? ''));

        $files = [];
        foreach (glob($dir . '/*.sql') ?: [] as $path) {
            $name          = basename($path);
            $createdAt     = filemtime($path);
            $ageDays       = (int) floor((time() - $createdAt) / 86400);
            $remainingDays = max(0, (int) $settings['retention_days'] - $ageDays);
            $type          = str_contains($name, '_auto_') ? 'Tự động' : 'Thủ công';
            $status        = 'Thành công';

            if ($keyword !== '' && stripos($name, $keyword) === false) {
                continue;
            }
            if ($filterDate !== '' && date('Y-m-d', $createdAt) !== $filterDate) {
                continue;
            }
            if ($filterStatus !== '' && $status !== $filterStatus) {
                continue;
            }

            $files[] = [
                'name'           => $name,
                'size'           => filesize($path),
                'created_at'     => $createdAt,
                'type'           => $type,
                'status'         => $status,
                'remaining_days' => $remainingDays,
            ];
        }

        usort($files, fn($a, $b) => $b['created_at'] <=> $a['created_at']);

        if ($deletedCount > 0) {
            $this->setFlash('info', "Hệ thống đã tự động xóa {$deletedCount} bản sao lưu quá hạn.");
        }

        $this->render('admin/backups/index', [
            'files'      => $files,
            'settings'   => $settings,
            'filters'    => [
                'keyword' => $keyword,
                'date'    => $filterDate,
                'status'  => $filterStatus,
            ],
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
        ]);
    }

    public function saveBackupSettings(): void
    {
        $this->requirePostWithCsrf();

        $frequency     = (string) ($_POST['frequency'] ?? 'daily');
        $time          = trim((string) ($_POST['backup_time'] ?? '02:00'));
        $dataType      = (string) ($_POST['data_type'] ?? 'full');
        $storagePath   = trim((string) ($_POST['storage_path'] ?? 'storage/backups'));
        $retentionDays = filter_var($_POST['retention_days'] ?? 90, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 365],
        ]) ?: 90;

        if (!in_array($frequency, ['daily', 'weekly'], true)) {
            $frequency = 'daily';
        }
        if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
            $time = '02:00';
        }

        $settings = [
            'frequency'      => $frequency,
            'backup_time'    => $time,
            'data_type'      => $dataType,
            'storage_path'   => $storagePath !== '' ? $storagePath : 'storage/backups',
            'retention_days' => $retentionDays,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        file_put_contents($this->getBackupSettingsFile(), json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->setFlash('success', 'Lịch sao lưu tự động đã được thiết lập thành công.');
        $this->redirect('admin', 'backups');
    }

    public function createBackup(): void
    {
        $this->requirePostWithCsrf();

        try {
            $settings = $this->getBackupSettings();
            $this->cleanupExpiredBackups((int) $settings['retention_days']);

            $sql      = $this->model->exportDatabaseSql();
            $filename = 'n2t2sk_backup_' . date('Ymd_His') . '.sql';
            file_put_contents($this->getBackupDir() . '/' . $filename, $sql);
            $this->setFlash('success', "Đã tạo bản sao lưu thành công: {$filename}");
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Lỗi sao lưu: ' . $e->getMessage());
        }

        $this->redirect('admin', 'backups');
    }

    public function downloadBackup(): void
    {
        $file = basename((string) ($_GET['file'] ?? ''));
        $path = $this->getBackupDir() . '/' . $file;

        if ($file === '' || !str_ends_with($file, '.sql') || !is_file($path)) {
            $this->setFlash('danger', 'File sao lưu không tồn tại.');
            $this->redirect('admin', 'backups');
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function restoreBackup(): void
    {
        $this->requirePostWithCsrf();

        $file = basename((string) ($_POST['file'] ?? ''));
        $path = $this->getBackupDir() . '/' . $file;

        if ($file === '' || !str_ends_with($file, '.sql') || !is_file($path)) {
            $this->setFlash('danger', 'File sao lưu không tồn tại.');
            $this->redirect('admin', 'backups');
        }

        try {
            $sqlContent = file_get_contents($path);
            $this->model->restoreDatabaseSql($sqlContent);
            $this->setFlash('success', "Đã phục hồi CSDL từ bản: {$file}");
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Lỗi phục hồi: ' . $e->getMessage());
        }

        $this->redirect('admin', 'backups');
    }

    // ==================== 5. CẤU HÌNH HỆ THỐNG & MẪU THÔNG BÁO ====================

    public function settings(): void
    {
        $settings  = $this->model->getAllSettings();
        $activeTab = trim((string) ($_GET['tab'] ?? 'notification'));
        if (!in_array($activeTab, ['notification', 'website', 'general'], true)) {
            $activeTab = 'notification';
        }

        $this->render('admin/settings/index', [
            'settings'   => $settings,
            'activeTab'  => $activeTab,
            'csrf_token' => $_SESSION['csrf_token'] ?? '',
        ]);
    }

    public function saveSettings(): void
    {
        $this->requirePostWithCsrf();

        $group = trim((string) ($_POST['group'] ?? 'notification'));
        if (!in_array($group, ['notification', 'website', 'general'], true)) {
            $group = 'notification';
        }

        $pairs = match ($group) {
            'notification' => [
                'tpl_account_title' => trim((string) ($_POST['tpl_account_title'] ?? '')),
                'tpl_account_body'  => trim((string) ($_POST['tpl_account_body'] ?? '')),
                'tpl_reset_title'   => trim((string) ($_POST['tpl_reset_title'] ?? '')),
                'tpl_reset_body'    => trim((string) ($_POST['tpl_reset_body'] ?? '')),
            ],
            'website' => [
                'site_name'        => trim((string) ($_POST['site_name'] ?? '')),
                'hotline'          => trim((string) ($_POST['hotline'] ?? '')),
                'support_email'    => trim((string) ($_POST['support_email'] ?? '')),
                'fanpage_url'      => trim((string) ($_POST['fanpage_url'] ?? '')),
                'zalo_oa_url'      => trim((string) ($_POST['zalo_oa_url'] ?? '')),
                'meta_title'       => trim((string) ($_POST['meta_title'] ?? '')),
                'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
                'meta_keywords'    => trim((string) ($_POST['meta_keywords'] ?? '')),
            ],
            'general' => [
                'date_format' => in_array($_POST['date_format'] ?? '', ['d/m/Y', 'Y-m-d'], true)
                    ? (string) $_POST['date_format']
                    : 'd/m/Y',
                'timezone'    => trim((string) ($_POST['timezone'] ?? 'Asia/Ho_Chi_Minh')) ?: 'Asia/Ho_Chi_Minh',
                'language'    => in_array($_POST['language'] ?? '', ['vi', 'en'], true)
                    ? (string) $_POST['language']
                    : 'vi',
            ],
        };

        try {
            $this->model->saveSettingsBatch($pairs, $group);
            $this->setFlash('success', 'Đã lưu cấu hình hệ thống thành công.');
        } catch (Throwable $e) {
            $this->setFlash('danger', 'Lưu cấu hình thất bại: ' . $e->getMessage());
        }

        $this->redirect('admin', 'settings', ['tab' => $group]);
    }

    public function testNotification(): void
    {
        $this->requirePostWithCsrf();

        $type     = trim((string) ($_POST['test_type'] ?? 'account'));
        $settings = $this->model->getAllSettings();

        $sampleData = [
            '{HoTen}'           => 'Nguyễn Văn A',
            '{TenDangNhap}'     => 'nguyenvana',
            '{LinkReset}'       => 'http://localhost:8080/N2T2SK/public/index.php?controller=auth&action=reset',
            '{ThoiGianHieuLuc}' => '15 phút',
        ];

        if ($type === 'reset') {
            $title = $settings['tpl_reset_title'] ?? 'Yêu cầu đặt lại mật khẩu';
            $body  = $settings['tpl_reset_body'] ?? 'Nhấn vào {LinkReset} để đặt lại mật khẩu (hiệu lực {ThoiGianHieuLuc}).';
        } else {
            $title = $settings['tpl_account_title'] ?? 'Chào mừng {HoTen} đến với hệ thống';
            $body  = $settings['tpl_account_body'] ?? 'Xin chào {HoTen}, tài khoản của bạn là: {TenDangNhap}.';
        }

        $_SESSION['settings_preview'] = [
            'title' => strtr($title, $sampleData),
            'body'  => strtr($body, $sampleData),
        ];

        $this->redirect('admin', 'settings', ['tab' => 'notification']);
    }

    // ==================== 6. QUẢN LÝ PHÂN QUYỀN (PERMISSIONS) ====================

    public function permissions(): void
    {
        $tab = trim((string) ($_GET['tab'] ?? 'roles'));
        if (!in_array($tab, ['roles', 'matrix', 'audit', 'logs'], true)) {
            $tab = 'roles';
        }

        $roleKeyword = trim((string) ($_GET['role_keyword'] ?? ''));
        $roles       = $this->model->getRoles($roleKeyword);

        $selectedRole = trim((string) ($_GET['role_code'] ?? 'teacher'));
        $roleCodes    = array_column($roles, 'role_code');
        if (!in_array($selectedRole, $roleCodes, true)) {
            $selectedRole = $roleCodes[0] ?? 'teacher';
        }

        $modules     = $this->model->getPermissionModules();
        $rolePermIds = $this->model->getRolePermissionIds($selectedRole);

        $userAudit = null;
        if (isset($_GET['user_id']) && $_GET['user_id'] !== '') {
            $uid = $this->parsePositiveId($_GET['user_id']);
            $userAudit = $uid !== null
                ? $this->model->getUserPermissionAudit($uid)
                : ['user' => null, 'permissions' => []];
        }

        $anomalies = $this->model->getPermissionAnomalies();

        $logFilters = [
            'logActor'  => trim((string) ($_GET['log_actor'] ?? '')),
            'logTarget' => trim((string) ($_GET['log_target'] ?? '')),
            'logFrom'   => trim((string) ($_GET['log_from'] ?? '')),
            'logTo'     => trim((string) ($_GET['log_to'] ?? '')),
        ];
        $logs = $this->model->getPermissionLogs($logFilters);

        $this->render('admin/permission/index', [
            'activeTab'    => $tab,
            'roles'        => $roles,
            'modules'      => $modules,
            'rolePermIds'  => $rolePermIds,
            'selectedRole' => $selectedRole,
            'roleKeyword'  => $roleKeyword,
            'userAudit'    => $userAudit,
            'anomalies'    => $anomalies,
            'logs'         => $logs,
            'logFilters'   => $logFilters,
            'csrf_token'   => $_SESSION['csrf_token'] ?? '',
        ]);
    }

    public function storeRole(): void
    {
        $this->requirePostWithCsrf();

        $code = (string) ($_POST['role_code'] ?? '');
        $name = (string) ($_POST['role_name'] ?? '');
        $desc = (string) ($_POST['description'] ?? '');

        $res = $this->model->createRole($code, $name, $desc);
        if ($res['ok']) {
            $actor = $this->currentAdminActor();
            $this->model->logPermissionChange(
                $actor['id'],
                $actor['name'],
                'Vai trò',
                strtolower(trim($code)),
                "Tạo vai trò mới: {$name}"
            );
        }

        $this->setFlash($res['ok'] ? 'success' : 'danger', $res['message']);
        $this->redirect('admin', 'permissions', ['tab' => 'roles']);
    }

    public function updateRole(): void
    {
        $this->requirePostWithCsrf();

        $id   = $this->parsePositiveId($_POST['id'] ?? null) ?? 0;
        $name = (string) ($_POST['role_name'] ?? '');
        $desc = (string) ($_POST['description'] ?? '');

        $res = $this->model->updateRole($id, $name, $desc);
        if ($res['ok']) {
            $actor = $this->currentAdminActor();
            $this->model->logPermissionChange(
                $actor['id'],
                $actor['name'],
                'Vai trò',
                "ID #{$id}",
                "Cập nhật vai trò thành: {$name}"
            );
        }

        $this->setFlash($res['ok'] ? 'success' : 'danger', $res['message']);
        $this->redirect('admin', 'permissions', ['tab' => 'roles']);
    }

    public function deleteRole(): void
    {
        $this->requirePostWithCsrf();

        $id  = $this->parsePositiveId($_POST['id'] ?? null) ?? 0;
        $res = $this->model->deleteRole($id);
        if ($res['ok']) {
            $actor = $this->currentAdminActor();
            $this->model->logPermissionChange(
                $actor['id'],
                $actor['name'],
                'Vai trò',
                "ID #{$id}",
                $res['message']
            );
        }

        $this->setFlash($res['ok'] ? 'success' : 'danger', $res['message']);
        $this->redirect('admin', 'permissions', ['tab' => 'roles']);
    }

    public function saveRolePermissions(): void
    {
        $this->requirePostWithCsrf();

        $roleCode = trim((string) ($_POST['role_code'] ?? ''));
        $permIds  = is_array($_POST['permission_ids'] ?? null) ? $_POST['permission_ids'] : [];

        $res = $this->model->saveRolePermissions($roleCode, $permIds);
        if ($res['ok']) {
            $actor = $this->currentAdminActor();
            $count = count($permIds);
            $this->model->logPermissionChange(
                $actor['id'],
                $actor['name'],
                'Ma trận quyền',
                $roleCode,
                "Cập nhật {$count} quyền cho vai trò {$roleCode}"
            );
            $this->setFlash('success', "Đã lưu cấu hình phân quyền ({$count} quyền) cho vai trò \"{$roleCode}\".");
        } else {
            $this->setFlash('danger', $res['message'] ?? 'Không thể lưu cấu hình phân quyền.');
        }

        $this->redirect('admin', 'permissions', ['tab' => 'matrix', 'role_code' => $roleCode]);
    }

    public function revokeUserPermission(): void
    {
        $this->requirePostWithCsrf();

        $userId = $this->parsePositiveId($_POST['user_id'] ?? null) ?? 0;
        $permId = $this->parsePositiveId($_POST['permission_id'] ?? null) ?? 0;

        $res = $this->model->revokeUserPermission($userId, $permId);
        if ($res['ok']) {
            $actor = $this->currentAdminActor();
            $this->model->logPermissionChange(
                $actor['id'],
                $actor['name'],
                'Tài khoản',
                "User #{$userId}",
                "Thu hồi quyền ID #{$permId}"
            );
        }

        $this->setFlash($res['ok'] ? 'success' : 'danger', $res['message']);
        $this->redirect('admin', 'permissions', ['tab' => 'audit', 'user_id' => $userId]);
    }

    // ==================== HELPER PRIVATE ====================

    private function currentAdminActor(): array
    {
        $user = method_exists($this, 'currentUser') ? $this->currentUser() : null;
        $id   = (int) ($user['id'] ?? $_SESSION['user_id'] ?? 0);
        $name = (string) ($user['full_name'] ?? $user['username'] ?? $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin');

        return ['id' => $id, 'name' => $name];
    }

    private function parsePositiveId(mixed $raw): ?int
    {
        if (is_int($raw)) {
            return $raw > 0 ? $raw : null;
        }
        if (is_string($raw) && ctype_digit($raw)) {
            $val = (int) $raw;
            return $val > 0 ? $val : null;
        }
        return null;
    }

    private function validateCourseInput(array $input, ?int $exceptId = null): array
    {
        $errors = [];

        if ($input['course_name'] === '') {
            $errors['course_name'] = 'Tên khóa học không được để trống.';
        } elseif (mb_strlen($input['course_name'], 'UTF-8') > 100) {
            $errors['course_name'] = 'Tên khóa học tối đa 100 ký tự.';
        } elseif ($this->model->isCourseNameUsed($input['course_name'], $exceptId)) {
            $errors['course_name'] = 'Tên khóa học đã tồn tại.';
        }

        $startValid = false;
        $endValid   = false;

        if ($input['start_date'] !== '') {
            if (!$this->isValidDate($input['start_date'])) {
                $errors['start_date'] = 'Ngày bắt đầu không đúng định dạng YYYY-MM-DD.';
            } else {
                $startValid = true;
            }
        }

        if ($input['end_date'] !== '') {
            if (!$this->isValidDate($input['end_date'])) {
                $errors['end_date'] = 'Ngày kết thúc không đúng định dạng YYYY-MM-DD.';
            } else {
                $endValid = true;
            }
        }

        if ($input['start_date'] !== '' && $input['end_date'] === '') {
            $errors['end_date'] = 'Vui lòng nhập ngày kết thúc khi đã chọn ngày bắt đầu.';
        } elseif ($input['start_date'] === '' && $input['end_date'] !== '') {
            $errors['start_date'] = 'Vui lòng nhập ngày bắt đầu khi đã chọn ngày kết thúc.';
        } elseif ($startValid && $endValid && $input['end_date'] < $input['start_date']) {
            $errors['end_date'] = 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.';
        }

        return $errors;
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

    private function validateClassInput(array $input, ?int $exceptId, int $currentTeacherId = 0): array
    {
        $errors = [];

        if ($input['class_name'] === '') {
            $errors['class_name'] = 'Tên lớp học không được để trống.';
        } elseif (mb_strlen($input['class_name'], 'UTF-8') > 50) {
            $errors['class_name'] = 'Tên lớp học tối đa 50 ký tự.';
        } elseif ($this->model->isClassNameUsed($input['class_name'], $input['course_id'], $exceptId)) {
            $errors['class_name'] = 'Tên lớp học đã tồn tại trong khóa học này.';
        }

        $targetStudents = (int) ($input['target_students'] ?? 0);
        if ($targetStudents < 0) {
            $errors['target_students'] = 'Sĩ số cố định không được là số âm.';
        } elseif ($targetStudents === 0) {
            $errors['target_students'] = 'Sĩ số cố định phải lớn hơn 0 (từ 1 đến 60 học viên).';
        } elseif ($targetStudents > 60) {
            $errors['target_students'] = 'Sĩ số cố định tối đa là 60 học viên.';
        } elseif ($exceptId !== null) {
            $enrolledCount = $this->model->getClassStudentCount($exceptId);
            if ($targetStudents < $enrolledCount) {
                $errors['target_students'] = 'Sĩ số cố định (' . $targetStudents . ') không thể nhỏ hơn số học viên hiện có trong lớp (' . $enrolledCount . ').';
            }
        }

        if ($input['course_id'] !== null) {
            $course = $this->model->getCourseById($input['course_id']);
            if ($course === null) {
                $errors['course_id'] = 'Khóa học được chọn không tồn tại.';
            } elseif (!empty($course['end_date'])) {
                $today     = new DateTimeImmutable('today');
                $courseEnd = DateTimeImmutable::createFromFormat('Y-m-d', (string) $course['end_date']);
                if ($courseEnd !== false && $courseEnd < $today) {
                    $errors['course_id'] = 'Khóa học "' . ($course['course_name'] ?? '') . '" đã kết thúc vào ngày ' . $courseEnd->format('d/m/Y') . ', không phù hợp để mở lớp mới.';
                }
            }
        }

        if ($input['teacher_id'] !== null) {
            $teacherStatus = $this->model->getTeacherStatus($input['teacher_id']);
            if ($teacherStatus === null) {
                $errors['teacher_id'] = 'Giáo viên phụ trách không tồn tại.';
            } elseif ($teacherStatus !== 'active' && $input['teacher_id'] !== $currentTeacherId) {
                $errors['teacher_id'] = 'Tài khoản giáo viên này đang bị khóa, không thể phân công mới.';
            }
        }

        if (empty($input['days_of_week'])) {
            $errors['days_of_week'] = 'Vui lòng chọn ít nhất một thứ học trong tuần.';
        }

        $startNorm = $this->normalizeTimeToSeconds($input['start_time']);
        $endNorm   = $this->normalizeTimeToSeconds($input['end_time']);

        if ($startNorm === null || $endNorm === null) {
            $errors['start_time'] = 'Giờ bắt đầu và giờ kết thúc không hợp lệ (định dạng HH:MM).';
        } else {
            if ($startNorm < '06:00:00' || $endNorm > '22:30:00') {
                $errors['start_time'] = 'Khung giờ học phải nằm trong thời gian hoạt động thực tế (06:00 – 22:30).';
            }

            $startSec = strtotime('1970-01-01 ' . $startNorm);
            $endSec   = strtotime('1970-01-01 ' . $endNorm);

            if ($endSec <= $startSec) {
                $errors['end_time'] = 'Giờ kết thúc phải lớn hơn giờ bắt đầu.';
            } elseif (($endSec - $startSec) < 30 * 60) {
                $errors['end_time'] = 'Thời lượng mỗi buổi học phải tối thiểu 30 phút.';
            } elseif (($endSec - $startSec) > 6 * 3600) {
                $errors['end_time'] = 'Thời lượng một buổi học không vượt quá 6 tiếng (kiểm tra lại giờ nhập).';
            }
        }

        if ($input['room'] !== '' && mb_strlen($input['room'], 'UTF-8') > 50) {
            $errors['room'] = 'Tên phòng học tối đa 50 ký tự.';
        }

        if (empty($errors) && $input['teacher_id'] !== null && $startNorm !== null && $endNorm !== null) {
            if ($this->model->hasTeacherScheduleConflict((int) $input['teacher_id'], $input['days_of_week'], $startNorm, $endNorm, $exceptId)) {
                $errors['teacher_id'] = 'Giáo viên đã có lịch dạy trùng thứ và khung giờ này ở lớp khác.';
            }
        }

        return $errors;
    }

    private function getBackupDir(): string
    {
        $dir = dirname(__DIR__, 2) . '/storage/backups';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return $dir;
    }

    private function getBackupSettingsFile(): string
    {
        return dirname(__DIR__, 2) . '/storage/backup_settings.json';
    }

    private function getBackupSettings(): array
    {
        $default = [
            'frequency'      => 'daily',
            'backup_time'    => '02:00',
            'data_type'      => 'Toàn bộ CSDL',
            'storage_path'   => 'storage/backups',
            'retention_days' => 90,
            'updated_at'     => null,
        ];

        $file = $this->getBackupSettingsFile();
        if (!is_file($file)) {
            return $default;
        }

        $data = json_decode((string) file_get_contents($file), true);
        return is_array($data) ? array_merge($default, $data) : $default;
    }

    private function cleanupExpiredBackups(int $retentionDays): int
    {
        $deleted       = 0;
        $maxAgeSeconds = max(1, $retentionDays) * 86400;

        foreach (glob($this->getBackupDir() . '/*.sql') ?: [] as $path) {
            if ((time() - filemtime($path)) >= $maxAgeSeconds) {
                if (@unlink($path)) {
                    $deleted++;
                }
            }
        }

        return $deleted;
    }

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

        if (!preg_match('/^\d+$/', $trimmed)) {
            return 'Số điện thoại chỉ được chứa ký tự số, không được có ký tự khác.';
        }

        if (!preg_match('/^0\d{9}$/', $trimmed)) {
            return 'Số điện thoại phải bắt đầu bằng 0 và gồm đúng 10 chữ số.';
        }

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
}                                                             