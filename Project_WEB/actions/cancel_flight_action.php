<?php
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requireCompany();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../company/dashboard.php');
}

if (!isset($_POST['flight_id'])) {
    redirect('../company/dashboard.php');
}

$userId = getCurrentUserId();
$flightId = $_POST['flight_id'];

try {
    $flightsCollection = getCollection('flights');
    $bookingsCollection = getCollection('bookings');
    $usersCollection = getCollection('users');
    
    // Get flight
    $flight = $flightsCollection->findOne([
        '_id' => new MongoDB\BSON\ObjectId($flightId),
        'company_id' => $userId
    ]);
    
    if (!$flight) {
        setFlashMessage('error', 'Flight not found');
        redirect('../company/dashboard.php');
    }
    
    // Check if flight can be cancelled
    if (isFlightCompleted($flight['end_date']) || isFlightInProgress($flight['start_date'], $flight['end_date'])) {
        setFlashMessage('error', 'Cannot cancel a completed or in-progress flight');
        redirect('../company/flight_details.php?id=' . $flightId);
    }
    
    // Get all confirmed bookings
    $bookings = $bookingsCollection->find([
        'flight_id' => $flightId,
        'status' => 'confirmed'
    ])->toArray();
    
    // Refund all passengers
    foreach ($bookings as $booking) {
        $passengerId = $booking['passenger_id'];
        $refundAmount = $booking['total_price'];
        
        // Add money back to passenger account
        $usersCollection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($passengerId)],
            ['$inc' => ['account_balance' => $refundAmount]]
        );
        
        // Update booking status
        $bookingsCollection->updateOne(
            ['_id' => $booking['_id']],
            ['$set' => [
                'status' => 'cancelled',
                'refunded' => true,
                'refund_date' => new MongoDB\BSON\UTCDateTime()
            ]]
        );
    }
    
    // Mark flight as cancelled
    $flightsCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($flightId)],
        ['$set' => [
            'status' => 'cancelled',
            'cancelled_at' => new MongoDB\BSON\UTCDateTime()
        ]]
    );
    
    $refundedCount = count($bookings);
    setFlashMessage('success', "Flight cancelled successfully. {$refundedCount} passengers have been refunded.");
    redirect('../company/dashboard.php');
    
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to cancel flight. Please try again.');
    redirect('../company/flight_details.php?id=' . $flightId);
}
