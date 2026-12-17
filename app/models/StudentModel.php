<?php
declare(strict_types=1);

class StudentModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? (new Database())->getConnection();
    }

    // Lấy thông tin cá nhân học viên.
    public function getStudentProfile(int $studentId): ?array
    {
        $sql = '
            SELECT
                s.id,
                s.date_of_birth,
                u.full_name,
                u.username,
                u.email,
                u.status
            FROM students s
            INNER JOIN users u ON s.user_id = u.id
            WHERE s.id = ?
            LIMIT 1
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Lấy danh sách lớp và khóa học học viên đang tham gia.
    public function getClassesByStudent(int $studentId): array
    {
        $sql = '
            SELECT DISTINCT
                c.id AS class_id,
                c.class_name,
                co.course_name
            FROM enrollments e
            INNER JOIN classes c ON e.class_id = c.id
            LEFT JOIN courses co ON c.course_id = co.id
            WHERE e.student_id = ?
            ORDER BY c.class_name ASC
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy số liệu tổng quan học tập.
    public function getStudentSummary(int $studentId): array
    {
        $sql = "
            SELECT
                (
                    SELECT COUNT(DISTINCT class_id)
                    FROM enrollments
                    WHERE student_id = ?
                ) AS total_classes,

                (
                    SELECT COUNT(*)
                    FROM scores
                    WHERE student_id = ?
                ) AS total_scores,

                (
                    SELECT AVG(score)
                    FROM scores
                    WHERE student_id = ?
                ) AS average_score,

                (
                    SELECT COUNT(*)
                    FROM attendances
                    WHERE student_id = ?
                ) AS total_attendance,

                (
                    SELECT COUNT(*)
                    FROM attendances
                    WHERE student_id = ?
                    AND status = 'present'
                ) AS present,

                (
                    SELECT COUNT(*)
                    FROM attendances
                    WHERE student_id = ?
                    AND status = 'absent'
                ) AS absent,

                (
                    SELECT COUNT(*)
                    FROM attendances
                    WHERE student_id = ?
                    AND status = 'late'
                ) AS late
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $studentId,
            $studentId,
            $studentId,
            $studentId,
            $studentId,
            $studentId,
            $studentId
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: [
            'total_classes' => 0,
            'total_scores' => 0,
            'average_score' => null,
            'total_attendance' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0
        ];
    }

    // Lấy thời khóa biểu của học viên.
    public function getScheduleByStudent(int $studentId): array
    {
        $sql = '
            SELECT
                c.id AS class_id,
                c.class_name,
                co.course_name,
                s.day_of_week,
                s.start_time,
                s.end_time,
                s.room
            FROM enrollments e
            INNER JOIN classes c ON e.class_id = c.id
            LEFT JOIN courses co ON c.course_id = co.id
            INNER JOIN schedules s ON c.id = s.class_id
            WHERE e.student_id = ?
            ORDER BY s.day_of_week, s.start_time
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy bảng điểm của học viên.
    public function getScoresByStudent(int $studentId): array
    {
        $sql = '
            SELECT
                sc.exam_name,
                sc.score,
                c.class_name,
                co.course_name
            FROM scores sc
            INNER JOIN classes c ON sc.class_id = c.id
            LEFT JOIN courses co ON c.course_id = co.id
            WHERE sc.student_id = ?
            ORDER BY c.class_name, sc.exam_name
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin học phí trực tiếp từ database.
    public function getTuitionsByStudent(int $studentId): array
    {
        $sql = '
            SELECT
                id,
                student_id,
                course_name,
                start_date,
                end_date,
                amount,
                paid_date
            FROM tuitions
            WHERE student_id = ?
            ORDER BY start_date DESC, id DESC
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy lịch sử chuyên cần của học viên.
    public function getAttendanceByStudent(int $studentId): array
    {
        $sql = '
            SELECT
                a.attendance_date,
                a.status,
                a.note,
                c.class_name
            FROM attendances a
            INNER JOIN classes c ON a.class_id = c.id
            WHERE a.student_id = ?
            ORDER BY a.attendance_date DESC, a.id DESC
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
