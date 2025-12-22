<?php
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requirePassenger();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../passenger/my_bookings.php');
}

if (!isset($_POST['booking_id'])) {
    redirect('../passenger/my_bookings.php');
}

$userId = getCurrentUserId();
$bookingId = $_POST['booking_id'];

try {
    $bookingsCollection = getCollection('bookings');
    $flightsCollection = getCollection('flights');
    $usersCollection = getCollection('users');
    
    // Get booking
    $booking = $bookingsCollection->findOne([
        '_id' => new MongoDB\BSON\ObjectId($bookingId),
        'passenger_id' => $userId
    ]);
    
    if (!$booking) {
        setFlashMessage('error', 'Booking not found');
        redirect('../passenger/my_bookings.php');
    }
    
    // Get flight
    $flight = $flightsCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($booking['flight_id'])]);
    
    if (!$flight) {
        setFlashMessage('error', 'Flight not found');
        redirect('../passenger/my_bookings.php');
    }
    
    // Check if flight has started
    if (!isFlightPending($flight['start_date'])) {
        setFlashMessage('error', 'Cannot cancel a flight that has already started');
        redirect('../passenger/my_bookings.php');
    }
    
    // Check if already cancelled
    if ($booking['status'] === 'cancelled') {
        setFlashMessage('error', 'Booking already cancelled');
        redirect('../passenger/my_bookings.php');
    }
    
    // Process refund if paid from account
    if ($booking['payment_method'] === 'account' && $booking['status'] === 'confirmed') {
        $refundAmount = $booking['total_price'];
        
        // Refund passenger
        $usersCollection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($userId)],
            ['$inc' => ['account_balance' => $refundAmount]]
        );
        
        // Deduct from company
        $usersCollection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($flight['company_id'])],
            ['$inc' => ['account_balance' => -$refundAmount]]
        );
    }
    
    // Update booking status
    $bookingsCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($bookingId)],
        ['$set' => [
            'status' => 'cancelled',
            'cancelled_at' => new MongoDB\BSON\UTCDateTime(),
            'refunded' => $booking['payment_method'] === 'account'
        ]]
    );
    
    setFlashMessage('success', 'Booking cancelled successfully. Refund processed.');
    redirect('../passenger/my_bookings.php');
    
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to cancel booking. Please try again.');
    redirect('../passenger/my_bookings.php');
}
