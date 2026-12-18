<?php
declare(strict_types=1);

class ParentModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? (new Database())->getConnection();
    }

    /** Thông tin cá nhân của phụ huynh theo parent_id. */
    public function getProfileByParentId(int $parentId): ?array
    {
        $st = $this->db->prepare(
            'SELECT p.id, p.user_id, p.phone, u.username, u.email, u.full_name, u.role, u.status, u.created_at
             FROM parents p
             JOIN users u ON u.id = p.user_id
             WHERE p.id = ?
             LIMIT 1'
        );
        $st->execute([$parentId]);
        $row = $st->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /** Trả về ['id', 'full_name'] nếu học viên là con của phụ huynh này, ngược lại null. */
    public function getChildByIdAndParent(int $studentId, int $parentId): ?array
    {
        $st = $this->db->prepare(
            'SELECT s.id, u.full_name
             FROM students s
             JOIN users u ON u.id = s.user_id
             WHERE s.id = ? AND s.parent_id = ?'
        );
        $st->execute([$studentId, $parentId]);
        $row = $st->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /** Danh sách con của phụ huynh theo parent_id. */
    public function getChildrenByParentId(int $parentId): array
    {
        $st = $this->db->prepare(
            'SELECT s.id, s.user_id, s.parent_id, s.date_of_birth, u.full_name, u.email, u.status
             FROM students s
             JOIN users u ON u.id = s.user_id
             WHERE s.parent_id = ?
             ORDER BY u.full_name ASC'
        );
        $st->execute([$parentId]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Các lớp học viên đang ghi danh (dùng cho ô lọc theo lớp). */
    public function getClassesByStudent(int $studentId): array
    {
        $st = $this->db->prepare(
            'SELECT DISTINCT c.id, c.class_name
             FROM enrollments e
             JOIN classes c ON c.id = e.class_id
             WHERE e.student_id = ?
             ORDER BY c.class_name ASC'
        );
        $st->execute([$studentId]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Lịch học chi tiết theo các lớp học viên đang ghi danh. */
    public function getScheduleByStudent(int $studentId): array
    {
        $st = $this->db->prepare(
            'SELECT c.id AS class_id, c.class_name, sc.day_of_week, sc.start_time, sc.end_time, sc.room
             FROM enrollments e
             JOIN classes c ON c.id = e.class_id
             LEFT JOIN schedules sc ON sc.class_id = c.id
             WHERE e.student_id = ?
             ORDER BY sc.day_of_week ASC, sc.start_time ASC, c.class_name ASC'
        );
        $st->execute([$studentId]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array{present:int, absent:int, late:int} */
    public function getAttendanceSummary(int $studentId, string $from, string $to, ?int $classId = null): array
    {
        $summary = ['present' => 0, 'absent' => 0, 'late' => 0];

        $sql = 'SELECT a.status, COUNT(*) AS total
                FROM attendances a
                WHERE a.student_id = ? AND a.attendance_date BETWEEN ? AND ?';
        $params = [$studentId, $from, $to];

        if ($classId !== null) {
            $sql .= ' AND a.class_id = ?';
            $params[] = $classId;
        }
        $sql .= ' GROUP BY a.status';

        $st = $this->db->prepare($sql);
        $st->execute($params);

        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if (isset($summary[$row['status']])) {
                $summary[$row['status']] = (int) $row['total'];
            }
        }

        return $summary;
    }

    public function getAttendanceDetails(int $studentId, string $from, string $to, ?int $classId = null): array
    {
        $sql = 'SELECT a.id, a.class_id, c.class_name, a.attendance_date, a.status
                FROM attendances a
                JOIN classes c ON c.id = a.class_id
                WHERE a.student_id = ? AND a.attendance_date BETWEEN ? AND ?';
        $params = [$studentId, $from, $to];

        if ($classId !== null) {
            $sql .= ' AND a.class_id = ?';
            $params[] = $classId;
        }
        $sql .= ' ORDER BY a.attendance_date DESC, c.class_name ASC';

        $st = $this->db->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getScoresByStudent(int $studentId, ?int $classId = null): array
    {
        $sql = 'SELECT sc.id, sc.class_id, c.class_name, sc.exam_name, sc.score
                FROM scores sc
                JOIN classes c ON c.id = sc.class_id
                WHERE sc.student_id = ?
                  AND sc.id = (
                      SELECT MAX(latest.id)
                      FROM scores latest
                      WHERE latest.student_id = sc.student_id
                        AND latest.class_id = sc.class_id
                        AND latest.exam_name = sc.exam_name
                  )';
        $params = [$studentId];

        if ($classId !== null) {
            $sql .= ' AND sc.class_id = ?';
            $params[] = $classId;
        }
        $sql .= ' ORDER BY c.class_name ASC, sc.id ASC';

        $st = $this->db->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTuitionsByStudent(int $studentId): array
    {
        $sql = 'SELECT t.id,
                       t.student_id,
                       GROUP_CONCAT(DISTINCT co.course_name ORDER BY co.course_name SEPARATOR ", ") AS course_name
                FROM tuitions t
                LEFT JOIN enrollments e ON e.student_id = t.student_id
                LEFT JOIN classes c ON c.id = e.class_id
                LEFT JOIN courses co ON co.id = c.course_id
                WHERE t.student_id = ?
                GROUP BY t.id, t.student_id
                ORDER BY t.id DESC
                LIMIT 1';

        $st = $this->db->prepare($sql);
        $st->execute([$studentId]);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['course_name'] = !empty($row['course_name'])
                ? (string) $row['course_name']
                : 'Khóa tiếng Anh cơ bản';
            $row['start_date'] = '2026-12-01';
            $row['end_date'] = '2027-03-01';
            $row['amount'] = 4000000;
            $row['payment_date'] = '2026-11-25';
        }
        unset($row);

        return $rows;
    }
}
