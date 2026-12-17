<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/StudentModel.php';

class StudentController extends BaseController
{
    private StudentModel $model;
    private int $studentId;

    public function __construct()
    {
        $this->requireRole('student');

        $this->model = new StudentModel();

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

    public function index(): void
    {
        $profile = $this->model->getStudentProfile($this->studentId);
        $classes = $this->model->getClassesByStudent($this->studentId);
        $summary = $this->model->getStudentSummary($this->studentId);

        $this->render('student/index', [
            'profile' => $profile,
            'classes' => $classes,
            'summary' => $summary
        ]);
    }

    public function schedule(): void
    {
        $schedules = $this->model->getScheduleByStudent($this->studentId);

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

    public function scores(): void
    {
        $scores = $this->model->getScoresByStudent($this->studentId);

        $this->render('student/scores', [
            'scores' => $scores
        ]);
    }

    public function tuitions(): void
    {
        $tuitions = $this->model->getTuitionsByStudent($this->studentId);

        $this->render('student/tuitions', [
            'tuitions' => $tuitions
        ]);
    }

    public function attendance(): void
    {
        $attendances = $this->model->getAttendanceByStudent($this->studentId);

        $this->render('student/attendance', [
            'attendances' => $attendances
        ]);
    }
}
