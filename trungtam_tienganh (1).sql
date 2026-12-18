-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 17, 2026 lúc 08:30 PM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `trungtam_tienganh`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `attendances`
--

CREATE TABLE `attendances` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent','late') NOT NULL DEFAULT 'present',
  `note` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `attendances`
--

INSERT INTO `attendances` (`id`, `student_id`, `class_id`, `attendance_date`, `status`, `note`) VALUES
(1, 1, 1, '2026-12-07', 'present', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `target_students` int(11) NOT NULL DEFAULT 15
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `course_id`, `teacher_id`, `target_students`) VALUES
(1, 'Lớp A1', 1, 1, 1),
(2, 'Lớp B1', 1, 2, 15),
(3, 'Lớp học bảng chữ cái', 1, 2, 15);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `start_date`, `end_date`) VALUES
(1, 'Khóa tiếng Anh cơ bản', '2026-12-01', '2027-03-01'),
(2, 'Khoá học TOEIC', '2026-12-15', '2027-01-16'),
(3, 'Khoá học IELTS', '2026-02-02', '2026-05-02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `class_id`) VALUES
(1, 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('urgent','system') NOT NULL DEFAULT 'urgent',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `notifications`
--

INSERT INTO `notifications` (`id`, `sender_id`, `receiver_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 1, 7, 'Thông báo họp chuyên môn định kỳ của trung tâm', 'Kính gửi cô Nguyễn Thị Lan, trung tâm thông báo lịch họp chuyên môn định kỳ vào 17:30 thứ Sáu tuần này tại phòng họp tầng 2. Nội dung gồm trao đổi phương pháp giảng dạy và kế hoạch kiểm tra giữa khóa. Cô sắp xếp thời gian tham gia nhé.', 'system', 1, '2026-12-18 00:59:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `parents`
--

CREATE TABLE `parents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `parents`
--

INSERT INTO `parents` (`id`, `user_id`, `phone`) VALUES
(1, 4, '0900000002'),
(2, 8, '0156789365'),
(4, 10, '0956784225');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `module_key` varchar(50) NOT NULL,
  `module_name` varchar(100) NOT NULL,
  `action_key` varchar(30) NOT NULL,
  `perm_key` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `permissions`
--

INSERT INTO `permissions` (`id`, `module_key`, `module_name`, `action_key`, `perm_key`, `sort_order`) VALUES
(1, 'users', 'Quản lý tài khoản', 'view', 'users.view', 10),
(2, 'users', 'Quản lý tài khoản', 'create', 'users.create', 11),
(3, 'users', 'Quản lý tài khoản', 'edit', 'users.edit', 12),
(4, 'users', 'Quản lý tài khoản', 'delete', 'users.delete', 13),
(5, 'courses', 'Quản lý khóa học', 'view', 'courses.view', 20),
(6, 'courses', 'Quản lý khóa học', 'create', 'courses.create', 21),
(7, 'courses', 'Quản lý khóa học', 'edit', 'courses.edit', 22),
(8, 'courses', 'Quản lý khóa học', 'delete', 'courses.delete', 23),
(9, 'classes', 'Quản lý lớp học', 'view', 'classes.view', 30),
(10, 'classes', 'Quản lý lớp học', 'create', 'classes.create', 31),
(11, 'classes', 'Quản lý lớp học', 'edit', 'classes.edit', 32),
(12, 'classes', 'Quản lý lớp học', 'delete', 'classes.delete', 33),
(13, 'notifications', 'Thông báo', 'view', 'notifications.view', 40),
(14, 'notifications', 'Thông báo', 'create', 'notifications.create', 41),
(15, 'tuitions', 'Học phí', 'view', 'tuitions.view', 50),
(16, 'tuitions', 'Học phí', 'edit', 'tuitions.edit', 51),
(17, 'backups', 'Sao lưu & Cấu hình', 'view', 'backups.view', 60),
(18, 'backups', 'Sao lưu & Cấu hình', 'export', 'backups.export', 61),
(19, 'schedules', 'Lịch học & Thời khóa biểu', 'view', 'schedules.view', 35),
(20, 'schedules', 'Lịch học & Thời khóa biểu', 'edit', 'schedules.edit', 36),
(21, 'scores', 'Bảng điểm & Kết quả học tập', 'view', 'scores.view', 45),
(22, 'scores', 'Bảng điểm & Kết quả học tập', 'create', 'scores.create', 46),
(23, 'scores', 'Bảng điểm & Kết quả học tập', 'edit', 'scores.edit', 47),
(24, 'scores', 'Bảng điểm & Kết quả học tập', 'export', 'scores.export', 48),
(25, 'attendances', 'Chuyên cần & Điểm danh', 'view', 'attendances.view', 55),
(26, 'attendances', 'Chuyên cần & Điểm danh', 'create', 'attendances.create', 56),
(27, 'attendances', 'Chuyên cần & Điểm danh', 'edit', 'attendances.edit', 57);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `permission_logs`
--

CREATE TABLE `permission_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `actor_id` int(10) UNSIGNED DEFAULT NULL,
  `actor_name` varchar(120) NOT NULL DEFAULT 'Admin',
  `target_type` varchar(50) NOT NULL,
  `target_label` varchar(150) NOT NULL,
  `action_desc` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `permission_logs`
--

INSERT INTO `permission_logs` (`id`, `actor_id`, `actor_name`, `target_type`, `target_label`, `action_desc`, `created_at`) VALUES
(1, 1, 'Quản trị viên', 'Vai trò', 'tro_giang', 'Tạo vai trò mới: Trợ giảng', '2026-12-18 02:09:22'),
(2, 1, 'Quản trị viên', 'Ma trận quyền', 'tro_giang', 'Cập nhật 4 quyền cho vai trò tro_giang', '2026-12-18 02:17:24'),
(3, 1, 'Quản trị viên', 'Ma trận quyền', 'tro_giang', 'Cập nhật 4 quyền cho vai trò tro_giang', '2026-12-18 02:17:33'),
(4, 1, 'Quản trị viên', 'Ma trận quyền', 'tro_giang', 'Cập nhật 4 quyền cho vai trò tro_giang', '2026-12-18 02:24:33'),
(5, 1, 'Quản trị viên', 'Ma trận quyền', 'tro_giang', 'Cập nhật 5 quyền cho vai trò tro_giang', '2026-12-18 02:24:52');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_code` varchar(50) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `roles`
--

INSERT INTO `roles` (`id`, `role_code`, `role_name`, `description`, `is_system`, `created_at`) VALUES
(1, 'admin', 'Quản trị viên', 'Quản trị toàn bộ hệ thống, tài khoản, phân quyền và cấu hình', 1, '2026-12-18 01:48:29'),
(2, 'teacher', 'Giáo viên', 'Quản lý lớp học, điểm danh, nhập điểm và gửi thông báo khẩn', 1, '2026-12-18 01:48:29'),
(3, 'student', 'Học viên', 'Xem thời khóa biểu, điểm số, chuyên cần, học phí và thông báo', 1, '2026-12-18 01:48:29'),
(4, 'parent', 'Phụ huynh', 'Theo dõi tiến độ học tập, chuyên cần, học phí và thông báo của con', 1, '2026-12-18 01:48:29'),
(5, 'tro_giang', 'Trợ giảng', NULL, 0, '2026-12-18 02:09:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(2, 9),
(2, 11),
(2, 13),
(2, 14),
(3, 9),
(3, 13),
(3, 15),
(4, 9),
(4, 13),
(4, 15),
(5, 13),
(5, 14),
(5, 19),
(5, 21),
(5, 25);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `schedules`
--

INSERT INTO `schedules` (`id`, `class_id`, `day_of_week`, `start_time`, `end_time`, `room`) VALUES
(3, 3, 2, '19:30:00', '21:00:00', 'P204'),
(4, 3, 4, '19:30:00', '21:00:00', 'P204'),
(5, 3, 6, '19:30:00', '21:00:00', 'P204'),
(6, 1, 2, '18:00:00', '19:30:00', 'P101'),
(7, 1, 4, '18:00:00', '19:30:00', 'P101');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `scores`
--

CREATE TABLE `scores` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `exam_name` varchar(100) NOT NULL,
  `score` decimal(4,2) NOT NULL
) ;

--
-- Đang đổ dữ liệu cho bảng `scores`
--

INSERT INTO `scores` (`id`, `student_id`, `class_id`, `exam_name`, `score`) VALUES
(1, 1, 1, 'Kiểm tra 15 phút', 8.50);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `students`
--

INSERT INTO `students` (`id`, `user_id`, `parent_id`, `date_of_birth`) VALUES
(1, 3, NULL, '2010-05-20'),
(3, 5, NULL, '2006-02-02'),
(4, 6, 2, '2004-05-02'),
(6, 9, 2, '2007-02-10');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(50) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `system_settings`
--

INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_group`, `updated_at`) VALUES
('center_address', '', 'general', '2026-12-17 15:16:57'),
('center_email', '', 'general', '2026-12-17 15:16:57'),
('center_name', 'Trung tâm tiếng Anh Thủ Khoa', 'general', '2026-12-17 15:16:57'),
('center_phone', '', 'general', '2026-12-17 15:16:57'),
('date_format', 'd/m/Y', 'general', '2026-12-17 15:20:06'),
('language', 'vi', 'general', '2026-12-17 15:20:06'),
('notify_bell', '1', 'notification', '2026-12-17 15:20:06'),
('notify_internal', '1', 'notification', '2026-12-17 15:20:06'),
('retention_days', '90', 'backup', '2026-12-17 15:16:57'),
('site_name', 'Trung tâm tiếng Anh Thủ Khoa', 'website', '2026-12-17 15:20:06'),
('timezone', 'Asia/Ho_Chi_Minh', 'system', '2026-12-17 15:16:57'),
('tpl_account_body', 'Xin chào {HoTen}, tài khoản của bạn là: {TenDangNhap}.', 'notification', '2026-12-17 15:20:06'),
('tpl_account_title', 'Chào mừng {HoTen} đến với hệ thống', 'notification', '2026-12-17 15:20:06'),
('tpl_error_msg', 'Hệ thống đang bảo trì, vui lòng quay lại sau ít phút.', 'notification', '2026-12-17 15:20:06'),
('tpl_error_title', 'Hệ thống đang bảo trì', 'notification', '2026-12-17 15:20:06'),
('tpl_reset_body', 'Nhấn vào {LinkReset} để đặt lại mật khẩu (hiệu lực {ThoiGianHieuLuc}).', 'notification', '2026-12-17 15:20:06'),
('tpl_reset_title', 'Yêu cầu đặt lại mật khẩu', 'notification', '2026-12-17 15:20:06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS password_change_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    role VARCHAR(32) NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_changed (user_id, changed_at),
    CONSTRAINT fk_pw_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Đang đổ dữ liệu cho bảng `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `phone`) VALUES
(1, 2, '0900000001'),
(2, 7, '0345678952');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tuitions`
--

CREATE TABLE `tuitions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `amount` decimal(12,0) NOT NULL,
  `paid_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tuitions`
--

INSERT INTO `tuitions` (`id`, `student_id`, `course_name`, `start_date`, `end_date`, `amount`, `paid_date`) VALUES
(1, 1, 'Khóa tiếng Anh cơ bản', '2026-12-01', '2027-03-01', 4000000, '2026-11-25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','teacher','student','parent') NOT NULL,
  `status` enum('active','locked') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$iFuV9UvFOmkvpm7HsOKk0uVjNKzEQIIdV46D6Gg5LciFqZYutAAC6', 'Quản trị viên', 'admin', 'active', '2026-12-07 07:40:15'),
(2, 'teacher1', 'teacher1@example.com', '$2y$12$ouQZxWt4LRJ3XnkFUDw7i.1Dt4XR0tOTFGTHmpXFfQgAR6BF5V2ei', 'Giáo viên A', 'teacher', 'active', '2026-12-07 07:40:15'),
(3, 'student1', 'student1@example.com', '$2y$12$ouQZxWt4LRJ3XnkFUDw7i.1Dt4XR0tOTFGTHmpXFfQgAR6BF5V2ei', 'Học viên B', 'student', 'active', '2026-12-07 07:40:15'),
(4, 'parent1', 'parent1@example.com', '$2y$10$dMLwnWHZJWoiXVbumQaEqudGA4zo.BDQcSR3fECNdwKmwSXhlDnaW', 'Phụ huynh C', 'parent', 'active', '2026-12-07 07:40:15'),
(5, 'student2', 'student2@gmail.com', '$2y$10$cSy7SkQYE7D10W7qBzw/YuGPK8MMe5dYBYUbyRCxzeoi5aIoM0Ebu', 'Nguyễn Văn C', 'student', 'active', '2026-12-15 03:29:28'),
(6, 'student3', 'Student3@gmail.com', '$2y$10$FIEsmw4M23xkSdlgLV/EYe8wKR64t472jMmNoM82qWFQ/XOqG7j2S', 'ANH TRẦN LIÊN', 'student', 'active', '2026-12-16 10:34:16'),
(7, 'teacher2', 'Teacher2@gmail.com', '$2y$10$f073F5qEGqR4z9xKFmdhP..8phbdAue1xQSwiTCdqGmHi9vWdp3se', 'Nguyễn Thị Lan', 'teacher', 'active', '2026-12-16 10:36:45'),
(8, 'parent2', NULL, '$2y$10$cHhBGfYt71S99XD6wkCxwOH1ryMRx7.DNFfiEuoTRFyk5u0azKL0.', 'Nguyễn Duy Long', 'parent', 'active', '2026-12-16 16:44:42'),
(9, 'student4', 'hongmy@gmail.com', '$2y$10$MmhQEAezjrwSiU1OBXCcDeCtDrd3Tyy9lHPzPgH2GTUz80xKl5l9C', 'Nguyễn Hồng My', 'student', 'active', '2026-12-17 03:34:27'),
(10, 'parent3', 'Parent3@gmail.com', '$2y$10$vTZU4eoPmIej91bHMiWHue1mTvirD/MFYbbwLut7Sd3jZu/VNPW/a', 'Anh Họ Lào', 'parent', 'active', '2026-12-17 18:37:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `is_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS password_resets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_token_hash (token_hash),
    CONSTRAINT fk_pw_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`class_id`,`attendance_date`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Chỉ mục cho bảng `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`class_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Chỉ mục cho bảng `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `perm_key` (`perm_key`);

--
-- Chỉ mục cho bảng `permission_logs`
--
ALTER TABLE `permission_logs`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_code` (`role_code`);

--
-- Chỉ mục cho bảng `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `fk_rp_perm` (`permission_id`);

--
-- Chỉ mục cho bảng `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Chỉ mục cho bảng `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Chỉ mục cho bảng `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `tuitions`
--
ALTER TABLE `tuitions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_perm` (`user_id`,`permission_id`),
  ADD KEY `fk_up_perm` (`permission_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `parents`
--
ALTER TABLE `parents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT cho bảng `permission_logs`
--
ALTER TABLE `permission_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `scores`
--
ALTER TABLE `scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `tuitions`
--
ALTER TABLE `tuitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `classes_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `parents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `scores`
--
ALTER TABLE `scores`
  ADD CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scores_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL;

--
-- Ràng buộc cho bảng `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `tuitions`
--
ALTER TABLE `tuitions`
  ADD CONSTRAINT `tuitions_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `fk_up_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

