<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/TeacherModel.php';

/**
 * TeacherController: phân hệ Giáo viên.
 * Mỗi người chỉ sửa trong KHỐI của mình (giữa các dòng ====), không sửa khối người khác.
 * Thêm action POST mới (ví dụ saveAttendance) vào khối của mình, rồi thêm tên vào
 * $allowedRoutes['teacher'] trong public/index.php bằng PR nhỏ (chỉ sửa dòng 'teacher').
 */
class TeacherController extends BaseController
{
    private TeacherModel $model;
    private int $teacherId;

    public function __construct()
    {
        $this->requireRole('teacher');
        $this->model = new TeacherModel();

        $teacherId = $this->model->getTeacherIdByUserId((int) $_SESSION['user_id']);
        if ($teacherId === null) {
            http_response_code(403);
            exit('Tài khoản của bạn chưa được liên kết với hồ sơ giáo viên.');
        }
        $this->teacherId = $teacherId;
    }

    // Trang chủ giáo viên (logo trong header trỏ vào đây)
    public function index(): void
    {
        $this->redirect('teacher', 'schedule');
    }

    // ============ DÙNG CHUNG (Ngọc, NG-04) - đừng khai báo lại ở khối khác ============

    /** Chặn giáo viên thao tác lớp không phải của mình. */
    private function verifyClassTeacher(int $classId): void
    {
        if (!$this->model->isTeacherOfClass($this->teacherId, $classId)) {
            http_response_code(403);
            exit('403 Forbidden - Bạn không được phân công giảng dạy lớp học này.');
        }
    }

