<?php
/**
 * Main Entry Point
 * Routes users to appropriate dashboard based on role
 */

session_start();

require_once __DIR__ . '/../app/controllers/auth.php';

if (!isLoggedIn()) {
    header('Location: /login.php');
    exit();
}

$role = $_SESSION['role'];

switch ($role) {
    case 'admin':
        header('Location: /admin/dashboard.php');
        break;
    case 'teacher':
        header('Location: /teacher/dashboard.php');
        break;
    case 'student':
        header('Location: /student/dashboard.php');
        break;
    default:
        logout();
}
exit();
