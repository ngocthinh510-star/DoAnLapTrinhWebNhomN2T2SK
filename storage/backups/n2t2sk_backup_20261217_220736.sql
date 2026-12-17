-- N2T2SK Database Backup
-- Generated at: 2026-12-17 22:07:36

SET FOREIGN_KEY_CHECKS=0;

-- Table structure for `attendances`
DROP TABLE IF EXISTS `attendances`;
CREATE TABLE `attendances` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent','late') NOT NULL DEFAULT 'present',
  `note` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`,`class_id`,`attendance_date`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `attendances`
INSERT INTO `attendances` (`id`, `student_id`, `class_id`, `attendance_date`, `status`, `note`) VALUES ('1', '1', '1', '2026-12-07', 'present', NULL);

-- Table structure for `classes`
DROP TABLE IF EXISTS `classes`;
CREATE TABLE `classes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `class_name` varchar(50) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `target_students` int(11) NOT NULL DEFAULT 15,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  KEY `teacher_id` (`teacher_id`),
  CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `classes_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `classes`
INSERT INTO `classes` (`id`, `class_name`, `course_id`, `teacher_id`, `target_students`) VALUES ('1', 'Lớp A1', '1', '1', '1');
INSERT INTO `classes` (`id`, `class_name`, `course_id`, `teacher_id`, `target_students`) VALUES ('2', 'Lớp B1', '1', '2', '15');
INSERT INTO `classes` (`id`, `class_name`, `course_id`, `teacher_id`, `target_students`) VALUES ('3', 'Lớp học bảng chữ cái', '1', '2', '15');

-- Table structure for `courses`
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_name` varchar(100) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `courses`
INSERT INTO `courses` (`id`, `course_name`, `start_date`, `end_date`) VALUES ('1', 'Khóa tiếng Anh cơ bản', '2026-12-01', '2027-03-01');
INSERT INTO `courses` (`id`, `course_name`, `start_date`, `end_date`) VALUES ('2', 'Khoá học TOEIC', '2026-12-15', '2027-01-16');
INSERT INTO `courses` (`id`, `course_name`, `start_date`, `end_date`) VALUES ('3', 'Khoá học IELTS', '2026-02-02', '2026-05-02');

-- Table structure for `enrollments`
DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`,`class_id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `enrollments`
INSERT INTO `enrollments` (`id`, `student_id`, `class_id`) VALUES ('1', '1', '1');

-- Table structure for `parents`
DROP TABLE IF EXISTS `parents`;
CREATE TABLE `parents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `parents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `parents`
INSERT INTO `parents` (`id`, `user_id`, `phone`) VALUES ('1', '4', '0900000002');
INSERT INTO `parents` (`id`, `user_id`, `phone`) VALUES ('2', '8', '0156789365');

