<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../public/login.php');
}

$email = sanitizeInput($_POST['email']);
$password = $_POST['password'];

try {
    $usersCollection = getCollection('users');
    
    // Find user by email
    $user = $usersCollection->findOne(['email' => $email]);
    
    if (!$user) {
        setFlashMessage('error', 'Invalid email or password');
        redirect('../public/login.php');
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        setFlashMessage('error', 'Invalid email or password');
        redirect('../public/login.php');
    }
    
    // Set session
    setUserSession((string)$user['_id'], $user['user_type'], $user['name']);
    
    // Redirect based on user type
    if ($user['user_type'] === 'company') {
        redirect('../public/company/dashboard.php');
    } else {
        redirect('../public/passenger/dashboard.php');
    }
    
} catch (Exception $e) {
    setFlashMessage('error', 'An error occurred. Please try again.');
    redirect('../public/login.php');
}
