<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/TeacherModel.php';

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

    public function index(): void
    {
        $classes   = $this->model->getTeacherClasses($this->teacherId);
        $schedules = $this->model->getScheduleByTeacher($this->teacherId);
        $dayNames  = [
            2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4',
            5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'Chủ nhật',
        ];

        $this->render('teacher/index', [
            'classes'   => $classes,
            'schedules' => $schedules,
            'dayNames'  => $dayNames,
        ]);
    }

    private function verifyClassTeacher(int $classId): void
    {
        if (!$this->model->isTeacherOfClass($this->teacherId, $classId)) {
            http_response_code(403);
            exit('403 Forbidden - Bạn không được phân công giảng dạy lớp học này.');
        }
    }

    private function isValidDate(string $s): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $s);
        return $d !== false && $d->format('Y-m-d') === $s;
    }

    public function schedule(): void
    {
        $schedules = $this->model->getScheduleByTeacher($this->teacherId);
        $dayNames  = [2 => 'Thứ 2', 3 => 'Thứ 3', 4 => 'Thứ 4', 5 => 'Thứ 5', 6 => 'Thứ 6', 7 => 'Thứ 7', 8 => 'Chủ nhật'];

        if (!is_file(dirname(__DIR__) . '/views/teacher/schedule.php')) {
            $this->scheduleFallback($schedules, $dayNames);
            return;
        }

        $this->render('teacher/schedule', ['schedules' => $schedules, 'dayNames' => $dayNames]);
    }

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

    public function scores(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);
            exit('405 - Phương thức không được hỗ trợ.');
        }

        $classes = $this->model->getTeacherClasses($this->teacherId);

        $classId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($classId === false || $classId === null) {
            $classId = filter_input(INPUT_GET, 'class_id', FILTER_VALIDATE_INT);
        }
        $classId = ($classId === false || $classId === null) ? 0 : $classId;

        if ($classId <= 0 && !empty($classes)) {
            $classId = (int) $classes[0]['id'];
        }

        $examName   = trim((string) ($_GET['exam_name'] ?? ''));
        $showList   = isset($_GET['show_list']) && (string) $_GET['show_list'] === '1';

        if ($classId > 0) {
            $this->verifyClassTeacher($classId);
        }

        $students = ($classId > 0) ? $this->model->getStudentsForScoring($classId) : [];

        $oldScores = [];
        if ($classId > 0 && $examName !== '' && method_exists($this->model, 'getScoresForScoring')) {
            $oldScores = $this->model->getScoresForScoring($classId, $examName);
        }

        foreach ($students as &$student) {
            $studentId = (int) $student['student_id'];
            $student['score'] = $oldScores[$studentId] ?? '';
        }
        unset($student);

        $savedEntries = [];
        if ($classId > 0 && method_exists($this->model, 'getSavedScoreEntries')) {
            $savedEntries = $this->model->getSavedScoreEntries($classId, $showList ? $examName : '');
        }

        $flash = method_exists($this, 'getFlash') ? $this->getFlash() : null;
        $flashSuccess = null;
        $flashError   = null;

        if (is_array($flash)) {
            if (($flash['type'] ?? '') === 'success') {
                $flashSuccess = (string) ($flash['message'] ?? '');
            } elseif (!empty($flash['message'])) {
                $flashError = (string) $flash['message'];
            }
        }
        if ($flashSuccess === null && !empty($_SESSION['flash_success'])) {
            $flashSuccess = (string) $_SESSION['flash_success'];
            unset($_SESSION['flash_success']);
        }
        if ($flashError === null && !empty($_SESSION['flash_error'])) {
            $flashError = (string) $_SESSION['flash_error'];
            unset($_SESSION['flash_error']);
        }

        $this->render('teacher/scores', [
            'classes'         => $classes,
            'selectedClassId' => $classId,
            'examName'        => $examName,
            'students'        => $students,
            'oldScores'       => $oldScores,
            'savedEntries'    => $savedEntries,
            'showList'        => $showList,
            'flashSuccess'    => $flashSuccess,
            'flashError'      => $flashError,
        ]);
    }

    public function saveScores(): void
    {
        $this->requirePostWithCsrf();

        $classId  = filter_var($_POST['class_id'] ?? null, FILTER_VALIDATE_INT);
        $examName = trim((string) ($_POST['exam_name'] ?? ''));
        $scores   = $_POST['scores'] ?? [];

        if ($classId === false || $classId === null || $classId <= 0) {
            http_response_code(400);
            exit('Mã lớp không hợp lệ.');
        }
        $classId = (int) $classId;

        if ($examName === '') {
            http_response_code(400);
            exit('Vui lòng nhập tên bài kiểm tra.');
        }
        if (!is_array($scores)) {
            http_response_code(400);
            exit('Dữ liệu điểm không hợp lệ.');
        }

        $this->verifyClassTeacher($classId);

        $studentNameMap = [];
        foreach ($this->model->getStudentsForScoring($classId) as $st) {
            $studentNameMap[(int) $st['student_id']] = (string) ($st['full_name'] ?? '');
        }

        try {
            if (method_exists($this->model, 'appendScoreEntry')) {
                $this->model->appendScoreEntry($this->teacherId, $classId, $examName, $scores, $studentNameMap);
            } else {
                $this->model->saveBatchScores($classId, $examName, $scores);
            }

            $this->setFlash('success', 'Lưu điểm thành công.');
            $_SESSION['flash_success'] = 'Lưu điểm thành công.';
        } catch (InvalidArgumentException $e) {
            $this->setFlash('error', $e->getMessage());
            $_SESSION['flash_error'] = $e->getMessage();
        } catch (Throwable $e) {
            $this->setFlash('error', 'Có lỗi xảy ra khi lưu điểm.');
            $_SESSION['flash_error'] = 'Có lỗi xảy ra khi lưu điểm.';
        }

        $this->redirect('teacher', 'scores', [
            'class_id'  => $classId,
            'exam_name' => $examName,
            'show_list' => 1,
        ]);
    }

    // ============ KHỐI ĐIỂM DANH (Khuyên, KY-05, nhánh feat/teacher-attendance) ============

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
            'classes'         => $classes,
            'selectedClassId' => $classId,
            'attendanceDate'  => $date,
            'students'        => $students,
            'statuses'        => ['present', 'absent', 'late'],
        ]);
    }

    public function saveAttendance(): void
    {
        $this->requirePostWithCsrf();

        $classId = (int) ($_POST['class_id'] ?? 0);
        $date    = trim((string) ($_POST['attendance_date'] ?? $_POST['date'] ?? ''));
        $records = is_array($_POST['attendance'] ?? null) ? $_POST['attendance'] : [];

        // Accept the older form shape as well while existing pages are refreshed.
        if ($records === [] && is_array($_POST['status'] ?? null)) {
            foreach ($_POST['status'] as $studentId => $status) {
                $records[$studentId] = [
                    'status' => $status,
                    'note' => is_array($_POST['note'] ?? null) ? ($_POST['note'][$studentId] ?? '') : '',
                ];
            }
        }

        if ($classId <= 0 || !$this->isValidDate($date)) {
            http_response_code(400);
            exit('Dữ liệu lớp hoặc ngày điểm danh không hợp lệ.');
        }

        $this->verifyClassTeacher($classId);
        if ($records === []) {
            $this->setFlash('warning', 'Không có dữ liệu điểm danh để lưu.');
        } else {
            try {
                $this->model->saveClassAttendance($classId, $date, $records);
                $this->setFlash('success', 'Đã lưu điểm danh cho ' . count($records) . ' học viên.');
            } catch (Throwable $e) {
                error_log('Failed to save class attendance: ' . $e->getMessage());
                $this->setFlash('danger', 'Không thể lưu điểm danh. Vui lòng thử lại.');
            }
        }

        $this->redirect('teacher', 'attendance', ['class_id' => $classId, 'date' => $date]);
    }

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
            $sid       = (int) $row['student_id'];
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
