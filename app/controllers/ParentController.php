<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/ParentModel.php';

class ParentController extends BaseController
{
    private ParentModel $model;
    private int $parentId;

    public function __construct()
    {
        $this->requireRole('parent');

        $db = (new Database())->getConnection();
        $parentId = (new UserModel($db))->getProfileId('parent', (int) $_SESSION['user_id']);
        if ($parentId === null) {
            http_response_code(403);
            echo '403 - Tài khoản chưa được liên kết với hồ sơ phụ huynh';
            exit;
        }

        $this->parentId = $parentId;
        $this->model = new ParentModel($db);
    }

    // GET index.php?controller=parent&action=index
    public function index(): void
    {
        $baseUrl = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') . '/' : '';
        $currentUserId = (int) ($_SESSION['user_id'] ?? 0);

        // Lần đầu vào phân hệ phụ huynh sau khi đăng nhập/đổi tài khoản -> mở trang lịch học của con
        if (($_SESSION['parent_landed_user_id'] ?? 0) !== $currentUserId) {
            $_SESSION['parent_landed_user_id'] = $currentUserId;
            header('Location: ' . $baseUrl . 'index.php?controller=parent&action=schedule');
            exit;
        }

        $this->render('parent/index', [
            'profile'  => $this->model->getProfileByParentId($this->parentId),
            'children' => $this->model->getChildrenByParentId($this->parentId),
        ]);
    }

    // GET index.php?controller=parent&action=attendance[&id={student_id}&from=Y-m-d&to=Y-m-d&class_id=N]
    public function attendance(): void
    {
        $student = $this->resolveStudent();
        $studentId = (int) $student['id'];

        $from = $this->dateParam('from', date('Y-m-01'));
        $to = $this->dateParam('to', date('Y-m-t'));
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        $classId = $this->classIdFilter();

        $summary = $this->model->getAttendanceSummary($studentId, $from, $to, $classId);
        $total = array_sum($summary);
        // Quy ước nhóm: đi muộn (late) vẫn tính là có tham gia học
        $rate = $total > 0 ? round((($summary['present'] + $summary['late']) / $total) * 100, 1) : null;

        $this->render('parent/attendance', [
            'student'         => $student,
            'classes'         => $this->model->getClassesByStudent($studentId),
            'selectedClassId' => $classId,
            'from'            => $from,
            'to'              => $to,
            'summary'         => $summary,
            'rate'            => $rate,
            'details'         => $this->model->getAttendanceDetails($studentId, $from, $to, $classId),
        ]);
    }

    // GET index.php?controller=parent&action=scores[&id={student_id}&class_id=N]
    public function scores(): void
    {
        $student = $this->resolveStudent();
        $studentId = (int) $student['id'];
        $classId = $this->classIdFilter();

        $this->render('parent/scores', [
            'student'         => $student,
            'classes'         => $this->model->getClassesByStudent($studentId),
            'selectedClassId' => $classId,
            'scores'          => $this->model->getScoresByStudent($studentId, $classId),
        ]);
    }

    // GET index.php?controller=parent&action=tuitions[&id={student_id}&status=paid|unpaid]
    public function tuitions(): void
    {
        $student = $this->resolveStudent();

        $statusParam = $_GET['status'] ?? null;
        $status = in_array($statusParam, ['paid', 'unpaid'], true) ? $statusParam : null;

        $this->render('parent/tuitions', [
            'student'  => $student,
            'status'   => $status,
            'tuitions' => $this->model->getTuitionsByStudent((int) $student['id'], $status),
        ]);
    }

    // GET index.php?controller=parent&action=schedule[&id={student_id}]
    public function schedule(): void
    {
        $student = $this->resolveStudent();
        $studentId = (int) $student['id'];

        $this->render('parent/schedule', [
            'student'   => $student,
            'schedules' => $this->model->getScheduleByStudent($studentId),
        ]);
    }

    /** Lấy học viên theo ?id=...; nếu thiếu id (bấm từ menu trái) thì lấy con đầu tiên của phụ huynh. */
    private function resolveStudent(): array
    {
        $requestedId = $this->requestedStudentId();
        if ($requestedId > 0) {
            return $this->verifyGuardian($requestedId);
        }

        $children = $this->model->getChildrenByParentId($this->parentId);
        if ($children === []) {
            http_response_code(403);
            echo '403 - Tài khoản chưa được liên kết với học viên nào';
            exit;
        }

        return [
            'id'        => (int) $children[0]['id'],
            'full_name' => (string) $children[0]['full_name'],
        ];
    }

    /** Phụ huynh chỉ được xem con của mình; trả về ['id', 'full_name'] của học viên. */
    private function verifyGuardian(int $studentId): array
    {
        $student = $this->model->getChildByIdAndParent($studentId, $this->parentId);
        if ($student === null) {
            http_response_code(403);
            echo '403 - Bạn không có quyền xem thông tin học viên này';
            exit;
        }

        return $student;
    }

    private function requestedStudentId(): int
    {
        $id = $_GET['id'] ?? null;
        return is_string($id) && ctype_digit($id) ? (int) $id : 0;
    }

    private function classIdFilter(): ?int
    {
        $id = $_GET['class_id'] ?? null;
        if (is_string($id) && ctype_digit($id) && (int) $id > 0) {
            return (int) $id;
        }

        return null;
    }

    private function dateParam(string $key, string $default): string
    {
        $value = $_GET[$key] ?? null;
        return is_string($value) && $this->isValidDate($value) ? $value : $default;
    }

    private function isValidDate(string $s): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $s);
        return $d !== false && $d->format('Y-m-d') === $s;
    }
}