<?php
/**
 * Helper Functions
 */

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'];
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return ['type' => $type, 'message' => $message];
    }
    return null;
}

function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

function formatDate($date) {
    if ($date instanceof MongoDB\BSON\UTCDateTime) {
        return $date->toDateTime()->format('Y-m-d H:i');
    }
    return date('Y-m-d H:i', strtotime($date));
}

function uploadFile($file, $targetDir, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif']) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }
    
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    if (!in_array($fileExt, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    if ($fileSize > 5000000) { // 5MB
        return ['success' => false, 'message' => 'File too large'];
    }
    
    $newFileName = uniqid('', true) . '.' . $fileExt;
    $destination = $targetDir . $newFileName;
    
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    if (move_uploaded_file($fileTmpName, $destination)) {
        return ['success' => true, 'filename' => $newFileName];
    }
    
    return ['success' => false, 'message' => 'Failed to upload file'];
}

function generateFlightId() {
    return 'FL' . strtoupper(substr(uniqid(), -8));
}

function isFlightInProgress($startDate, $endDate) {
    $now = new DateTime();
    $start = $startDate instanceof MongoDB\BSON\UTCDateTime ? $startDate->toDateTime() : new DateTime($startDate);
    $end = $endDate instanceof MongoDB\BSON\UTCDateTime ? $endDate->toDateTime() : new DateTime($endDate);
    
    return $now >= $start && $now <= $end;
}

function isFlightCompleted($endDate) {
    $now = new DateTime();
    $end = $endDate instanceof MongoDB\BSON\UTCDateTime ? $endDate->toDateTime() : new DateTime($endDate);
    
    return $now > $end;
}

function isFlightPending($startDate) {
    $now = new DateTime();
    $start = $startDate instanceof MongoDB\BSON\UTCDateTime ? $startDate->toDateTime() : new DateTime($startDate);
    
    return $now < $start;
}
