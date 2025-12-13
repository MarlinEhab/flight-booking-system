
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

// Validate flight ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid flight ID";
    exit;
}

$flight_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if flight exists
$stmt = $pdo->prepare("SELECT * FROM flights WHERE id = ?");
$stmt->execute([$flight_id]);
$flight = $stmt->fetch();

if (!$flight) {
    echo "Flight not found";
    exit;
}

// Insert booking
$stmt = $pdo->prepare("INSERT INTO bookings (user_id, flight_id) VALUES (?, ?)");
$stmt->execute([$user_id, $flight_id]);

echo "Flight booked successfully!";
echo "<br><a href='dashboard.php'>Back to Dashboard</a>";