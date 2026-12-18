<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/StudentModel.php';

class StudentController extends BaseController
{
    private StudentModel $model;
    private int $studentId;

    public function __construct()
    {
        // Kiểm tra tài khoản có quyền học viên.
        $this->requireRole('student');

        $this->model = new StudentModel();

        // Lấy ID hồ sơ học viên từ tài khoản đang đăng nhập.
        $userModel = new UserModel();

        $studentId = $userModel->getProfileId(
            'student',
            (int) $_SESSION['user_id']
        );

        if ($studentId === null) {
            http_response_code(403);
            exit('Tài khoản chưa được liên kết với hồ sơ học viên.');
        }

        $this->studentId = $studentId;
    }

    // Trang chủ học viên.
    public function index(): void
    {

        $schedules   = $this->model->getScheduleByStudent($this->studentId);
        $scores      = $this->model->getScoresByStudent($this->studentId);
        $attendances = $this->model->getAttendanceByStudent($this->studentId);

        $this->render('student/dashboard', [
            'schedules'   => $schedules,
            'scores'      => $scores,
            'attendances' => $attendances,
        ]);
    }


    // Xem thời khóa biểu.
    public function schedule(): void
    {
        $schedules = $this->model->getScheduleByStudent(
            $this->studentId
        );

        $dayNames = [
            2 => 'Thứ 2',
            3 => 'Thứ 3',
            4 => 'Thứ 4',
            5 => 'Thứ 5',
            6 => 'Thứ 6',
            7 => 'Thứ 7',
            8 => 'Chủ nhật'
        ];

        $this->render('student/schedule', [
            'schedules' => $schedules,
            'dayNames' => $dayNames
        ]);
    }

    // Xem bảng điểm.
    public function scores(): void
    {
        $scores = $this->model->getScoresByStudent(
            $this->studentId
        );

        $this->render('student/scores', [
            'scores' => $scores
        ]);
    }

    // Xem thông tin học phí.
    public function tuitions(): void
    {
        $tuitions = $this->model->getTuitionsByStudent(
            $this->studentId
        );

        $this->render('student/tuitions', [
            'tuitions' => $tuitions
        ]);
    }

    // Chức năng điểm danh đang chờ triển khai.
        // Xem lịch sử chuyên cần.
    public function attendance(): void
    {
        $attendances = $this->model->getAttendanceByStudent(
            $this->studentId
        );

        $this->render('student/attendance', [
            'attendances' => $attendances
        ]);
    }
}
    