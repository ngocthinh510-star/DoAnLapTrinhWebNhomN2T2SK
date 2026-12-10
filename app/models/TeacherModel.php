<?php
declare(strict_types=1);

/**
 * TeacherModel: toàn bộ SQL của phân hệ Giáo viên.
 * Mỗi người chỉ thêm hàm vào KHỐI của mình (giữa các dòng ====), không sửa khối người khác.
 */
class TeacherModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? (new Database())->getConnection();
    }

    // ============ DÙNG CHUNG (Ngọc, NG-04) - đừng khai báo lại ở khối khác ============

    /** Lấy teachers.id từ users.id (chỉ tài khoản đang active). */
    public function getTeacherIdByUserId(int $userId): ?int
    {
        $st = $this->db->prepare(
            "SELECT t.id FROM teachers t JOIN users u ON u.id = t.user_id
             WHERE t.user_id = ? AND u.role = 'teacher' AND u.status = 'active' LIMIT 1"
        );
        $st->execute([$userId]);
        $id = $st->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    /** Giáo viên có phụ trách lớp này không. */
    public function isTeacherOfClass(int $teacherId, int $classId): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM classes WHERE id = ? AND teacher_id = ?');
        $st->execute([$classId, $teacherId]);
        return (bool) $st->fetchColumn();
    }

    /** Danh sách lớp của giáo viên: id, class_name, course_name (có thể null). */
    public function getTeacherClasses(int $teacherId): array
    {
        $st = $this->db->prepare(
            'SELECT c.id, c.class_name, co.course_name
             FROM classes c LEFT JOIN courses co ON co.id = c.course_id
             WHERE c.teacher_id = ? ORDER BY c.class_name ASC'
        );
        $st->execute([$teacherId]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    // ============ KHỐI LỊCH DẠY (Ngọc, NG-05) ============

    /** Lịch dạy của giáo viên (mọi lớp mình phụ trách), sắp theo thứ rồi giờ bắt đầu. */
    public function getScheduleByTeacher(int $teacherId): array
    {
        $st = $this->db->prepare(
            "SELECT sc.id, sc.class_id, c.class_name, co.course_name, sc.day_of_week,
                    TIME_FORMAT(sc.start_time, '%H:%i') AS start_time,
                    TIME_FORMAT(sc.end_time, '%H:%i') AS end_time,
                    sc.room
             FROM schedules sc
             JOIN classes c ON c.id = sc.class_id
             LEFT JOIN courses co ON co.id = c.course_id
             WHERE c.teacher_id = ?
             ORDER BY sc.day_of_week ASC, sc.start_time ASC"
        );
        $st->execute([$teacherId]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    // ============ KHỐI NHẬP ĐIỂM (Quỳnh Trân, QT-05, nhánh feat/teacher-score) ============


    // ============ KHỐI ĐIỂM DANH (Khuyên, KY-05, nhánh feat/teacher-attendance) ============

}
