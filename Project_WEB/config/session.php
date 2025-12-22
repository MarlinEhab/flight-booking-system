<?php
/**
 * Session Management
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /Project_WEB/public/login.php');
        exit();
    }
}

function requireCompany() {
    requireLogin();
    if ($_SESSION['user_type'] !== 'company') {
        header('Location: /Project_WEB/public/passenger/dashboard.php');
        exit();
    }
}

function requirePassenger() {
    requireLogin();
    if ($_SESSION['user_type'] !== 'passenger') {
        header('Location: /Project_WEB/public/company/dashboard.php');
        exit();
    }
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getCurrentUserType() {
    return $_SESSION['user_type'] ?? null;
}

function setUserSession($userId, $userType, $userName) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_type'] = $userType;
    $_SESSION['user_name'] = $userName;
}

function destroyUserSession() {
    session_unset();
    session_destroy();
}
