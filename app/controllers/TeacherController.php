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

    // GET hiển thị form, POST lưu điểm
    public function scores(): void
    {
        // Chỉ chấp nhận GET và POST
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($method === 'POST') {
            $this->requirePostWithCsrf();
        } elseif ($method !== 'GET') {
            http_response_code(405);
            exit('405 - Phương thức không được hỗ trợ.');
        }

        // Lấy danh sách lớp do giáo viên hiện tại phụ trách
        $classes = $this->model->getTeacherClasses($this->teacherId);

        $classId = (int) (
            $method === 'POST'
                ? ($_POST['class_id'] ?? 0)
                : ($_GET['class_id'] ?? 0)
        );

        $examName = trim((string) (
            $method === 'POST' ? ($_POST['exam_name'] ?? '') : ''
        ));

        $message = '';
        $error = '';
        $students = [];
        $oldScores = [];

        // Kết nối CSDL theo cấu hình sẵn có của dự án
        $db = (new Database())->getConnection();

        if (!$db instanceof PDO) {
            http_response_code(500);
            exit('Không thể kết nối cơ sở dữ liệu.');
        }

        // Nếu đã chọn lớp
        if ($classId > 0) {
            // Chặn truy cập lớp không thuộc giáo viên
            $this->verifyClassTeacher($classId);

            // Lấy danh sách học viên thực sự đăng ký lớp
            $stmt = $db->prepare(
                "SELECT s.id AS student_id, u.full_name
                 FROM enrollments e
                 JOIN students s ON s.id = e.student_id
                 JOIN users u ON u.id = s.user_id
                 WHERE e.class_id = ?
                 ORDER BY u.full_name ASC"
            );
            $stmt->execute([$classId]);
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Xử lý khi giáo viên gửi form
            if ($method === 'POST') {
                $scores = $_POST['scores'] ?? [];

                if ($examName === '') {
                    $error = 'Vui lòng nhập tên bài kiểm tra.';
                } elseif (mb_strlen($examName, 'UTF-8') > 100) {
                    $error = 'Tên bài kiểm tra không được vượt quá 100 ký tự.';
                } elseif (!is_array($scores)) {
                    $error = 'Dữ liệu điểm không hợp lệ.';
                } else {
                    // Lập danh sách ID học viên thuộc lớp đã chọn
                    $studentIds = [];

                    foreach ($students as $student) {
                        $studentIds[(int) $student['student_id']] = true;
                    }

                    $validScores = [];

                    // Kiểm tra toàn bộ dữ liệu trước khi lưu
                    foreach ($scores as $studentId => $value) {
                        $studentId = filter_var(
                            $studentId,
                            FILTER_VALIDATE_INT
                        );

                        if (
                            $studentId === false
                            || !isset($studentIds[$studentId])
                        ) {
                            $error = 'Có học viên không thuộc lớp đã chọn.';
                            break;
                        }

                        // Ô điểm để trống thì bỏ qua học viên đó
                        if (trim((string) $value) === '') {
                            continue;
                        }

                        if (!is_numeric($value)) {
                            $error = 'Điểm phải là một số.';
                            break;
                        }

                        $score = (float) $value;

                        if (
                            !is_finite($score)
                            || $score < 0
                            || $score > 10
                        ) {
                            $error = 'Điểm phải nằm trong khoảng từ 0 đến 10.';
                            break;
                        }

                        $validScores[] = [
                            'student_id' => (int) $studentId,
                            'score' => number_format($score, 2, '.', '')
                        ];
                    }

                    if ($error === '' && count($validScores) === 0) {
                        $error = 'Vui lòng nhập ít nhất một điểm.';
                    }

                    // Chỉ lưu khi toàn bộ dữ liệu hợp lệ
                    if ($error === '') {
                        try {
                            $db->beginTransaction();

                            foreach ($validScores as $item) {
                                // Tìm bản ghi mới nhất của học viên,
                                // lớp và bài kiểm tra này
                                $find = $db->prepare(
                                    "SELECT id
                                     FROM scores
                                     WHERE student_id = ?
                                       AND class_id = ?
                                       AND exam_name = ?
                                     ORDER BY id DESC
                                     LIMIT 1"
                                );

                                $find->execute([
                                    $item['student_id'],
                                    $classId,
                                    $examName
                                ]);

                                $existingId = $find->fetchColumn();

                                if ($existingId !== false) {
                                    // Đã có điểm: cập nhật bản ghi mới nhất
                                    $save = $db->prepare(
                                        "UPDATE scores
                                         SET score = ?
                                         WHERE id = ?"
                                    );

                                    $save->execute([
                                        $item['score'],
                                        $existingId
                                    ]);
                                } else {
                                    // Chưa có điểm: thêm bản ghi mới
                                    $save = $db->prepare(
                                        "INSERT INTO scores
                                         (student_id, class_id, exam_name, score)
                                         VALUES (?, ?, ?, ?)"
                                    );

                                    $save->execute([
                                        $item['student_id'],
                                        $classId,
                                        $examName,
                                        $item['score']
                                    ]);
                                }
                            }

                            $db->commit();
                            $message = 'Lưu điểm thành công.';
                        } catch (Throwable $exception) {
                            if ($db->inTransaction()) {
                                $db->rollBack();
                            }

                            $error = 'Có lỗi xảy ra khi lưu điểm. Vui lòng thử lại.';
                        }
                    }
                }
            }

            // Lấy điểm đã có để hiển thị lại trên form
            if ($examName !== '') {
                $stmt = $db->prepare(
                    "SELECT student_id, score
                     FROM scores
                     WHERE class_id = ? AND exam_name = ?
                     ORDER BY id DESC"
                );

                $stmt->execute([$classId, $examName]);

                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    $studentId = (int) $row['student_id'];

                    // Giữ bản ghi mới nhất nếu có dữ liệu trùng
                    if (!array_key_exists($studentId, $oldScores)) {
                        $oldScores[$studentId] = $row['score'];
                    }
                }
            }
        }

        // Hàm xử lý an toàn nội dung HTML
        $e = static function ($value): string {
            return htmlspecialchars(
                (string) ($value ?? ''),
                ENT_QUOTES,
                'UTF-8'
            );
        };

        header('Content-Type: text/html; charset=UTF-8');

        echo '<h2>Nhập điểm học viên</h2>';

        if ($message !== '') {
            echo '<p style="color:green;">' . $e($message) . '</p>';
        }

        if ($error !== '') {
            echo '<p style="color:red;">' . $e($error) . '</p>';
        }

        // Form chọn lớp
        echo '<form method="GET" action="index.php">';
        echo '<input type="hidden" name="controller" value="teacher">';
        echo '<input type="hidden" name="action" value="scores">';
        echo '<label>Chọn lớp: </label>';
        echo '<select name="class_id" required>';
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

        echo '</select> ';
        echo '<button type="submit">Xem học viên</button>';
        echo '</form>';

        // Form nhập điểm
        if ($classId > 0) {
            echo '<hr>';
            echo '<h3>Danh sách học viên</h3>';

            echo '<form method="POST" action="index.php?controller=teacher&action=scores">';
            echo '<input type="hidden" name="class_id" value="' . $e($classId) . '">';

            // CSRF token của dự án
            echo CsrfMiddleware::field();

            echo '<p>';
            echo '<label>Tên bài kiểm tra: </label>';
            echo '<input type="text" name="exam_name" maxlength="100" required value="' . $e($examName) . '">';
            echo '</p>';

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
                    echo '<input type="number"
                        name="scores[' . $studentId . ']"
                        min="0"
                        max="10"
                        step="0.01"
                        value="' . $e($value) . '">';
                    echo '</td>';
                    echo '</tr>';
                }

                echo '</table>';
                echo '<br>';
                echo '<button type="submit">Lưu điểm</button>';
            }

            echo '</form>';
        }
    }



    // ============ KHỐI ĐIỂM DANH (Khuyên, KY-05, nhánh feat/teacher-attendance) ============

    // GET index.php?controller=teacher&action=attendance
    public function attendance(): void
    {
        $this->underConstruction('Điểm danh');
    }
}
