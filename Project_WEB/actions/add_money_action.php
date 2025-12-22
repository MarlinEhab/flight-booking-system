<?php
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requirePassenger();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../passenger/dashboard.php');
}

$userId = getCurrentUserId();
$amount = (float)$_POST['amount'];

if ($amount <= 0) {
    setFlashMessage('error', 'Invalid amount');
    redirect('../passenger/dashboard.php');
}

try {
    $usersCollection = getCollection('users');
    
    // Add money to account
    $usersCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($userId)],
        ['$inc' => ['account_balance' => $amount]]
    );
    
    setFlashMessage('success', 'Successfully added ' . formatCurrency($amount) . ' to your account!');
    redirect('../passenger/dashboard.php');
    
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to add money. Please try again.');
    redirect('../passenger/dashboard.php');
}
