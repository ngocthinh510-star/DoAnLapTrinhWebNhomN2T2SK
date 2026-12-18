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

    /**
     * Lấy danh sách học viên đã đăng ký lớp để giáo viên nhập điểm.
     */
    public function getStudentsForScoring(int $classId): array
    {
        $st = $this->db->prepare(
            "SELECT s.id AS student_id, u.full_name
             FROM enrollments e
             JOIN students s ON s.id = e.student_id
             JOIN users u ON u.id = s.user_id
             WHERE e.class_id = ?
             ORDER BY u.full_name ASC"
        );

        $st->execute([$classId]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Chuẩn hóa và kiểm tra danh sách điểm trước khi lưu.
     */
    private function normalizeAndValidateScores(int $classId, string $examName, array $scores): array
    {
        $examName = trim($examName);

        if ($examName === '' || mb_strlen($examName, 'UTF-8') > 100) {
            throw new InvalidArgumentException('Tên bài kiểm tra không hợp lệ.');
        }

        $students = $this->getStudentsForScoring($classId);
        $studentIds = [];

        foreach ($students as $student) {
            $studentIds[(int) $student['student_id']] = true;
        }

        $validScores = [];

        foreach ($scores as $studentId => $value) {
            $id = filter_var($studentId, FILTER_VALIDATE_INT);

            if ($id === false || !isset($studentIds[$id])) {
                throw new InvalidArgumentException('Có học viên không thuộc lớp đã chọn.');
            }

            $raw = str_replace(',', '.', trim((string) $value));
            if ($raw === '') {
                continue;
            }

            if (!is_numeric($raw)) {
                throw new InvalidArgumentException('Điểm phải là một số.');
            }

            $score = (float) $raw;

            if (!is_finite($score) || $score < 0 || $score > 10) {
                throw new InvalidArgumentException('Điểm phải nằm trong khoảng từ 0 đến 10.');
            }

            $validScores[] = [
                'student_id' => (int) $id,
                'score'      => round($score, 2),
            ];
        }

        if (count($validScores) === 0) {
            throw new InvalidArgumentException('Vui lòng nhập ít nhất một điểm.');
        }

        return [$examName, $validScores];
    }

    /**
     * Lưu danh sách điểm của một lớp trong một bài kiểm tra (upsert theo student_id + class_id + exam_name).
     */
    public function saveBatchScores(int $classId, string $examName, array $scores): void
    {
        [$examName, $validScores] = $this->normalizeAndValidateScores($classId, $examName, $scores);

        try {
            $this->db->beginTransaction();

            $find = $this->db->prepare(
                "SELECT id
                 FROM scores
                 WHERE student_id = ?
                   AND class_id = ?
                   AND exam_name = ?
                 ORDER BY id DESC
                 LIMIT 1"
            );
            $upd = $this->db->prepare('UPDATE scores SET score = ? WHERE id = ?');
            $ins = $this->db->prepare(
                'INSERT INTO scores (student_id, class_id, exam_name, score) VALUES (?, ?, ?, ?)'
            );

            foreach ($validScores as $item) {
                $find->execute([$item['student_id'], $classId, $examName]);
                $existingId = $find->fetchColumn();

                if ($existingId !== false) {
                    $upd->execute([$item['score'], $existingId]);
                } else {
                    $ins->execute([$item['student_id'], $classId, $examName, $item['score']]);
                }
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Mỗi lần bấm Lưu bảng điểm sẽ INSERT thêm 1 bản ghi điểm mới (không ghi đè lịch sử cũ).
     */
    public function appendScoreEntry(
        int $teacherId,
        int $classId,
        string $examName,
        array $scores,
        array $studentNameMap = []
    ): void {
        [$examName, $validScores] = $this->normalizeAndValidateScores($classId, $examName, $scores);

        try {
            $this->db->beginTransaction();

            $ins = $this->db->prepare(
                'INSERT INTO scores (student_id, class_id, exam_name, score) VALUES (?, ?, ?, ?)'
            );

            foreach ($validScores as $item) {
                $ins->execute([$item['student_id'], $classId, $examName, $item['score']]);
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Lấy danh sách các lần lưu điểm của lớp để xổ ra khi bấm Hiển thị danh sách.
     */
    public function getSavedScoreEntries(int $classId, string $examFilter = ''): array
    {
        $hasCreatedAt = false;
        try {
            $chk = $this->db->query("SHOW COLUMNS FROM scores LIKE 'created_at'");
            $hasCreatedAt = $chk !== false && (bool) $chk->fetchColumn();
        } catch (Throwable $e) {
            $hasCreatedAt = false;
        }

        $selectCreated = $hasCreatedAt ? 'sc.created_at' : 'NULL AS created_at';
        $sql = "SELECT sc.id, sc.student_id, u.full_name, sc.exam_name, sc.score, {$selectCreated}
                FROM scores sc
                JOIN students s ON s.id = sc.student_id
                JOIN users u ON u.id = s.user_id
                WHERE sc.class_id = ?";
        $params = [$classId];

        $examFilter = trim($examFilter);
        if ($examFilter !== '') {
            $sql .= ' AND sc.exam_name LIKE ?';
            $params[] = '%' . $examFilter . '%';
        }

        $sql .= ' ORDER BY sc.id DESC';

        $st = $this->db->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);

        // Gom theo từng bài kiểm tra (hoặc mỗi đợt lưu nếu có chênh lệch > 5 giây khi có created_at)
        $entries = [];
        $indexByKey = [];

        foreach ($rows as $row) {
            $examName  = (string) ($row['exam_name'] ?? 'Bài kiểm tra');
            $createdAt = (string) ($row['created_at'] ?? '');
            $batchKey  = $examName . '|' . ($createdAt !== '' ? substr($createdAt, 0, 16) : 'batch_' . (int) $row['id']);

            if (!isset($indexByKey[$batchKey])) {
                $indexByKey[$batchKey] = count($entries);
                $entries[] = [
                    'exam_name'  => $examName,
                    'created_at' => $createdAt !== '' ? date('d/m/Y H:i', strtotime($createdAt)) : 'Đã lưu',
                    'items'      => [],
                ];
            }

            $idx = $indexByKey[$batchKey];
            $entries[$idx]['items'][] = [
                'student_id' => (int) $row['student_id'],
                'full_name'  => (string) ($row['full_name'] ?? ''),
                'score'      => $row['score'],
            ];
        }

        return $entries;
    }

    /**
     * Lấy điểm đã nhập của học viên trong lớp và bài kiểm tra.
     */
    public function getScoresForScoring(int $classId, string $examName): array
    {
        $st = $this->db->prepare(
            "SELECT student_id, score
             FROM scores
             WHERE class_id = ? AND exam_name = ?
             ORDER BY id DESC"
        );

        $st->execute([$classId, $examName]);

        $result = [];

        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $studentId = (int) $row['student_id'];

            if (!array_key_exists($studentId, $result)) {
                $result[$studentId] = $row['score'];
            }
        }

        return $result;
    }

    // ============ KHỐI ĐIỂM DANH (Khuyên, KY-05, nhánh feat/teacher-attendance) ============

    /** Lấy danh sách học viên của lớp kèm trạng thái điểm danh theo ngày/buổi học (Y-m-d). */
    public function getClassAttendanceByDate(int $classId, string $attendanceDate): array
    {
        $st = $this->db->prepare(
            'SELECT s.id AS student_id, u.full_name,
                    a.id AS attendance_id, a.status, a.note
             FROM enrollments e
             JOIN students s ON s.id = e.student_id
             JOIN users u ON u.id = s.user_id AND u.status = \'active\'
             LEFT JOIN attendances a
               ON a.student_id = s.id
              AND a.class_id = e.class_id
              AND a.attendance_date = ?
             WHERE e.class_id = ?
             ORDER BY u.full_name ASC, s.id ASC'
        );
        $st->execute([$attendanceDate, $classId]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Lưu/cập nhật điểm danh theo lớp và ngày/buổi học (chỉ chấp nhận present, absent, late). */
    public function saveClassAttendance(int $classId, string $attendanceDate, array $records): void
    {
        $allowedStatus = ['present', 'absent', 'late'];
        $enrollmentQuery = $this->db->prepare('SELECT student_id FROM enrollments WHERE class_id = ?');
        $enrollmentQuery->execute([$classId]);
        $enrolledStudentIds = array_fill_keys(
            array_map('intval', $enrollmentQuery->fetchAll(PDO::FETCH_COLUMN)),
            true
        );

        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare(
                'INSERT INTO attendances (student_id, class_id, attendance_date, status, note)
                 VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                   status = VALUES(status),
                   note = VALUES(note)'
            );

            foreach ($records as $studentId => $item) {
                $sid = (int) $studentId;
                if ($sid <= 0) {
                    continue;
                }
                if (!isset($enrolledStudentIds[$sid])) {
                    throw new InvalidArgumentException('Student is not enrolled in this class.');
                }
                if (!is_array($item)) {
                    throw new InvalidArgumentException('Invalid attendance record.');
                }
                $status = (string) ($item['status'] ?? 'present');
                if (!in_array($status, $allowedStatus, true)) {
                    $status = 'present';
                }
                $noteRaw = trim((string) ($item['note'] ?? ''));
                $note = $noteRaw === '' ? null : mb_substr($noteRaw, 0, 255);

                $st->execute([$sid, $classId, $attendanceDate, $status, $note]);
            }

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
