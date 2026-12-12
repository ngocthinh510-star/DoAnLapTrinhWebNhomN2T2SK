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

    // GET index.php?controller=teacher&action=scores
    public function scores(): void
    {
        $this->underConstruction('Nhập điểm');
    }

    // ============ KHỐI ĐIỂM DANH (Khuyên, KY-05, nhánh feat/teacher-attendance) ============

    // GET index.php?controller=teacher&action=attendance
    public function attendance(): void
    {
        $this->underConstruction('Điểm danh');
    }
}
