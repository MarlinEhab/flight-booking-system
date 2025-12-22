<?php
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../' . getCurrentUserType() . '/profile.php');
}

$userId = getCurrentUserId();
$userType = getCurrentUserType();

$name = sanitizeInput($_POST['name']);
$phone = sanitizeInput($_POST['phone']);

try {
    $usersCollection = getCollection('users');
    $uploadDir = __DIR__ . '/../uploads/';
    
    $updateData = [
        'name' => $name,
        'phone' => $phone
    ];
    
    if ($userType === 'company') {
        $bio = sanitizeInput($_POST['bio'] ?? '');
        $address = sanitizeInput($_POST['address'] ?? '');
        $location = sanitizeInput($_POST['location'] ?? '');
        
        $updateData['bio'] = $bio;
        $updateData['address'] = $address;
        $updateData['location'] = $location;
        
        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $logoResult = uploadFile($_FILES['logo'], $uploadDir . 'logos/');
            if ($logoResult['success']) {
                $updateData['logo'] = $logoResult['filename'];
            }
        }
    } else {
        // Handle photo upload for passenger
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $photoResult = uploadFile($_FILES['photo'], $uploadDir . 'photos/');
            if ($photoResult['success']) {
                $updateData['photo'] = $photoResult['filename'];
            }
        }
    }
    
    // Update user document
    $usersCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($userId)],
        ['$set' => $updateData]
    );
    
    // Update session name
    $_SESSION['user_name'] = $name;
    
    setFlashMessage('success', 'Profile updated successfully!');
    redirect('../' . $userType . '/profile.php');
    
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to update profile. Please try again.');
    redirect('../' . $userType . '/edit_profile.php');
}
