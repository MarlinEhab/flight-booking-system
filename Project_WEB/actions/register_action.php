<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../public/register.php');
}

$name = sanitizeInput($_POST['name']);
$email = sanitizeInput($_POST['email']);
$password = $_POST['password'];
$confirmPassword = $_POST['confirm_password'];
$phone = sanitizeInput($_POST['phone']);
$userType = sanitizeInput($_POST['user_type']);

// Validation
if ($password !== $confirmPassword) {
    setFlashMessage('error', 'Passwords do not match');
    redirect('../public/register.php');
}

if (strlen($password) < 6) {
    setFlashMessage('error', 'Password must be at least 6 characters');
    redirect('../public/register.php');
}

if (!in_array($userType, ['passenger', 'company'])) {
    setFlashMessage('error', 'Invalid account type');
    redirect('../public/register.php');
}

try {
    $usersCollection = getCollection('users');
    
    // Check if email already exists
    $existingUser = $usersCollection->findOne(['email' => $email]);
    if ($existingUser) {
        setFlashMessage('error', 'Email already registered');
        redirect('../public/register.php');
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $userData = [
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword,
        'phone' => $phone,
        'user_type' => $userType,
        'account_balance' => 0.00,
        'created_at' => new MongoDB\BSON\UTCDateTime(),
        'profile_completed' => false
    ];
    
    $result = $usersCollection->insertOne($userData);
    $userId = (string)$result->getInsertedId();
    
    // Set temporary session for profile completion
    $_SESSION['temp_user_id'] = $userId;
    $_SESSION['temp_user_type'] = $userType;
    
    redirect('../public/complete_profile.php');
    
} catch (Exception $e) {
    setFlashMessage('error', 'Registration failed. Please try again.');
    redirect('../public/register.php');
}
