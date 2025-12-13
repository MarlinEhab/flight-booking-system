<?php
// Show all errors during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
$host = "localhost";
$db   = "flight_system";
$user = "root";
$pass = "mora2004"; 
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Load helper functions (if file exists)
$helpers = __DIR__ . '/../core/helpers.php';
if (file_exists($helpers)) {
    require_once $helpers;
}

// Load authentication system (if file exists)
$auth = __DIR__ . '/../auth/auth.php';
if (file_exists($auth)) {
    require_once $auth;
}