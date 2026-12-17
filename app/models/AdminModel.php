<?php
declare(strict_types=1);

class AdminModel
{
    private PDO $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // ==================== 0. DASHBOARD ====================

    public function getDashboardStats(): array
    {
        return [
            'total_users'   => (int) $this->conn->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'total_courses' => (int) $this->conn->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
            'total_classes' => (int) $this->conn->query("SELECT COUNT(*) FROM classes")->fetchColumn(),
        ];
    }

    // ==================== 1. QUẢN LÝ TÀI KHOẢN (USERS) ====================

    public function searchUsers(string $keyword = '', string $role = '', string $status = '', int $page = 1, int $limit = 10): array
    {
        $page   = max(1, $page);
        $limit  = max(1, $limit);
        $offset = ($page - 1) * $limit;

        $where  = [];
        $params = [];

        if ($keyword !== '') {
            $where[]        = "(username LIKE :kw1 OR full_name LIKE :kw2 OR email LIKE :kw3)";
            $like           = '%' . $keyword . '%';
            $params[':kw1'] = $like;
            $params[':kw2'] = $like;
            $params[':kw3'] = $like;
        }
        if ($role !== '') {
            $where[]         = "role = :role";
            $params[':role'] = $role;
        }
        if ($status !== '') {
            $where[]           = "status = :status";
            $params[':status'] = $status;
        }

        $whereSql = !empty($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

        // Đếm tổng bản ghi
        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM users {$whereSql}");
        foreach ($params as $key => $val) {
            $countStmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        // Lấy dữ liệu trang hiện tại (bắt buộc bindValue PDO::PARAM_INT cho LIMIT & OFFSET)
        $sql = "SELECT id, username, full_name, email, role, status, created_at
                FROM users
                {$whereSql}
                ORDER BY id ASC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'users' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
        ];
    }

    public function getUserById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, username, full_name, email, role, status, created_at
             FROM users WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getUserProfile(int $userId, string $role): array
    {
        if ($role === 'teacher') {
            $stmt = $this->conn->prepare("SELECT phone FROM teachers WHERE user_id = :uid LIMIT 1");
            $stmt->execute([':uid' => $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        }
        if ($role === 'parent') {
            $stmt = $this->conn->prepare("SELECT phone FROM parents WHERE user_id = :uid LIMIT 1");
            $stmt->execute([':uid' => $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        }
        if ($role === 'student') {
            $stmt = $this->conn->prepare("SELECT parent_id, date_of_birth FROM students WHERE user_id = :uid LIMIT 1");
            $stmt->execute([':uid' => $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        }
        return [];
    }

    public function getAllParents(): array
    {
        $sql = "SELECT p.id, u.full_name
                FROM parents p
                INNER JOIN users u ON p.user_id = u.id
                ORDER BY u.full_name ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function parentExists(int $parentId): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM parents WHERE id = :id");
        $stmt->execute([':id' => $parentId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function isUsernameUsed(string $username, ?int $exceptId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM users WHERE username = :username";
        if ($exceptId !== null) {
            $sql .= " AND id != :id";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        if ($exceptId !== null) {
            $stmt->bindValue(':id', $exceptId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn() > 0;
    }

    public function isEmailUsed(?string $email, ?int $exceptId = null): bool
    {
        if ($email === null || trim($email) === '') {
            return false;
        }
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        if ($exceptId !== null) {
            $sql .= " AND id != :id";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        if ($exceptId !== null) {
            $stmt->bindValue(':id', $exceptId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn() > 0;
    }

    public function createUserWithProfile(array $data): array
    {
        $email    = ($data['email'] === '') ? null : $data['email'];
        $phone    = (($data['phone'] ?? '') === '') ? null : $data['phone'];
        $parentId = (($data['parent_id'] ?? '') === '') ? null : (int) $data['parent_id'];
        $dob      = (($data['date_of_birth'] ?? '') === '') ? null : $data['date_of_birth'];

        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO users (username, email, password_hash, full_name, role, status)
                 VALUES (:username, :email, :password_hash, :full_name, :role, 'active')"
            );
            $stmt->execute([
                ':username'      => $data['username'],
                ':email'         => $email,
                ':password_hash' => $data['password_hash'],
                ':full_name'     => $data['full_name'],
                ':role'          => $data['role'],
            ]);
            $userId = (int) $this->conn->lastInsertId();

            if ($data['role'] === 'teacher') {
                $stmt = $this->conn->prepare("INSERT INTO teachers (user_id, phone) VALUES (:uid, :phone)");
                $stmt->execute([':uid' => $userId, ':phone' => $phone]);
            } elseif ($data['role'] === 'parent') {
                $stmt = $this->conn->prepare("INSERT INTO parents (user_id, phone) VALUES (:uid, :phone)");
                $stmt->execute([':uid' => $userId, ':phone' => $phone]);
            } elseif ($data['role'] === 'student') {
                $stmt = $this->conn->prepare(
                    "INSERT INTO students (user_id, parent_id, date_of_birth) VALUES (:uid, :pid, :dob)"
                );
                $stmt->execute([':uid' => $userId, ':pid' => $parentId, ':dob' => $dob]);
            }

            $this->conn->commit();
            return ['ok' => true];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            if ((string) $e->getCode() === '23000') {
                return ['ok' => false, 'error' => 'Tên đăng nhập hoặc email đã tồn tại.'];
            }
            return ['ok' => false, 'error' => 'Không thể tạo tài khoản, vui lòng thử lại.'];
        }
    }

    public function updateUserWithProfile(int $id, array $data): array
    {
        $email    = ($data['email'] === '') ? null : $data['email'];
        $phone    = (($data['phone'] ?? '') === '') ? null : $data['phone'];
        $parentId = (($data['parent_id'] ?? '') === '') ? null : (int) $data['parent_id'];
        $dob      = (($data['date_of_birth'] ?? '') === '') ? null : $data['date_of_birth'];

        try {
            $this->conn->beginTransaction();

            // Lấy role thật từ CSDL (không đổi role)
            $stmtRole = $this->conn->prepare("SELECT role FROM users WHERE id = :id LIMIT 1");
            $stmtRole->execute([':id' => $id]);
            $role = $stmtRole->fetchColumn();

            if ($role === false) {
                $this->conn->rollBack();
                return ['ok' => false, 'error' => 'Tài khoản không tồn tại.'];
            }

            $stmtUser = $this->conn->prepare("UPDATE users SET full_name = :n, email = :e WHERE id = :id");
            $stmtUser->execute([
                ':n'  => $data['full_name'],
                ':e'  => $email,
                ':id' => $id,
            ]);

            // ON DUPLICATE KEY UPDATE: có hồ sơ rồi thì UPDATE, chưa có (tạo thẳng từ DB) thì tự INSERT
            if ($role === 'teacher') {
                $stmt = $this->conn->prepare(
                    "INSERT INTO teachers (user_id, phone) VALUES (:uid, :phone)
                     ON DUPLICATE KEY UPDATE phone = VALUES(phone)"
                );
                $stmt->execute([':uid' => $id, ':phone' => $phone]);
            } elseif ($role === 'parent') {
                $stmt = $this->conn->prepare(
                    "INSERT INTO parents (user_id, phone) VALUES (:uid, :phone)
                     ON DUPLICATE KEY UPDATE phone = VALUES(phone)"
                );
                $stmt->execute([':uid' => $id, ':phone' => $phone]);
            } elseif ($role === 'student') {
                $stmt = $this->conn->prepare(
                    "INSERT INTO students (user_id, parent_id, date_of_birth) VALUES (:uid, :pid, :dob)
                     ON DUPLICATE KEY UPDATE parent_id = VALUES(parent_id), date_of_birth = VALUES(date_of_birth)"
                );
                $stmt->execute([':uid' => $id, ':pid' => $parentId, ':dob' => $dob]);
            }

            $this->conn->commit();
            return ['ok' => true];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            if ((string) $e->getCode() === '23000') {
                return ['ok' => false, 'error' => 'Email đã được sử dụng bởi tài khoản khác.'];
            }
            return ['ok' => false, 'error' => 'Không thể cập nhật tài khoản, vui lòng thử lại.'];
        }
    }

    public function countActiveAdmins(): int
    {
        $stmt = $this->conn->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'");
        return (int) $stmt->fetchColumn();
    }

    public function updateUserStatus(int $id, string $status): bool
    {
        $stmt = $this->conn->prepare("UPDATE users SET status = :s WHERE id = :id");
        return $stmt->execute([':s' => $status, ':id' => $id]);
    }

    public function resetPassword(int $id, string $newPasswordHash): bool
    {
        $stmt = $this->conn->prepare("UPDATE users SET password_hash = :p WHERE id = :id");
        return $stmt->execute([':p' => $newPasswordHash, ':id' => $id]);
    }

    // ==================== 2. QUẢN LÝ KHÓA HỌC (COURSES) ====================

    public function searchCourses(string $keyword = '', int $page = 1, int $limit = 10): array
    {
        $page   = max(1, $page);
        $limit  = max(1, $limit);
        $offset = ($page - 1) * $limit;

        $where  = [];
        $params = [];

        if ($keyword !== '') {
            $where[]       = "c.course_name LIKE :kw";
            $params[':kw'] = '%' . $keyword . '%';
        }

        $whereSql = !empty($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM courses c {$whereSql}");
        foreach ($params as $key => $val) {
            $countStmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT c.id, c.course_name, c.start_date, c.end_date,
                       (SELECT COUNT(*) FROM classes cl WHERE cl.course_id = c.id) AS total_classes
                FROM courses c
                {$whereSql}
                ORDER BY c.id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'courses' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total'   => $total,
        ];
    }

    public function getCourseById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, course_name, start_date, end_date FROM courses WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function isCourseNameUsed(string $courseName, ?int $exceptId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM courses WHERE course_name = :name";
        if ($exceptId !== null) {
            $sql .= " AND id != :id";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':name', $courseName, PDO::PARAM_STR);
        if ($exceptId !== null) {
            $stmt->bindValue(':id', $exceptId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn() > 0;
    }

    public function createCourse(array $data): array
    {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO courses (course_name, start_date, end_date)
                 VALUES (:name, :start_date, :end_date)"
            );
            $stmt->execute([
                ':name'       => $data['course_name'],
                ':start_date' => $data['start_date'] !== '' ? $data['start_date'] : null,
                ':end_date'   => $data['end_date'] !== '' ? $data['end_date'] : null,
            ]);
            return ['ok' => true];
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                return ['ok' => false, 'error' => 'Tên khóa học đã tồn tại.'];
            }
            return ['ok' => false, 'error' => 'Không thể thêm khóa học, vui lòng thử lại.'];
        }
    }

    public function updateCourse(int $id, array $data): array
    {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE courses
                 SET course_name = :name, start_date = :start_date, end_date = :end_date
                 WHERE id = :id"
            );
            $stmt->execute([
                ':name'       => $data['course_name'],
                ':start_date' => $data['start_date'] !== '' ? $data['start_date'] : null,
                ':end_date'   => $data['end_date'] !== '' ? $data['end_date'] : null,
                ':id'         => $id,
            ]);
            return ['ok' => true];
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                return ['ok' => false, 'error' => 'Tên khóa học đã tồn tại.'];
            }
            return ['ok' => false, 'error' => 'Không thể cập nhật khóa học, vui lòng thử lại.'];
        }
    }

    public function countClassesByCourse(int $courseId): int
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM classes WHERE course_id = :cid");
        $stmt->execute([':cid' => $courseId]);
        return (int) $stmt->fetchColumn();
    }

    public function deleteCourse(int $id): array
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM courses WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['ok' => true];
        } catch (PDOException $e) {
            return ['ok' => false, 'error' => 'Không thể xóa khóa học do đang có lớp học trực thuộc.'];
        }
    }

    // ==================== 3. QUẢN LÝ LỚP HỌC (CLASSES) ====================

    public function searchClasses(string $keyword = '', int $courseId = 0, int $teacherId = 0, string $status = '', int $page = 1, int $limit = 10): array
    {
        $page   = max(1, $page);
        $limit  = max(1, $limit);
        $offset = ($page - 1) * $limit;

        $where  = [];
        $params = [];

        if ($keyword !== '') {
            $where[]       = "cl.class_name LIKE :kw";
            $params[':kw'] = '%' . $keyword . '%';
        }
        if ($courseId > 0) {
            $where[]        = "cl.course_id = :cid";
            $params[':cid'] = $courseId;
        }
        if ($teacherId > 0) {
            $where[]        = "cl.teacher_id = :tid";
            $params[':tid'] = $teacherId;
        }
        if ($status === 'active') {
            $where[] = "(SELECT COUNT(*) FROM enrollments e WHERE e.class_id = cl.id) >= cl.target_students AND cl.target_students > 0";
        } elseif ($status === 'inactive') {
            $where[] = "((SELECT COUNT(*) FROM enrollments e WHERE e.class_id = cl.id) < cl.target_students OR cl.target_students <= 0)";
        }

        $whereSql = !empty($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM classes cl {$whereSql}");
        foreach ($params as $key => $val) {
            $countStmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT cl.id, cl.class_name, cl.course_id, cl.teacher_id, cl.target_students,
                       c.course_name, c.start_date AS course_start_date, c.end_date AS course_end_date,
                       u.full_name AS teacher_name,
                       (SELECT COUNT(*) FROM enrollments e WHERE e.class_id = cl.id) AS total_students,
                       (SELECT GROUP_CONCAT(
                           CONCAT('T', s.day_of_week, ' (', TIME_FORMAT(s.start_time, '%H:%i'), '-', TIME_FORMAT(s.end_time, '%H:%i'), ')')
                           ORDER BY s.day_of_week ASC, s.start_time ASC SEPARATOR ', '
                       ) FROM schedules s WHERE s.class_id = cl.id) AS schedule_summary
                FROM classes cl
                LEFT JOIN courses c ON cl.course_id = c.id
                LEFT JOIN teachers t ON cl.teacher_id = t.id
                LEFT JOIN users u ON t.user_id = u.id
                {$whereSql}
                ORDER BY cl.id ASC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $currentCount     = (int) ($row['total_students'] ?? 0);
            $targetCount      = (int) ($row['target_students'] ?? 15);
            $row['can_teach'] = ($currentCount >= $targetCount && $targetCount > 0);
        }
        unset($row);

        return [
            'classes' => $rows,
            'total'   => $total,
        ];
    }

    public function getAllCoursesForSelect(): array
    {
        $sql = "SELECT id, course_name, start_date, end_date
                FROM courses
                ORDER BY id ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllTeachersForSelect(): array
    {
        $sql = "SELECT t.id, u.full_name, u.email, t.phone, u.status
                FROM teachers t
                INNER JOIN users u ON t.user_id = u.id
                ORDER BY u.full_name ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTeacherStatus(int $teacherId): ?string
    {
        $stmt = $this->conn->prepare(
            "SELECT u.status
             FROM teachers t
             INNER JOIN users u ON t.user_id = u.id
             WHERE t.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $teacherId]);
        $status = $stmt->fetchColumn();
        return $status !== false ? (string) $status : null;
    }

    public function getClassById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, class_name, course_id, teacher_id, target_students
             FROM classes WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getClassStudentCount(int $classId): int
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM enrollments WHERE class_id = :cid");
        $stmt->execute([':cid' => $classId]);
        return (int) $stmt->fetchColumn();
    }

    public function getSchedulesByClassId(int $classId): array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, class_id, day_of_week, start_time, end_time, room
             FROM schedules
             WHERE class_id = :cid
             ORDER BY day_of_week ASC, start_time ASC"
        );
        $stmt->execute([':cid' => $classId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hasTeacherScheduleConflict(int $teacherId, array $daysOfWeek, string $startTime, string $endTime, ?int $exceptClassId = null): bool
    {
        if ($teacherId <= 0 || empty($daysOfWeek)) {
            return false;
        }

        $placeholders = implode(',', array_fill(0, count($daysOfWeek), '?'));
        $sql = "SELECT COUNT(*)
                FROM schedules s
                INNER JOIN classes cl ON s.class_id = cl.id
                WHERE cl.teacher_id = ?
                  AND s.day_of_week IN ({$placeholders})
                  AND s.start_time < ?
                  AND s.end_time > ?";

        $params = array_merge([$teacherId], $daysOfWeek, [$endTime, $startTime]);

        if ($exceptClassId !== null) {
            $sql .= " AND cl.id != ?";
            $params[] = $exceptClassId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function isClassNameUsed(string $className, ?int $courseId = null, ?int $exceptId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM classes WHERE class_name = :name";
        if ($courseId !== null) {
            $sql .= " AND course_id = :cid";
        } else {
            $sql .= " AND course_id IS NULL";
        }
        if ($exceptId !== null) {
            $sql .= " AND id != :id";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':name', $className, PDO::PARAM_STR);
        if ($courseId !== null) {
            $stmt->bindValue(':cid', $courseId, PDO::PARAM_INT);
        }
        if ($exceptId !== null) {
            $stmt->bindValue(':id', $exceptId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn() > 0;
    }

    public function countClassDependencies(int $classId): array
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM enrollments WHERE class_id = :cid");
        $stmt->execute([':cid' => $classId]);
        return [
            'enrollments' => (int) $stmt->fetchColumn(),
        ];
    }

    public function createClass(array $data): bool
    {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO classes (class_name, course_id, teacher_id, target_students)
                 VALUES (:name, :course_id, :teacher_id, :target_students)"
            );
            $stmt->execute([
                ':name'            => $data['class_name'],
                ':course_id'       => $data['course_id'],
                ':teacher_id'      => $data['teacher_id'],
                ':target_students' => (int) ($data['target_students'] ?? 15),
            ]);

            $classId = (int) $this->conn->lastInsertId();
            $this->replaceClassSchedules(
                $classId,
                $data['days_of_week'] ?? [],
                (string) ($data['start_time'] ?? ''),
                (string) ($data['end_time'] ?? ''),
                (string) ($data['room'] ?? '')
            );

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    public function updateClass(int $id, array $data): bool
    {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "UPDATE classes
                 SET class_name = :name, course_id = :course_id, teacher_id = :teacher_id, target_students = :target_students
                 WHERE id = :id"
            );
            $stmt->execute([
                ':name'            => $data['class_name'],
                ':course_id'       => $data['course_id'],
                ':teacher_id'      => $data['teacher_id'],
                ':target_students' => (int) ($data['target_students'] ?? 15),
                ':id'              => $id,
            ]);

            $this->replaceClassSchedules(
                $id,
                $data['days_of_week'] ?? [],
                (string) ($data['start_time'] ?? ''),
                (string) ($data['end_time'] ?? ''),
                (string) ($data['room'] ?? '')
            );

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    private function replaceClassSchedules(int $classId, array $daysOfWeek, string $startTime, string $endTime, string $room): void
    {
        $del = $this->conn->prepare("DELETE FROM schedules WHERE class_id = :cid");
        $del->execute([':cid' => $classId]);

        if (empty($daysOfWeek) || $startTime === '' || $endTime === '') {
            return;
        }

        $ins = $this->conn->prepare(
            "INSERT INTO schedules (class_id, day_of_week, start_time, end_time, room)
             VALUES (:cid, :day, :start_t, :end_t, :room)"
        );

        $roomVal = ($room !== '') ? $room : null;
        foreach ($daysOfWeek as $day) {
            $ins->execute([
                ':cid'     => $classId,
                ':day'     => (int) $day,
                ':start_t' => $startTime,
                ':end_t'   => $endTime,
                ':room'    => $roomVal,
            ]);
        }
    }

    public function classHasRelatedRecords(int $classId): bool
    {
        $tables = ['enrollments', 'schedules', 'scores', 'attendances'];
        foreach ($tables as $table) {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM {$table} WHERE class_id = :cid");
            $stmt->execute([':cid' => $classId]);
            if ((int) $stmt->fetchColumn() > 0) {
                return true;
            }
        }
        return false;
    }

    public function deleteClass(int $id): bool
    {
        try {
            $this->conn->beginTransaction();

            $delSchedules = $this->conn->prepare("DELETE FROM schedules WHERE class_id = :cid");
            $delSchedules->execute([':cid' => $id]);

            $stmt = $this->conn->prepare("DELETE FROM classes WHERE id = :id");
            $stmt->execute([':id' => $id]);

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    // ==================== 4. SAO LƯU & PHỤC HỒI (BACKUPS) ====================

    public function exportDatabaseSql(): string
    {
        $sql  = "-- N2T2SK Database Backup\n";
        $sql .= "-- Generated at: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tables = $this->conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $createRow = $this->conn->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
            $sql .= "-- Table structure for `{$table}`\n";
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createRow[1] . ";\n\n";

            $rows = $this->conn->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $sql .= "-- Dumping data for `{$table}`\n";
                foreach ($rows as $row) {
                    $cols = array_map(fn($c) => "`{$c}`", array_keys($row));
                    $vals = array_map(fn($v) => $v === null ? 'NULL' : $this->conn->quote((string) $v), array_values($row));
                    $sql .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        return $sql;
    }

    public function restoreDatabaseSql(string $sqlContent): void
    {
        $cleaned = preg_replace('/^--.*$/m', '', $sqlContent) ?? $sqlContent;
        $statements = preg_split('/;\s*(?:\r\n|\r|\n)/', $cleaned) ?: [];

        $this->conn->exec("SET FOREIGN_KEY_CHECKS=0;");
        try {
            foreach ($statements as $stmtSql) {
                $trimmed = trim($stmtSql);
                if ($trimmed !== '') {
                    $this->conn->exec($trimmed);
                }
            }
        } finally {
            $this->conn->exec("SET FOREIGN_KEY_CHECKS=1;");
        }
    }

    // ==================== 5. CẤU HÌNH HỆ THỐNG (SYSTEM SETTINGS) ====================

    public function getAllSettings(): array
    {
        $rows = $this->conn->query("SELECT setting_key, setting_value FROM system_settings")
                           ->fetchAll(PDO::FETCH_KEY_PAIR);
        return $rows ?: [];
    }

    public function saveSettingsBatch(array $pairs, string $group): void
    {
        $stmt = $this->conn->prepare("
            INSERT INTO system_settings (setting_key, setting_value, setting_group)
            VALUES (:k, :v, :g)
            ON DUPLICATE KEY UPDATE
                setting_value = VALUES(setting_value),
                setting_group = VALUES(setting_group)
        ");

        foreach ($pairs as $key => $val) {
            $stmt->execute([
                ':k' => $key,
                ':v' => $val,
                ':g' => $group,
            ]);
        }
    }

    // ==================== 6. QUẢN LÝ PHÂN QUYỀN (PERMISSIONS) ====================

    public function getRoles(string $keyword = ''): array
    {
        $sql = '
            SELECT
                r.id,
                r.role_code,
                r.role_name,
                r.description,
                r.is_system,
                COUNT(u.id) AS user_count
            FROM roles r
            LEFT JOIN users u ON LOWER(u.role) = LOWER(r.role_code)
            WHERE 1=1
        ';
        $params = [];

        if ($keyword !== '') {
            $sql .= ' AND (r.role_code LIKE :kw OR r.role_name LIKE :kw OR r.description LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $sql .= ' GROUP BY r.id, r.role_code, r.role_name, r.description, r.is_system ORDER BY r.is_system DESC, r.id ASC';

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createRole(string $roleCode, string $roleName, string $description): array
    {
        $roleCode = strtolower(trim($roleCode));
        $roleName = trim($roleName);
        $description = trim($description);

        if (!preg_match('/^[a-z0-9_]{2,50}$/', $roleCode)) {
            return ['ok' => false, 'message' => 'Mã vai trò chỉ gồm chữ thường, số và dấu gạch dưới (2-50 ký tự).'];
        }
        if ($roleName === '') {
            return ['ok' => false, 'message' => 'Tên vai trò không được để trống.'];
        }

        $check = $this->conn->prepare('SELECT id FROM roles WHERE role_code = :code LIMIT 1');
        $check->execute([':code' => $roleCode]);
        if ($check->fetch()) {
            return ['ok' => false, 'message' => 'Mã vai trò này đã tồn tại.'];
        }

        $stmt = $this->conn->prepare('
            INSERT INTO roles (role_code, role_name, description, is_system)
            VALUES (:role_code, :role_name, :description, 0)
        ');
        $stmt->execute([
            ':role_code'   => $roleCode,
            ':role_name'   => $roleName,
            ':description' => $description !== '' ? $description : null,
        ]);

        return ['ok' => true, 'message' => "Đã tạo vai trò {$roleName} ({$roleCode})."];
    }

    public function updateRole(int $id, string $roleName, string $description): array
    {
        $roleName = trim($roleName);
        $description = trim($description);

        if ($id <= 0 || $roleName === '') {
            return ['ok' => false, 'message' => 'Dữ liệu cập nhật vai trò không hợp lệ.'];
        }

        $stmt = $this->conn->prepare('
            UPDATE roles
            SET role_name = :role_name, description = :description
            WHERE id = :id
        ');
        $stmt->execute([
            ':id'          => $id,
            ':role_name'   => $roleName,
            ':description' => $description !== '' ? $description : null,
        ]);

        return ['ok' => true, 'message' => 'Đã cập nhật thông tin vai trò.'];
    }

    public function deleteRole(int $id): array
    {
        if ($id <= 0) {
            return ['ok' => false, 'message' => 'Vai trò không hợp lệ.'];
        }

        $stmt = $this->conn->prepare('SELECT id, role_code, role_name, is_system FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $role = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$role) {
            return ['ok' => false, 'message' => 'Không tìm thấy vai trò cần xóa.'];
        }
        if ((int) $role['is_system'] === 1) {
            return ['ok' => false, 'message' => 'Không thể xóa vai trò hệ thống.'];
        }

        $userStmt = $this->conn->prepare('SELECT COUNT(*) FROM users WHERE LOWER(role) = LOWER(:code)');
        $userStmt->execute([':code' => $role['role_code']]);
        if ((int) $userStmt->fetchColumn() > 0) {
            return ['ok' => false, 'message' => 'Vai trò đang có tài khoản sử dụng, không thể xóa.'];
        }

        $del = $this->conn->prepare('DELETE FROM roles WHERE id = :id');
        $del->execute([':id' => $id]);

        return ['ok' => true, 'message' => "Đã xóa vai trò {$role['role_name']}."];
    }

    public function getPermissionModules(): array
    {
        $stmt = $this->conn->query('
            SELECT id, module_key, module_name, action_key, perm_key
            FROM permissions
            ORDER BY sort_order ASC, id ASC
        ');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $modules = [];
        foreach ($rows as $row) {
            $mKey = (string) $row['module_key'];
            if (!isset($modules[$mKey])) {
                $modules[$mKey] = [
                    'module_key'  => $mKey,
                    'module_name' => (string) $row['module_name'],
                    'actions'     => [],
                ];
            }
            $modules[$mKey]['actions'][(string) $row['action_key']] = [
                'id'       => (int) $row['id'],
                'perm_key' => (string) $row['perm_key'],
            ];
        }

        return array_values($modules);
    }

    public function getRolePermissionIds(string $roleCode): array
    {
        $stmt = $this->conn->prepare('
            SELECT rp.permission_id
            FROM role_permissions rp
            INNER JOIN roles r ON r.id = rp.role_id
            WHERE r.role_code = :role_code
        ');
        $stmt->execute([':role_code' => $roleCode]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function saveRolePermissions(string $roleCode, array $permissionIds): array
    {
        $stmt = $this->conn->prepare('SELECT id, role_name FROM roles WHERE role_code = :code LIMIT 1');
        $stmt->execute([':code' => $roleCode]);
        $role = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$role) {
            return ['ok' => false, 'message' => 'Vai trò không tồn tại.'];
        }

        $validIds = array_values(array_unique(array_filter(array_map('intval', $permissionIds), fn($v) => $v > 0)));

        $this->conn->beginTransaction();
        try {
            $del = $this->conn->prepare('DELETE FROM role_permissions WHERE role_id = :role_id');
            $del->execute([':role_id' => (int) $role['id']]);

            if (!empty($validIds)) {
                $ins = $this->conn->prepare('INSERT INTO role_permissions (role_id, permission_id) VALUES (:role_id, :perm_id)');
                foreach ($validIds as $pid) {
                    $ins->execute([
                        ':role_id' => (int) $role['id'],
                        ':perm_id' => $pid,
                    ]);
                }
            }

            $this->conn->commit();
            return ['ok' => true, 'message' => "Đã lưu phân quyền cho vai trò {$role['role_name']}."];
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ['ok' => false, 'message' => 'Lưu ma trận phân quyền thất bại.'];
        }
    }

    public function getUserPermissionAudit(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $uStmt = $this->conn->prepare('SELECT id, username, full_name, role FROM users WHERE id = :id LIMIT 1');
        $uStmt->execute([':id' => $userId]);
        $user = $uStmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return ['user' => null, 'permissions' => []];
        }

        $rolePermIds = $this->getRolePermissionIds((string) $user['role']);
        $rolePermSet = array_flip($rolePermIds);

        $upStmt = $this->conn->prepare('SELECT permission_id, is_allowed FROM user_permissions WHERE user_id = :uid');
        $upStmt->execute([':uid' => $userId]);
        $overrides = [];
        foreach ($upStmt->fetchAll(PDO::FETCH_ASSOC) as $ov) {
            $overrides[(int) $ov['permission_id']] = (int) $ov['is_allowed'];
        }

        $pStmt = $this->conn->query('SELECT id, module_name, action_key FROM permissions ORDER BY sort_order ASC, id ASC');
        $perms = [];
        foreach ($pStmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
            $pid = (int) $p['id'];
            $fromRole = isset($rolePermSet[$pid]);

            if (isset($overrides[$pid])) {
                $allowed = $overrides[$pid] === 1;
                $source = $allowed ? 'Cấp riêng (Override)' : 'Thu hồi riêng (Override)';
            } else {
                $allowed = $fromRole;
                $source = $fromRole ? 'Theo vai trò (' . $user['role'] . ')' : 'Mặc định không có';
            }

            $perms[] = [
                'id'          => $pid,
                'module_name' => $p['module_name'],
                'action_key'  => $p['action_key'],
                'allowed'     => $allowed,
                'source'      => $source,
            ];
        }

        return ['user' => $user, 'permissions' => $perms];
    }

    public function revokeUserPermission(int $userId, int $permissionId): array
    {
        if ($userId <= 0 || $permissionId <= 0) {
            return ['ok' => false, 'message' => 'Thiếu thông tin tài khoản hoặc quyền.'];
        }

        $stmt = $this->conn->prepare('
            INSERT INTO user_permissions (user_id, permission_id, is_allowed)
            VALUES (:uid, :pid, 0)
            ON DUPLICATE KEY UPDATE is_allowed = 0
        ');
        $stmt->execute([':uid' => $userId, ':pid' => $permissionId]);

        return ['ok' => true, 'message' => 'Đã thu hồi quyền khỏi tài khoản.'];
    }

    public function getPermissionAnomalies(): array
    {
        $sql = '
            SELECT
                u.id AS user_id,
                u.username,
                u.full_name,
                u.role,
                p.module_name,
                p.perm_key,
                up.is_allowed,
                CASE WHEN rp.permission_id IS NOT NULL THEN 1 ELSE 0 END AS in_role
            FROM user_permissions up
            INNER JOIN users u ON u.id = up.user_id
            INNER JOIN permissions p ON p.id = up.permission_id
            LEFT JOIN roles r ON LOWER(r.role_code) = LOWER(u.role)
            LEFT JOIN role_permissions rp ON rp.role_id = r.id AND rp.permission_id = up.permission_id
            WHERE up.is_allowed <> CASE WHEN rp.permission_id IS NOT NULL THEN 1 ELSE 0 END
            ORDER BY up.updated_at DESC
        ';
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function logPermissionChange(int $actorId, string $actorName, string $targetType, string $targetLabel, string $actionDesc): void
    {
        $stmt = $this->conn->prepare('
            INSERT INTO permission_logs (actor_id, actor_name, target_type, target_label, action_desc)
            VALUES (:actor_id, :actor_name, :target_type, :target_label, :action_desc)
        ');
        $stmt->execute([
            ':actor_id'     => $actorId > 0 ? $actorId : null,
            ':actor_name'   => $actorName !== '' ? $actorName : 'Admin',
            ':target_type'  => $targetType,
            ':target_label' => $targetLabel,
            ':action_desc'  => $actionDesc,
        ]);
    }

    public function getPermissionLogs(array $filters): array
    {
        $sql = '
            SELECT id, actor_name, target_type, target_label, action_desc, created_at
            FROM permission_logs
            WHERE 1=1
        ';
        $params = [];

        if (!empty($filters['logActor'])) {
            $sql .= ' AND actor_name LIKE :actor';
            $params[':actor'] = '%' . $filters['logActor'] . '%';
        }
        if (!empty($filters['logTarget'])) {
            $sql .= ' AND target_label LIKE :target';
            $params[':target'] = '%' . $filters['logTarget'] . '%';
        }
        if (!empty($filters['logFrom'])) {
            $sql .= ' AND DATE(created_at) >= :from_date';
            $params[':from_date'] = $filters['logFrom'];
        }
        if (!empty($filters['logTo'])) {
            $sql .= ' AND DATE(created_at) <= :to_date';
            $params[':to_date'] = $filters['logTo'];
        }

        $sql .= ' ORDER BY id DESC LIMIT 200';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}