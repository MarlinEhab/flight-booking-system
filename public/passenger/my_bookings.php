<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$user_id = $_SESSION['user_id'];

$bookingsCursor = $passengerFlightsCollection->find(['passenger_id' => $user_id]);
$bookings = [];

foreach ($bookingsCursor as $booking) {
    $flight = $flightsCollection->findOne(['_id' => toObjectId($booking['flight_id'])]);
    if ($flight) {
        $flightArray = mongoDocToArray($flight);
        $flightArray['status'] = $booking['status'];
        $bookings[] = $flightArray;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #eef3f7;
        }

        .header {
            background: #003366;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.8em;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
        }

        .booking-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            transition: 0.2s;
        }

        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
        }

        .flight-title {
            font-size: 1.4em;
            color: #003366;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .info-row {
            margin: 8px 0;
            font-size: 1.05em;
        }

        .label {
            font-weight: bold;
            color: #003366;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.9em;
            font-weight: bold;
            color: white;
        }

        .pending {
            background: #ff9800;
        }

        .registered {
            background: #0066cc;
        }

        .completed {
            background: #4caf50;
        }

        .cancelled {
            background: #cc0000;
        }

        .no-bookings {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            font-size: 1.2em;
            color: #555;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 20px;
            background: #555;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-back:hover {
            background: #333;
        }
    </style>
</head>

<body>

    <div class="header">My Bookings</div>

    <div class="container">

        <?php if (empty($bookings)): ?>

            <div class="no-bookings">
                You have no bookings yet.
            </div>

        <?php else: ?>

            <?php foreach ($bookings as $flight): ?>
                <div class="booking-card">

                    <div class="flight-title">
                        <?= htmlspecialchars($flight['name']) ?>
                    </div>

                    <div class="info-row">
                        <span class="label">Itinerary:</span>
                        <?= htmlspecialchars($flight['itinerary']) ?>
                    </div>

                    <div class="info-row">
                        <span class="label">Departure:</span>
                        <?= htmlspecialchars($flight['start_time']) ?>
                    </div>

                    <div class="info-row">
                        <span class="label">Arrival:</span>
                        <?= htmlspecialchars($flight['end_time']) ?>
                    </div>

                    <div class="info-row">
                        <span class="label">Fees:</span>
                        $<?= htmlspecialchars($flight['fees']) ?>
                    </div>

                    <div class="info-row">
                        <span class="label">Status:</span>
                        <span class="status-badge <?= strtolower($flight['status']) ?>">
                            <?= ucfirst($flight['status']) ?>
                        </span>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>

        <a class="btn-back" href="dashboard.php">Back to Dashboard</a>

    </div>

</body>

</html>