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

    // GET index.php?controller=teacher&action=scores&id=1&exam_name=Giua+ky
    public function scores(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);
            exit('405 - Phương thức không được hỗ trợ.');
        }

        $classes = $this->model->getTeacherClasses($this->teacherId);

        $classId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $classId = ($classId === false || $classId === null) ? 0 : $classId;

        $examName = trim((string) ($_GET['exam_name'] ?? ''));

        // Kiểm tra giáo viên có được phân công lớp hay không.
        if ($classId > 0) {
            $this->verifyClassTeacher($classId);
        }

        // Lấy danh sách học viên của lớp.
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

        $e = static fn ($value): string =>
            htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

        header('Content-Type: text/html; charset=UTF-8');

        echo '<h2>Nhập điểm học viên</h2>';

        // Hiển thị thông báo sau khi lưu.
        if (!empty($_SESSION['flash'])) {
            echo '<p>' . $e($_SESSION['flash']['message'] ?? '') . '</p>';
            unset($_SESSION['flash']);
        }

        // Form chọn lớp và tên bài kiểm tra.
        echo '<form method="GET" action="index.php">';
        echo '<input type="hidden" name="controller" value="teacher">';
        echo '<input type="hidden" name="action" value="scores">';

        echo '<label>Chọn lớp: </label>';
        echo '<select name="id" required>';
        echo '<option value="">-- Chọn lớp --</option>';

        foreach ($classes as $class) {
            $selected = ((int) $class['id'] === $classId)
                ? ' selected'
                : '';

            echo '<option value="' . $e($class['id']) . '"' . $selected . '>';
            echo $e($class['class_name']);

            if (!empty($class['course_name'])) {
                echo ' - ' . $e($class['course_name']);
            }

            echo '</option>';
        }

        echo '</select>';

        echo '<label> Tên bài kiểm tra: </label>';
        echo '<input type="text" name="exam_name" maxlength="100" value="'
            . $e($examName) . '" required>';

        echo '<button type="submit">Xem học viên</button>';
        echo '</form>';

        // Yêu cầu nhập tên bài kiểm tra trước khi hiển thị bảng điểm.
        if ($classId > 0 && $examName === '') {
            echo '<p>Vui lòng nhập tên bài kiểm tra trước khi xem danh sách học viên.</p>';
        }

        // Hiển thị danh sách học viên và bảng nhập điểm.
        if ($classId > 0 && $examName !== '') {
            echo '<h3>Danh sách học viên</h3>';

            echo '<form method="POST" action="index.php?controller=teacher&action=saveScores">';
            echo '<input type="hidden" name="class_id" value="' . $e($classId) . '">';
            echo '<input type="hidden" name="exam_name" value="' . $e($examName) . '">';

            // CSRF token.
            echo CsrfMiddleware::field();

            if (count($students) === 0) {
                echo '<p>Lớp này chưa có học viên đăng ký.</p>';
            } else {
                echo '<table border="1" cellpadding="8" cellspacing="0">';
                echo '<tr><th>STT</th><th>Họ và tên</th><th>Điểm (0–10)</th></tr>';

                foreach ($students as $index => $student) {
                    $studentId = (int) $student['student_id'];
                    $value = $oldScores[$studentId] ?? '';

                    echo '<tr>';
                    echo '<td>' . ($index + 1) . '</td>';
                    echo '<td>' . $e($student['full_name']) . '</td>';
                    echo '<td>';
                    echo '<input type="number" name="scores[' . $studentId . ']"'
                        . ' min="0" max="10" step="0.1" value="' . $e($value) . '">';
                    echo '</td>';
                    echo '</tr>';
                }

                echo '</table>';
                echo '<br><button type="submit">Lưu điểm</button>';
            }

            echo '</form>';
        }
    }

    // POST index.php?controller=teacher&action=saveScores
    public function saveScores(): void
    {
        // Bắt buộc POST và kiểm tra CSRF.
        $this->requirePostWithCsrf();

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

        // Chỉ giáo viên phụ trách lớp mới được lưu điểm.
        $this->verifyClassTeacher($classId);

        try {
            if (!is_array($scores)) {
                throw new InvalidArgumentException('Dữ liệu điểm không hợp lệ.');
            }

            // Gọi Model để kiểm tra và lưu điểm.
            $this->model->saveBatchScores(
                $classId,
                $examName,
                $scores
            );

            $this->setFlash('success', 'Lưu điểm thành công.');
        } catch (InvalidArgumentException $exception) {
            $this->setFlash('danger', $exception->getMessage());
        } catch (Throwable $exception) {
            $this->setFlash(
                'danger',
                'Có lỗi xảy ra khi lưu điểm. Vui lòng thử lại.'
            );
        }

        // Chuyển về trang nhập điểm sau khi xử lý POST.
        $this->redirect(
            'teacher',
            'scores',
            [
                'id' => $classId,
                'exam_name' => $examName
            ]
        );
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
