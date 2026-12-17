<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/models/NotificationModel.php';

class NotificationController extends BaseController
{
    private NotificationModel $model;
    private int $userId;
    private string $role;

    public function __construct()
    {
        $userId = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
        if ($userId <= 0) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        global $pdo;
        $conn = $pdo ?? ($this->pdo ?? null);
        if (!$conn instanceof PDO && class_exists('Database')) {
            $conn = (new Database())->getConnection();
        }

        $this->userId = $userId;
        $this->role   = strtolower((string) ($_SESSION['role'] ?? $_SESSION['user']['role'] ?? ''));
        $this->model  = new NotificationModel($conn);
    }

    public function index(): void
    {
        $notifications = $this->model->getByUser($this->userId);
        $unreadCount   = $this->model->getUnreadCount($this->userId);
        $receivers     = $this->model->getAllowedReceivers($this->role);

        $this->render('notification/index', [
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
            'receivers'     => $receivers,
            'userRole'      => $this->role,
        ]);
    }

    public function send(): void
    {
        $this->requirePostWithCsrf();

        if (!in_array($this->role, ['admin', 'teacher'], true)) {
            http_response_code(403);
            exit('Bạn không có quyền gửi thông báo.');
        }

        $target  = trim((string) ($_POST['receiver_id'] ?? ''));
        $title   = trim((string) ($_POST['title'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        $type    = (string) ($_POST['type'] ?? 'urgent');
        $type    = in_array($type, ['urgent', 'system'], true) ? $type : 'urgent';

        // Giáo viên chỉ được gửi thông báo khẩn cho Admin
        if ($this->role !== 'admin') {
            $type = 'urgent';
        }

        if ($target === '' || $title === '' || $message === '') {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Vui lòng chọn người nhận và nhập đầy đủ tiêu đề, nội dung.'];
            header('Location: index.php?controller=notification&action=index');
            exit;
        }

        $allowedReceivers = $this->model->getAllowedReceivers($this->role);

        // Xử lý gửi hàng loạt (chỉ dành cho Admin)
        if ($this->role === 'admin' && in_array($target, ['all', 'role_teacher', 'role_student', 'role_parent'], true)) {
            $roleFilter = match ($target) {
                'role_teacher' => 'teacher',
                'role_student' => 'student',
                'role_parent'  => 'parent',
                default        => null,
            };

            $ids = [];
            foreach ($allowedReceivers as $r) {
                if ($roleFilter === null || $r['role'] === $roleFilter) {
                    $ids[] = (int) $r['id'];
                }
            }

            $sent = $this->model->createBulk($this->userId, $ids, $title, $message, $type);
            $_SESSION['flash'] = $sent > 0
                ? ['type' => 'success', 'message' => "Đã gửi thông báo đến {$sent} người nhận."]
                : ['type' => 'danger', 'message' => 'Không tìm thấy người nhận phù hợp.'];

            header('Location: index.php?controller=notification&action=index');
            exit;
        }

        // Gửi cho 1 người cụ thể
        $receiverId = filter_var($target, FILTER_VALIDATE_INT);
        $allowedIds = array_map('intval', array_column($allowedReceivers, 'id'));
        if (!$receiverId || !in_array($receiverId, $allowedIds, true)) {
            http_response_code(403);
            exit('Người nhận không hợp lệ với quyền hiện tại của bạn.');
        }

        $ok = $this->model->create($this->userId, (int) $receiverId, $title, $message, $type);
        $_SESSION['flash'] = $ok
            ? ['type' => 'success', 'message' => 'Đã gửi thông báo thành công.']
            : ['type' => 'danger', 'message' => 'Gửi thông báo thất bại, vui lòng thử lại.'];

        header('Location: index.php?controller=notification&action=index');
        exit;
    }

    public function markRead(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id && $id > 0) {
            $this->model->markAsRead((int) $id, $this->userId);
        }

        header('Location: index.php?controller=notification&action=index');
        exit;
    }

    public function markAllRead(): void
    {
        $this->model->markAllAsRead($this->userId);
        header('Location: index.php?controller=notification&action=index');
        exit;
    }
}