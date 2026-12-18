<?php
declare(strict_types=1);

class StudentModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? (new Database())->getConnection();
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
              AND sc.id = (
                  SELECT MAX(latest.id)
                  FROM scores latest
                  WHERE latest.student_id = sc.student_id
                    AND latest.class_id = sc.class_id
                    AND latest.exam_name = sc.exam_name
              )
            ORDER BY c.class_name, sc.exam_name
        ';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin học phí của học viên.
    public function getTuitionsByStudent(int $studentId): array
    {
        $sql = '
            SELECT id, student_id, course_name, start_date, end_date, amount, paid_date
            FROM tuitions
            WHERE student_id = ?
            ORDER BY id DESC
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