    /** Ngày đúng định dạng Y-m-d. */
    private function isValidDate(string $s): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $s);
        return $d !== false && $d->format('Y-m-d') === $s;
    }

    /** Hiện tạm thông báo cho đến khi người phụ trách viết xong action (xóa dòng gọi hàm này khi làm thật). */
    private function underConstruction(string $title): void
    {
        header('Content-Type: text/html; charset=UTF-8');
        echo '<p>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . ': chức năng đang được xây dựng.</p>';
    }

    // ============ KHỐI LỊCH DẠY (Ngọc, NG-05) ============

    // GET index.php?controller=teacher&action=schedule
    // View: teacher/schedule nhận $schedules (id, class_id, class_name, course_name, day_of_week,
    // start_time 'HH:MM', end_time 'HH:MM', room) và $dayNames (2..8 => 'Thứ 2'..'Chủ nhật')
    public function schedule(): void
    {
        $schedules = $this->model->getScheduleByTeacher($this->teacherId);
        $dayNames = [2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4', 5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'Chủ nhật'];

        // TẠM: chưa có view của Nhi (NG-08) thì hiện bảng đơn giản. Xóa khối if này khi view đã merge.
        if (!is_file(dirname(__DIR__) . '/views/teacher/schedule.php')) {
            $this->scheduleFallback($schedules, $dayNames);
            return;
        }

        $this->render('teacher/schedule', ['schedules' => $schedules, 'dayNames' => $dayNames]);
    }

// GET index.php?controller=teacher&action=classes
    public function classes(): void
    {
        $classes   = $this->model->getTeacherClasses($this->teacherId);
        $schedules = $this->model->getScheduleByTeacher($this->teacherId);
        $dayNames  = [2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4', 5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'Chủ nhật'];

        $schedulesByClass = [];
        foreach ($schedules as $row) {
            $cid = (int) $row['class_id'];
            $schedulesByClass[$cid][] = $row;
        }

        $this->render('teacher/classes', [
            'classes'          => $classes,
            'schedulesByClass' => $schedulesByClass,
            'dayNames'         => $dayNames,
        ]);
    }

    /** Bảng tạm cho lịch dạy (xóa cùng khối if ở trên khi có view thật). */
    private function scheduleFallback(array $schedules, array $dayNames): void
    {
        $e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
        header('Content-Type: text/html; charset=UTF-8');
        echo '<h3>Lịch dạy</h3>';
        if (!$schedules) {
            echo '<p>Chưa có lịch dạy.</p>';
            return;
        }
        echo '<table border="1" cellpadding="6"><tr><th>Thứ</th><th>Giờ</th><th>Lớp</th><th>Khóa học</th><th>Phòng</th></tr>';
        foreach ($schedules as $row) {
            echo '<tr><td>' . $e($dayNames[(int) $row['day_of_week']] ?? $row['day_of_week']) . '</td>'
               . '<td>' . $e($row['start_time']) . ' - ' . $e($row['end_time']) . '</td>'
               . '<td>' . $e($row['class_name']) . '</td>'
               . '<td>' . $e($row['course_name']) . '</td>'
               . '<td>' . $e($row['room']) . '</td></tr>';
        }
        echo '</table>';
    }

    // ============ KHỐI NHẬP ĐIỂM (Quỳnh Trân, QT-05, nhánh feat/teacher-score) ============

// GET index.php?controller=teacher&action=scores&class_id=1&exam_name=Giua+ky
public function scores(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        http_response_code(405);
        exit('405 - Phương thức không được hỗ trợ.');
    }

    // Lấy danh sách lớp của giáo viên.
    $classes = $this->model->getTeacherClasses($this->teacherId);

    $classId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($classId === false || $classId === null) {
    $classId = filter_input(INPUT_GET, 'class_id', FILTER_VALIDATE_INT);
}
$classId = ($classId === false || $classId === null) ? 0 : $classId;

    // Nếu chưa chọn lớp thì mặc định chọn lớp đầu tiên.
    if ($classId <= 0 && !empty($classes)) {
        $classId = (int) $classes[0]['id'];
    }

    // Nhận tên bài kiểm tra.
    $examName = trim((string) ($_GET['exam_name'] ?? ''));

    // Kiểm tra quyền truy cập lớp.
    if ($classId > 0) {
        $this->verifyClassTeacher($classId);
    }

    // Lấy danh sách học viên trong lớp.
    $students = ($classId > 0)
        ? $this->model->getStudentsForScoring($classId)
        : [];

    // Lấy điểm đã nhập trước đó.
    $oldScores = [];

    if ($classId > 0 && $examName !== '') {
        $oldScores = $this->model->getScoresForScoring(
            $classId,
            $examName
        );
    }

    // Gắn điểm cũ vào từng học viên.
    foreach ($students as &$student) {
        $studentId = (int) $student['student_id'];
        $student['score'] = $oldScores[$studentId] ?? '';
    }
    unset($student);

    // Gửi dữ liệu sang giao diện.
    $this->render('teacher/scores', [
        'classes' => $classes,
        'selectedClassId' => $classId,
        'examName' => $examName,
        'students' => $students,
        'oldScores' => $oldScores,
        'selectedClassId' => $classId,
    ]);
}


// POST index.php?controller=teacher&action=saveScores
public function saveScores(): void
{
    // Kiểm tra phương thức POST và CSRF.
    $this->requirePostWithCsrf();

    // Nhận dữ liệu từ biểu mẫu.
    $classId = filter_var(
        $_POST['class_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $examName = trim((string) ($_POST['exam_name'] ?? ''));
    $scores = $_POST['scores'] ?? [];

    // Kiểm tra mã lớp.
    if ($classId === false || $classId === null || $classId <= 0) {
        http_response_code(400);
        exit('Mã lớp không hợp lệ.');
    }

    $classId = (int) $classId;

    // Kiểm tra tên bài kiểm tra.
    if ($examName === '') {
        http_response_code(400);
        exit('Vui lòng nhập tên bài kiểm tra.');
    }

    // Kiểm tra dữ liệu điểm.
    if (!is_array($scores)) {
        http_response_code(400);
        exit('Dữ liệu điểm không hợp lệ.');
    }

    // Kiểm tra giáo viên có quyền nhập điểm cho lớp này không.
    $this->verifyClassTeacher($classId);

    try {
        // Lưu điểm của các học viên.
        $this->model->saveBatchScores(
            $classId,
            $examName,
            $scores
        );

        $this->setFlash('success', 'Lưu điểm thành công.');

    } catch (InvalidArgumentException $e) {
        $this->setFlash('error', $e->getMessage());

    } catch (Throwable $e) {
        $this->setFlash('error', 'Có lỗi xảy ra khi lưu điểm.');
    }

    // Quay lại trang nhập điểm sau khi lưu.
    $this->redirect('teacher', 'scores', [
        'class_id' => $classId,
        'exam_name' => $examName
    ]);
}
    // ============ KHỐI ĐIỂM DANH (Khuyên, KY-05, nhánh feat/teacher-attendance) ============
    // ============ KHỐI ĐIỂM DANH (Khuyên, KY-05, nhánh feat/teacher-attendance) ============

    // GET index.php?controller=teacher&action=attendance&class_id=1&date=2026-12-10
    public function attendance(): void
    {
        $classes = $this->model->getTeacherClasses($this->teacherId);
        $classId = isset($_GET['class_id']) && $_GET['class_id'] !== ''
            ? (int) $_GET['class_id']
            : (int) ($classes[0]['id'] ?? 0);

        $date = isset($_GET['date']) && $_GET['date'] !== ''
            ? trim((string) $_GET['date'])
            : date('Y-m-d');

        if (!$this->isValidDate($date)) {
            $date = date('Y-m-d');
        }

        $students = [];
        if ($classId > 0) {
            $this->verifyClassTeacher($classId);
            $students = $this->model->getClassAttendanceByDate($classId, $date);
        }

        $viewPath = dirname(__DIR__) . '/views/teacher/attendance.php';
        if (!is_file($viewPath)) {
            $this->attendanceFallback($classes, $classId, $date, $students);
            return;
        }

        $this->render('teacher/attendance', [
            'classes' => $classes,
            'selectedClassId' => $classId,
            'attendanceDate' => $date,
            'students' => $students,
            'statuses' => ['present', 'absent', 'late'],
        ]);
    }

    // POST index.php?controller=teacher&action=saveAttendance
    public function saveAttendance(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->redirect('teacher', 'attendance');
        }

        $classId = (int) ($_POST['class_id'] ?? 0);
        $date = trim((string) ($_POST['attendance_date'] ?? $_POST['date'] ?? ''));
        $records = is_array($_POST['attendance'] ?? null) ? $_POST['attendance'] : [];

        if ($classId <= 0 || !$this->isValidDate($date)) {
            http_response_code(400);
            exit('Dữ liệu lớp hoặc ngày điểm danh không hợp lệ.');
        }

        $this->verifyClassTeacher($classId);
        $this->model->saveClassAttendance($classId, $date, $records);

        $this->redirect('teacher', 'attendance', ['class_id' => $classId, 'date' => $date]);
    }

    /** Giao diện tạm khi chưa có view app/views/teacher/attendance.php. */
    private function attendanceFallback(array $classes, int $classId, string $date, array $students): void
    {
        $e = static fn ($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
        header('Content-Type: text/html; charset=UTF-8');
        echo '<h3>Điểm danh lớp học</h3>';

        echo '<form method="GET" action="">';
        echo '<input type="hidden" name="controller" value="teacher">';
        echo '<input type="hidden" name="action" value="attendance">';
        echo '<label>Lớp: <select name="class_id">';
        foreach ($classes as $c) {
            $sel = ((int) $c['id'] === $classId) ? ' selected' : '';
            echo '<option value="' . $e($c['id']) . '"' . $sel . '>' . $e($c['class_name']) . '</option>';
        }
        echo '</select></label> ';
        echo '<label>Ngày: <input type="date" name="date" value="' . $e($date) . '"></label> ';
        echo '<button type="submit">Xem</button>';
        echo '</form><br>';

        if ($classId <= 0 || !$students) {
            echo '<p>Không có học viên để hiển thị.</p>';
            return;
        }

        echo '<form method="POST" action="?controller=teacher&action=saveAttendance">';
        echo '<input type="hidden" name="class_id" value="' . $e($classId) . '">';
        echo '<input type="hidden" name="attendance_date" value="' . $e($date) . '">';
        echo '<table border="1" cellpadding="6"><tr><th>Học viên</th><th>Trạng thái</th><th>Ghi chú</th></tr>';
        foreach ($students as $row) {
            $sid = (int) $row['student_id'];
            $curStatus = (string) ($row['status'] ?? 'present');
            echo '<tr><td>' . $e($row['full_name']) . '</td><td><select name="attendance[' . $sid . '][status]">';
            foreach (['present' => 'Có mặt', 'absent' => 'Vắng', 'late' => 'Đi trễ'] as $val => $label) {
                $sel = ($curStatus === $val) ? ' selected' : '';
                echo '<option value="' . $e($val) . '"' . $sel . '>' . $e($label) . '</option>';
            }
            echo '</select></td><td><input type="text" name="attendance[' . $sid . '][note]" value="' . $e($row['note'] ?? '') . '"></td></tr>';
        }
        echo '</table><br><button type="submit">Lưu điểm danh</button></form>';
    }
    
}
