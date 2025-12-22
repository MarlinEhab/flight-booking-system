<?php
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../' . getCurrentUserType() . '/messages.php');
}

$senderId = getCurrentUserId();
$receiverId = $_POST['receiver_id'];
$message = sanitizeInput($_POST['message']);
$flightId = $_POST['flight_id'] ?? null;

if (empty($message)) {
    setFlashMessage('error', 'Message cannot be empty');
    redirect('../' . getCurrentUserType() . '/messages.php');
}

try {
    $messagesCollection = getCollection('messages');
    
    $messageData = [
        'sender_id' => $senderId,
        'receiver_id' => $receiverId,
        'message' => $message,
        'sent_at' => new MongoDB\BSON\UTCDateTime(),
        'read' => false
    ];
    
    if ($flightId) {
        $messageData['flight_id'] = $flightId;
    }
    
    $messagesCollection->insertOne($messageData);
    
    setFlashMessage('success', 'Message sent successfully!');
    
    if (getCurrentUserType() === 'passenger') {
        redirect('../passenger/messages.php?user_id=' . $receiverId);
    } else {
        redirect('../company/messages.php?user_id=' . $receiverId);
    }
    
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to send message. Please try again.');
    redirect('../' . getCurrentUserType() . '/messages.php');
}