-- Table structure for `schedules`
DROP TABLE IF EXISTS `schedules`;
CREATE TABLE `schedules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `class_id` int(11) NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `schedules`
INSERT INTO `schedules` (`id`, `class_id`, `day_of_week`, `start_time`, `end_time`, `room`) VALUES ('3', '3', '2', '19:30:00', '21:00:00', 'P204');
INSERT INTO `schedules` (`id`, `class_id`, `day_of_week`, `start_time`, `end_time`, `room`) VALUES ('4', '3', '4', '19:30:00', '21:00:00', 'P204');
INSERT INTO `schedules` (`id`, `class_id`, `day_of_week`, `start_time`, `end_time`, `room`) VALUES ('5', '3', '6', '19:30:00', '21:00:00', 'P204');
INSERT INTO `schedules` (`id`, `class_id`, `day_of_week`, `start_time`, `end_time`, `room`) VALUES ('6', '1', '2', '18:00:00', '19:30:00', 'P101');
INSERT INTO `schedules` (`id`, `class_id`, `day_of_week`, `start_time`, `end_time`, `room`) VALUES ('7', '1', '4', '18:00:00', '19:30:00', 'P101');

-- Table structure for `scores`
DROP TABLE IF EXISTS `scores`;
CREATE TABLE `scores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `exam_name` varchar(100) NOT NULL,
  `score` decimal(4,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `scores_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`score` between 0 and 10)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `scores`
INSERT INTO `scores` (`id`, `student_id`, `class_id`, `exam_name`, `score`) VALUES ('1', '1', '1', 'Kiểm tra 15 phút', '8.50');

-- Table structure for `students`
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `students_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `students`
INSERT INTO `students` (`id`, `user_id`, `parent_id`, `date_of_birth`) VALUES ('1', '3', NULL, '2010-05-20');
INSERT INTO `students` (`id`, `user_id`, `parent_id`, `date_of_birth`) VALUES ('3', '5', NULL, '2006-02-02');
INSERT INTO `students` (`id`, `user_id`, `parent_id`, `date_of_birth`) VALUES ('4', '6', '2', '2004-05-02');
INSERT INTO `students` (`id`, `user_id`, `parent_id`, `date_of_birth`) VALUES ('6', '9', '2', '2007-02-10');

-- Table structure for `teachers`
DROP TABLE IF EXISTS `teachers`;
CREATE TABLE `teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `teachers`
INSERT INTO `teachers` (`id`, `user_id`, `phone`) VALUES ('1', '2', '0900000001');
INSERT INTO `teachers` (`id`, `user_id`, `phone`) VALUES ('2', '7', '0345678952');

-- Table structure for `tuitions`
DROP TABLE IF EXISTS `tuitions`;
CREATE TABLE `tuitions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `amount` decimal(12,0) NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `tuitions_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `tuitions`
INSERT INTO `tuitions` (`id`, `student_id`, `title`, `amount`, `due_date`, `status`) VALUES ('1', '1', 'Học phí tháng 12', '1500000', '2026-12-20', 'unpaid');
INSERT INTO `tuitions` (`id`, `student_id`, `title`, `amount`, `due_date`, `status`) VALUES ('2', '1', 'Học phí tháng 11', '1500000', '2026-11-20', 'paid');

-- Table structure for `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','teacher','student','parent') NOT NULL,
  `status` enum('active','locked') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `users`
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('1', 'admin', 'admin@example.com', '$2y$10$iFuV9UvFOmkvpm7HsOKk0uVjNKzEQIIdV46D6Gg5LciFqZYutAAC6', 'Quản trị viên', 'admin', 'active', '2026-12-07 14:40:15');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('2', 'teacher1', 'teacher1@example.com', '$2y$12$ouQZxWt4LRJ3XnkFUDw7i.1Dt4XR0tOTFGTHmpXFfQgAR6BF5V2ei', 'Giáo viên A', 'teacher', 'active', '2026-12-07 14:40:15');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('3', 'student1', 'student1@example.com', '$2y$12$ouQZxWt4LRJ3XnkFUDw7i.1Dt4XR0tOTFGTHmpXFfQgAR6BF5V2ei', 'Học viên B', 'student', 'active', '2026-12-07 14:40:15');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('4', 'parent1', 'parent1@example.com', '$2y$10$dMLwnWHZJWoiXVbumQaEqudGA4zo.BDQcSR3fECNdwKmwSXhlDnaW', 'Phụ huynh C', 'parent', 'active', '2026-12-07 14:40:15');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('5', 'student2', 'student2@gmail.com', '$2y$10$cSy7SkQYE7D10W7qBzw/YuGPK8MMe5dYBYUbyRCxzeoi5aIoM0Ebu', 'Nguyễn Văn C', 'student', 'active', '2026-12-15 10:29:28');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('6', 'student3', 'Student3@gmail.com', '$2y$10$FIEsmw4M23xkSdlgLV/EYe8wKR64t472jMmNoM82qWFQ/XOqG7j2S', 'ANH TRẦN LIÊN', 'student', 'active', '2026-12-16 17:34:16');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('7', 'teacher2', 'Teacher2@gmail.com', '$2y$10$f073F5qEGqR4z9xKFmdhP..8phbdAue1xQSwiTCdqGmHi9vWdp3se', 'Nguyễn Thị Lan', 'teacher', 'active', '2026-12-16 17:36:45');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('8', 'parent2', NULL, '$2y$10$cHhBGfYt71S99XD6wkCxwOH1ryMRx7.DNFfiEuoTRFyk5u0azKL0.', 'Nguyễn Duy Long', 'parent', 'active', '2026-12-16 23:44:42');
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES ('9', 'student4', 'hongmy@gmail.com', '$2y$10$MmhQEAezjrwSiU1OBXCcDeCtDrd3Tyy9lHPzPgH2GTUz80xKl5l9C', 'Nguyễn Hồng My', 'student', 'active', '2026-12-17 10:34:27');

SET FOREIGN_KEY_CHECKS=1;
