<?php
/**
 * Authentication Controller
 * Handles login, logout, and session management
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Log.php';
require_once __DIR__ . '/../helpers/security.php';

function login($username, $password) {
    $user = User::findByUsername($username);
    
    if (!$user) {
        $user = User::findByEmail($username);
    }
    
    if ($user && User::verifyPassword($user, $password)) {
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['last_activity'] = time();
        
        Log::create($user['id'], 'LOGIN', 'user', $user['id'], 'User logged in');
        
        return ['success' => true, 'role' => $user['role']];
    }
    
    return ['success' => false, 'message' => 'Invalid username or password'];
}

function logout() {
    if (isset($_SESSION['user_id'])) {
        Log::create($_SESSION['user_id'], 'LOGOUT', 'user', $_SESSION['user_id'], 'User logged out');
    }
    
    session_unset();
    session_destroy();
    
    header('Location: /login.php');
    exit();
}

function isLoggedIn() {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }
    
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        logout();
        return false;
    }
    
    $_SESSION['last_activity'] = time();
    return true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit();
    }
}

function requireRole($allowed_roles) {
    requireLogin();
    
    if (!in_array($_SESSION['role'], (array)$allowed_roles)) {
        http_response_code(403);
        die('Access denied. You do not have permission to access this page.');
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return User::findById($_SESSION['user_id']);
}
