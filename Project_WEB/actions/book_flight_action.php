<?php
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requirePassenger();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../passenger/search_flights.php');
}

$userId = getCurrentUserId();
$flightId = $_POST['flight_id'];
$seats = (int)$_POST['seats'];
$paymentMethod = $_POST['payment_method'];

if ($seats <= 0) {
    setFlashMessage('error', 'Invalid number of seats');
    redirect('../passenger/flight_info.php?id=' . $flightId);
}

try {
    $flightsCollection = getCollection('flights');
    $bookingsCollection = getCollection('bookings');
    $usersCollection = getCollection('users');
    
    // Get flight
    $flight = $flightsCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($flightId)]);
    
    if (!$flight) {
        setFlashMessage('error', 'Flight not found');
        redirect('../passenger/search_flights.php');
    }
    
    // Check if flight is still bookable
    if (isFlightCompleted($flight['end_date']) || isFlightInProgress($flight['start_date'], $flight['end_date'])) {
        setFlashMessage('error', 'This flight is no longer available for booking');
        redirect('../passenger/flight_info.php?id=' . $flightId);
    }
    
    // Check available seats
    $bookedCount = $bookingsCollection->countDocuments([
        'flight_id' => $flightId,
        'status' => 'confirmed'
    ]);
    
    $freeSeats = $flight['total_passengers'] - $bookedCount;
    
    if ($seats > $freeSeats) {
        setFlashMessage('error', "Only $freeSeats seats available");
        redirect('../passenger/flight_info.php?id=' . $flightId);
    }
    
    $totalPrice = $seats * $flight['price'];
    
    // Get passenger
    $passenger = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    
    // Handle payment
    $bookingStatus = 'confirmed';
    
    if ($paymentMethod === 'account') {
        // Check balance
        if ($passenger['account_balance'] < $totalPrice) {
            setFlashMessage('error', 'Insufficient balance');
            redirect('../passenger/flight_info.php?id=' . $flightId);
        }
        
        // Deduct from passenger account
        $usersCollection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($userId)],
            ['$inc' => ['account_balance' => -$totalPrice]]
        );
        
        // Add to company account
        $usersCollection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($flight['company_id'])],
            ['$inc' => ['account_balance' => $totalPrice]]
        );
        
    } else {
        // Cash payment - mark as pending
        $bookingStatus = 'pending_payment';
    }
    
    // Create booking
    $bookingData = [
        'passenger_id' => $userId,
        'flight_id' => $flightId,
        'seats' => $seats,
        'total_price' => $totalPrice,
        'payment_method' => $paymentMethod,
        'status' => $bookingStatus,
        'booking_date' => new MongoDB\BSON\UTCDateTime(),
        'refunded' => false
    ];
    
    $result = $bookingsCollection->insertOne($bookingData);
    
    if ($bookingStatus === 'confirmed') {
        setFlashMessage('success', 'Flight booked successfully! Payment processed.');
    } else {
        setFlashMessage('success', 'Booking created! Please pay cash at the company office.');
    }
    
    redirect('../passenger/my_bookings.php');
    
} catch (Exception $e) {
    setFlashMessage('error', 'Booking failed. Please try again.');
    redirect('../passenger/flight_info.php?id=' . $flightId);
}
