
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

// Validate flight ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid flight ID";
    exit;
}

$flight_id = trim($_GET['id']);
$user_id = $_SESSION['user_id'];

// Check if flight exists
$flight = $flightsCollection->findOne(['_id' => toObjectId($flight_id)]);

if (!$flight) {
    echo "Flight not found";
    exit;
}

// Insert booking
$passengerFlightsCollection->insertOne([
    'passenger_id' => $user_id,
    'flight_id' => $flight_id,
    'status' => 'pending',
    'created_at' => mongoNow()
]);

echo "Flight booked successfully!";
echo "<br><a href='dashboard.php'>Back to Dashboard</a>";
