<?php
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../public/register.php');
}

if (!isset($_SESSION['temp_user_id']) || !isset($_SESSION['temp_user_type'])) {
    redirect('../public/register.php');
}

$userId = $_SESSION['temp_user_id'];
$userType = $_SESSION['temp_user_type'];

try {
    $usersCollection = getCollection('users');
    $uploadDir = __DIR__ . '/../uploads/';
    
    $updateData = ['profile_completed' => true];
    
    if ($userType === 'company') {
        // Company profile completion
        $bio = sanitizeInput($_POST['bio']);
        $address = sanitizeInput($_POST['address']);
        $location = sanitizeInput($_POST['location'] ?? '');
        
        $updateData['bio'] = $bio;
        $updateData['address'] = $address;
        $updateData['location'] = $location;
        $updateData['flights'] = [];
        
        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $logoResult = uploadFile($_FILES['logo'], $uploadDir . 'logos/');
            if ($logoResult['success']) {
                $updateData['logo'] = $logoResult['filename'];
            }
        }
        
    } else {
        // Passenger profile completion
        $updateData['flights'] = [];
        
        // Handle photo upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $photoResult = uploadFile($_FILES['photo'], $uploadDir . 'photos/');
            if ($photoResult['success']) {
                $updateData['photo'] = $photoResult['filename'];
            }
        }
        
        // Handle passport upload (required)
        if (!isset($_FILES['passport']) || $_FILES['passport']['error'] !== UPLOAD_ERR_OK) {
            setFlashMessage('error', 'Passport image is required');
            redirect('../public/complete_profile.php');
        }
        
        $passportResult = uploadFile($_FILES['passport'], $uploadDir . 'passports/');
        if (!$passportResult['success']) {
            setFlashMessage('error', $passportResult['message']);
            redirect('../public/complete_profile.php');
        }
        
        $updateData['passport'] = $passportResult['filename'];
    }
    
    // Update user document
    $usersCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($userId)],
        ['$set' => $updateData]
    );
    
    // Get updated user data
    $user = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    
    // Clear temporary session and set real session
    unset($_SESSION['temp_user_id']);
    unset($_SESSION['temp_user_type']);
    
    setUserSession($userId, $userType, $user['name']);
    setFlashMessage('success', 'Registration completed successfully!');
    
    // Redirect based on user type
    if ($userType === 'company') {
        redirect('../public/company/dashboard.php');
    } else {
        redirect('../public/passenger/dashboard.php');
    }
    
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to complete profile. Please try again.');
    redirect('../public/complete_profile.php');
}
