<?php
require_once '../../config/session.php';
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requireCompany();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../company/add_flight.php');
}

$userId = getCurrentUserId();
$name = sanitizeInput($_POST['name']);
$flightId = sanitizeInput($_POST['flight_id']);
$itinerary = array_map('sanitizeInput', $_POST['itinerary']);
$totalPassengers = (int)$_POST['total_passengers'];
$price = (float)$_POST['price'];
$startDate = $_POST['start_date'];
$endDate = $_POST['end_date'];
$description = sanitizeInput($_POST['description'] ?? '');
$hasLayovers = isset($_POST['has_layovers']) ? true : false;

// Validation
if (count($itinerary) < 2) {
    setFlashMessage('error', 'Please add at least 2 cities');
    redirect('../company/add_flight.php');
}

if (strtotime($endDate) <= strtotime($startDate)) {
    setFlashMessage('error', 'Arrival date must be after departure date');
    redirect('../company/add_flight.php');
}

try {
    $flightsCollection = getCollection('flights');
    
    // Check if flight ID already exists
    $existing = $flightsCollection->findOne(['flight_id' => $flightId]);
    if ($existing) {
        $flightId = generateFlightId();
    }
    
    $flightData = [
        'company_id' => $userId,
        'flight_id' => $flightId,
        'name' => $name,
        'itinerary' => $itinerary,
        'total_passengers' => $totalPassengers,
        'price' => $price,
        'start_date' => new MongoDB\BSON\UTCDateTime(strtotime($startDate) * 1000),
        'end_date' => new MongoDB\BSON\UTCDateTime(strtotime($endDate) * 1000),
        'description' => $description,
        'has_layovers' => $hasLayovers,
        'created_at' => new MongoDB\BSON\UTCDateTime(),
        'status' => 'active'
    ];
    
    $result = $flightsCollection->insertOne($flightData);
    
    setFlashMessage('success', 'Flight created successfully!');
    redirect('../company/dashboard.php');
    
} catch (Exception $e) {
    setFlashMessage('error', 'Failed to create flight. Please try again.');
    redirect('../company/add_flight.php');
}
