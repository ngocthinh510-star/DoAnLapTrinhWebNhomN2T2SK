<?php

header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Asia/Ho_Chi_Minh');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseDir = dirname(__DIR__);

require_once $baseDir . '/config/database.php';

if (file_exists($baseDir . '/app/core/CsrfMiddleware.php')) {
    require_once $baseDir . '/app/core/CsrfMiddleware.php';
}
if (file_exists($baseDir . '/app/core/AuthMiddleware.php')) {
    require_once $baseDir . '/app/core/AuthMiddleware.php';
}
if (file_exists($baseDir . '/app/core/BaseController.php')) {
    require_once $baseDir . '/app/core/BaseController.php';
}
if (file_exists($baseDir . '/app/models/UserModel.php')) {
    require_once $baseDir . '/app/models/UserModel.php';
}

$allowedRoutes = [
    'home'    => ['index'],
    'auth'    => ['login', 'logout', 'changePassword', 'forgotPassword', 'resetPassword'],
    'admin'   => [
        'index',
        'users', 'createUser', 'storeUser', 'editUser', 'updateUser',
        'lockUser', 'unlockUser', 'resetPassword',
        'courses', 'createCourse', 'storeCourse', 'editCourse', 'updateCourse', 'deleteCourse',
        'classes', 'createClass', 'storeClass', 'editClass', 'updateClass', 'deleteClass',
        'backups', 'createBackup', 'downloadBackup', 'restoreBackup', 'saveBackupSettings',
        'settings', 'saveSettings', 'testNotification',
        'permissions',
        'storeRole',
        'updateRole',
        'deleteRole',
        'saveRolePermissions',
        'revokeUserPermission',
    ],
    'teacher'      => ['index', 'schedule', 'classes', 'scores', 'saveScores', 'attendance', 'saveAttendance'],
    'student'      => ['index', 'schedule', 'scores', 'attendance', 'tuitions'],
    'parent'       => ['index', 'schedule', 'scores', 'attendance', 'tuitions'],
    'notification' => ['index', 'send', 'markRead', 'markAllRead'],
];

$controllerName = $_GET['controller'] ?? 'home';
$actionName = $_GET['action'] ?? 'index';

$controllerName = is_string($controllerName) ? strtolower(trim($controllerName)) : 'home';
$actionName = is_string($actionName) ? trim($actionName) : 'index';

if (!isset($allowedRoutes[$controllerName]) || !in_array($actionName, $allowedRoutes[$controllerName], true)) {
    http_response_code(404);
    exit('Trang hoặc hành động không tồn tại.');
}

$controllerClass = ucfirst($controllerName) . 'Controller';
$controllerFile = $baseDir . '/app/controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    exit('Không tìm thấy Controller: ' . htmlspecialchars($controllerClass, ENT_QUOTES, 'UTF-8'));
}

require_once $controllerFile;

if (!class_exists($controllerClass)) {
    http_response_code(500);
    exit('Class Controller không hợp lệ.');
}

$controllerRoles = ['admin' => 'admin', 'teacher' => 'teacher', 'student' => 'student', 'parent' => 'parent'];
if (isset($controllerRoles[$controllerName])) {
    AuthMiddleware::requireRole($controllerRoles[$controllerName]);
}

$controller = new $controllerClass();

if (!method_exists($controller, $actionName)) {
    http_response_code(404);
    exit('Action không tồn tại.');
}

$controller->$actionName();
