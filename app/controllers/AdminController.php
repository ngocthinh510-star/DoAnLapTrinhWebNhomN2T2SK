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
        $this->render('admin/users/create', [
            'roles'   => self::ROLES,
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

        if (in_array($old['role'], ['teacher', 'parent'], true) && $old['phone'] !== '') {
            if (!preg_match('/^0\d{9}$/', $old['phone'])) {
                $errors['phone'] = 'Số điện thoại phải gồm 10 số, bắt đầu bằng số 0.';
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
        $errors = [];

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

        if (in_array($user['role'], ['teacher', 'parent'], true) && $old['phone'] !== '') {
            if (!preg_match('/^0\d{9}$/', $old['phone'])) {
                $errors['phone'] = 'Số điện thoại phải gồm 10 số, bắt đầu bằng số 0.';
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

        $this->setFlash('success', 'Cập nhật tài khoản "' . $user['username'] . '" thành công.');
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
        ]);
    }

    public function createCourse(): void
    {
        $this->render('admin/courses/create', [
            'old'    => [],
            'errors' => [],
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
                'old'    => $input,
                'errors' => $errors,
            ]);
            return;
        }

        $result = $this->model->createCourse($input);
        if ($result['ok']) {
            $this->setFlash('success', 'Thêm khóa học "' . $input['course_name'] . '" thành công.');
            $this->redirect('admin', 'courses');
        }

        $this->setFlash('danger', $result['error']);
        $this->render('admin/courses/create', [
            'old'    => $input,
            'errors' => $errors,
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
            'course' => $course,
            'old'    => $course,
            'errors' => [],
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
                'course' => $course,
                'old'    => $input,
                'errors' => $errors,
            ]);
            return;
        }

        $result = $this->model->updateCourse($id, $input);
        if ($result['ok']) {
            $this->setFlash('success', 'Cập nhật khóa học "' . $input['course_name'] . '" thành công.');
            $this->redirect('admin', 'courses');
        }

        $this->setFlash('danger', $result['error']);
        $this->render('admin/courses/edit', [
            'course' => $course,
            'old'    => $input,
            'errors' => $errors,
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
        if ($result['ok']) {
            $this->setFlash('success', 'Đã xóa khóa học "' . $course['course_name'] . '".');
        } else {
            $this->setFlash('danger', $result['error']);
        }

        $this->redirect('admin', 'courses');
    }

    // ==================== 3. QUẢN LÝ LỚP HỌC (CLASSES) ====================

    public function classes(): void
    {
        $keyword   = trim((string) ($_GET['keyword'] ?? ''));
        $courseId  = max(0, (int) ($_GET['course_id'] ?? 0));
        $teacherId = max(0, (int) ($_GET['teacher_id'] ?? 0));
        $page      = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $limit     = 10;

        $result     = $this->model->searchClasses($keyword, $courseId, $teacherId, $page, $limit);
        $total      = $result['total'];
        $totalPages = max(1, (int) ceil($total / $limit));

        if ($page > $totalPages) {
            $page   = $totalPages;
            $result = $this->model->searchClasses($keyword, $courseId, $teacherId, $page, $limit);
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
        ]);
    }

    public function createClass(): void
    {
        $this->render('admin/classes/create', [
            'courses'  => $this->model->getAllCoursesForSelect(),
            'teachers' => $this->model->getAllTeachersForSelect(),
            'old'      => [],
            'errors'   => [],
        ]);
    }

    public function storeClass(): void
    {
        $this->requirePostWithCsrf();

        $raw    = $this->extractRawClassInput($_POST);
        $errors = $this->validateClassInput($raw, null);

        if (!empty($errors)) {
            $this->render('admin/classes/create', [
                'courses'  => $this->model->getAllCoursesForSelect(),
                'teachers' => $this->model->getAllTeachersForSelect(),
                'old'      => $raw,
                'errors'   => $errors,
            ]);
            return;
        }

        $payload = [
            'class_name' => $raw['class_name'],
            'course_id'  => $raw['course_id'] !== '' ? (int) $raw['course_id'] : null,
            'teacher_id' => $raw['teacher_id'] !== '' ? (int) $raw['teacher_id'] : null,
        ];

        $result = $this->model->createClass($payload);
        if ($result['ok']) {
            $this->setFlash('success', 'Thêm lớp học "' . $payload['class_name'] . '" thành công.');
            $this->redirect('admin', 'classes');
        }

        $this->setFlash('danger', $result['error']);
        $this->render('admin/classes/create', [
            'courses'  => $this->model->getAllCoursesForSelect(),
            'teachers' => $this->model->getAllTeachersForSelect(),
            'old'      => $raw,
            'errors'   => $errors,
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

        $this->render('admin/classes/edit', [
            'class'    => $class,
            'courses'  => $this->model->getAllCoursesForSelect(),
            'teachers' => $this->model->getAllTeachersForSelect(),
            'old'      => $class,
            'errors'   => [],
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

        $raw    = $this->extractRawClassInput($_POST);
        $errors = $this->validateClassInput($raw, $id, (int) ($class['teacher_id'] ?? 0));

        if (!empty($errors)) {
            $this->render('admin/classes/edit', [
                'class'    => $class,
                'courses'  => $this->model->getAllCoursesForSelect(),
                'teachers' => $this->model->getAllTeachersForSelect(),
                'old'      => $raw,
                'errors'   => $errors,
            ]);
            return;
        }

        $payload = [
            'class_name' => $raw['class_name'],
            'course_id'  => $raw['course_id'] !== '' ? (int) $raw['course_id'] : null,
            'teacher_id' => $raw['teacher_id'] !== '' ? (int) $raw['teacher_id'] : null,
        ];

        $result = $this->model->updateClass($id, $payload);
        if ($result['ok']) {
            $this->setFlash('success', 'Cập nhật lớp học "' . $payload['class_name'] . '" thành công.');
            $this->redirect('admin', 'classes');
        }

        $this->setFlash('danger', $result['error']);
        $this->render('admin/classes/edit', [
            'class'    => $class,
            'courses'  => $this->model->getAllCoursesForSelect(),
            'teachers' => $this->model->getAllTeachersForSelect(),
            'old'      => $raw,
            'errors'   => $errors,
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

        if ($this->model->classHasRelatedRecords($id)) {
            $this->setFlash(
                'danger',
                'Không thể xóa lớp "' . $class['class_name'] . '" vì đã có dữ liệu học viên, lịch học, điểm số hoặc điểm danh.'
            );
            $this->redirect('admin', 'classes');
        }

        $result = $this->model->deleteClass($id);
        if ($result['ok']) {
            $this->setFlash('success', 'Đã xóa lớp học "' . $class['class_name'] . '".');
        } else {
            $this->setFlash('danger', $result['error']);
        }

        $this->redirect('admin', 'classes');
    }

    // ==================== HELPER PRIVATE ====================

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

    private function extractRawClassInput(array $post): array
    {
        return [
            'class_name' => trim((string) ($post['class_name'] ?? '')),
            'course_id'  => trim((string) ($post['course_id'] ?? '')),
            'teacher_id' => trim((string) ($post['teacher_id'] ?? '')),
        ];
    }

    private function validateClassInput(array $raw, ?int $exceptId, int $currentTeacherId = 0): array
    {
        $errors   = [];
        $courseId = null;

        if ($raw['course_id'] !== '') {
            $validCid = $this->parsePositiveId($raw['course_id']);
            if ($validCid === null) {
                $errors['course_id'] = 'Khóa học không hợp lệ.';
            } elseif ($this->model->getCourseById($validCid) === null) {
                $errors['course_id'] = 'Khóa học được chọn không tồn tại.';
            } else {
                $courseId = $validCid;
            }
        }

        if ($raw['class_name'] === '') {
            $errors['class_name'] = 'Tên lớp học không được để trống.';
        } elseif (mb_strlen($raw['class_name'], 'UTF-8') > 50) {
            $errors['class_name'] = 'Tên lớp học tối đa 50 ký tự.';
        } elseif (!isset($errors['course_id']) && $this->model->isClassNameUsed($raw['class_name'], $courseId, $exceptId)) {
            $errors['class_name'] = 'Tên lớp học đã tồn tại trong khóa học này.';
        }

        if ($raw['teacher_id'] !== '') {
            $validTid = $this->parsePositiveId($raw['teacher_id']);
            if ($validTid === null) {
                $errors['teacher_id'] = 'Giáo viên phụ trách không hợp lệ.';
            } else {
                $teacherStatus = $this->model->getTeacherStatus($validTid);
                if ($teacherStatus === null) {
                    $errors['teacher_id'] = 'Giáo viên phụ trách không tồn tại.';
                } elseif ($teacherStatus !== 'active' && $validTid !== $currentTeacherId) {
                    $errors['teacher_id'] = 'Tài khoản giáo viên này đang bị khóa, không thể phân công mới.';
                }
            }
        }

        return $errors;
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

    // ==================== 4. SAO LƯU & PHỤC HỒI (BACKUPS) ====================

    public function backups(): void
    {
        // Tự động dọn dẹp các bản sao lưu đã hết hạn theo cấu hình
        $settings = $this->getBackupSettings();
        $deletedCount = $this->cleanupExpiredBackups((int) $settings['retention_days']);

        $dir = $this->getBackupDir();
        $keyword = trim((string) ($_GET['keyword'] ?? ''));
        $filterDate = trim((string) ($_GET['date'] ?? ''));
        $filterStatus = trim((string) ($_GET['status'] ?? ''));

        $files = [];
        foreach (glob($dir . '/*.sql') ?: [] as $path) {
            $name = basename($path);
            $createdAt = filemtime($path);
            $ageDays = (int) floor((time() - $createdAt) / 86400);
            $remainingDays = max(0, (int) $settings['retention_days'] - $ageDays);
            $type = str_contains($name, '_auto_') ? 'Tự động' : 'Thủ công';
            $status = 'Thành công';

            // Áp dụng bộ lọc tìm kiếm / ngày / trạng thái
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

            $sql = $this->model->exportDatabaseSql();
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
        $deleted = 0;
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
       // ==================== 5. CẤU HÌNH HỆ THỐNG & MẪU THÔNG BÁO ====================

    public function settings(): void
    {
        $settings = $this->model->getAllSettings();
        $activeTab = trim((string) ($_GET['tab'] ?? 'notification'));
        if (!in_array($activeTab, ['notification', 'website', 'general'], true)) {
            $activeTab = 'notification';
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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

        $group = (string) ($_POST['group'] ?? 'notification');
        if (!in_array($group, ['notification', 'website', 'general'], true)) {
            $group = 'notification';
        }

        $pairs = [];

        if ($group === 'notification') {
            $pairs = [
                'tpl_account_title' => trim((string) ($_POST['tpl_account_title'] ?? '')),
                'tpl_account_body'  => trim((string) ($_POST['tpl_account_body'] ?? '')),
                'tpl_reset_title'   => trim((string) ($_POST['tpl_reset_title'] ?? '')),
                'tpl_reset_body'    => trim((string) ($_POST['tpl_reset_body'] ?? '')),
            ];
        } elseif ($group === 'website') {
            $pairs = [
                'site_name'        => trim((string) ($_POST['site_name'] ?? '')),
                'hotline'          => trim((string) ($_POST['hotline'] ?? '')),
                'support_email'    => trim((string) ($_POST['support_email'] ?? '')),
                'fanpage_url'      => trim((string) ($_POST['fanpage_url'] ?? '')),
                'zalo_oa_url'      => trim((string) ($_POST['zalo_oa_url'] ?? '')),
                'meta_title'       => trim((string) ($_POST['meta_title'] ?? '')),
                'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
                'meta_keywords'    => trim((string) ($_POST['meta_keywords'] ?? '')),
            ];
        } elseif ($group === 'general') {
            $pairs = [
                'date_format' => (string) ($_POST['date_format'] ?? 'd/m/Y'),
                'timezone'    => (string) ($_POST['timezone'] ?? 'Asia/Ho_Chi_Minh'),
                'language'    => (string) ($_POST['language'] ?? 'vi'),
            ];
        }

        $this->model->saveSettingsBatch($pairs, $group);
        $_SESSION['flash'] = [
            'type'    => 'success',
            'message' => 'Đã lưu cấu hình thành công.',
        ];
        session_write_close();
        header('Location: index.php?controller=admin&action=settings&tab=' . $group);
        exit;
    }

    public function testNotification(): void
    {
        $type     = (string) ($_POST['test_type'] ?? 'account');
        $settings = $this->model->getAllSettings();

        $hoTen       = $_SESSION['full_name'] ?? $_SESSION['user']['full_name'] ?? 'Học viên';
        $tenDangNhap = $_SESSION['username'] ?? $_SESSION['user']['username'] ?? 'hocvien01';

        $sampleData = [
            '{HoTen}'           => $hoTen,
            '{TenDangNhap}'     => $tenDangNhap,
            '{LinkReset}'       => 'http://localhost:8080/N2T2SK/public/index.php?controller=auth&action=reset',
            '{ThoiGianHieuLuc}' => '15 phút',
        ];

        $title = match ($type) {
            'reset' => ($settings['tpl_reset_title'] ?? '') !== '' ? $settings['tpl_reset_title'] : 'Yêu cầu đặt lại mật khẩu',
            default => ($settings['tpl_account_title'] ?? '') !== '' ? $settings['tpl_account_title'] : 'Chào mừng {HoTen} đến với hệ thống',
        };

        $body = match ($type) {
            'reset' => ($settings['tpl_reset_body'] ?? '') !== '' ? $settings['tpl_reset_body'] : 'Nhấn vào {LinkReset} để đặt lại mật khẩu (hiệu lực {ThoiGianHieuLuc}).',
            default => ($settings['tpl_account_body'] ?? '') !== '' ? $settings['tpl_account_body'] : 'Xin chào {HoTen}, tài khoản của bạn là: {TenDangNhap}.',
        };

        $finalTitle = strtr((string) $title, $sampleData);
        $finalBody  = strtr((string) $body, $sampleData);

        $_SESSION['settings_preview'] = [
            'title' => $finalTitle,
            'body'  => $finalBody,
        ];

        session_write_close();
        header('Location: index.php?controller=admin&action=settings&tab=notification');
        exit;
    }
}