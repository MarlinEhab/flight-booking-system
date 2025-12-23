<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/company_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$company_id = $_SESSION['user_id'];

$flight_id = isset($_GET['id']) ? $_GET['id'] : '';
if (empty($flight_id)) {
    header("Location: dashboard.php");
    exit;
}

$flight = $flightsCollection->findOne([
    '_id' => toObjectId($flight_id),
    'company_id' => $company_id
]);
$flight = mongoDocToArray($flight);

if (!$flight) {
    header("Location: dashboard.php");
    exit;
}

// Get company name
$company = $usersCollection->findOne(['_id' => toObjectId($company_id)]);
$flight['company_name'] = $company ? $company['name'] : 'Unknown';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_flight'])) {
    if ($flight['status'] === 'cancelled') {
        $errors[] = 'Flight is already cancelled.';
    } else {
        try {
            // Get only registered passengers who paid via account
            $paidPassengersCursor = $passengerFlightsCollection->find([
                'flight_id' => $flight_id,
                'status' => 'registered'
            ]);

            // Refund only passengers who actually paid
            $refundAmount = (float)$flight['fees'];
            $totalRefunded = 0;
            foreach ($paidPassengersCursor as $booking) {
                $usersCollection->updateOne(
                    ['_id' => toObjectId($booking['passenger_id'])],
                    ['$inc' => ['account_balance' => $refundAmount]]
                );
                $totalRefunded += $refundAmount;
            }

            // Deduct total refunded amount from company
            if ($totalRefunded > 0) {
                $usersCollection->updateOne(
                    ['_id' => toObjectId($company_id)],
                    ['$inc' => ['account_balance' => -(float)$totalRefunded]]
                );
            }

            // Update all bookings to cancelled (both registered and pending)
            $passengerFlightsCollection->updateMany(
                [
                    'flight_id' => $flight_id,
                    'status' => ['$in' => ['registered', 'pending']]
                ],
                ['$set' => ['status' => 'cancelled']]
            );

            // Update flight to cancelled
            $flightsCollection->updateOne(
                ['_id' => toObjectId($flight_id)],
                ['$set' => ['status' => 'cancelled']]
            );

            $success = 'Flight cancelled and refunds processed.';
            $flight['status'] = 'cancelled';
        } catch (Exception $e) {
            $errors[] = 'Error cancelling flight.';
        }
    }
}

// Get pending passengers
$pendingCursor = $passengerFlightsCollection->find([
    'flight_id' => $flight_id,
    'status' => 'pending'
]);
$pendingPassengers = [];
foreach ($pendingCursor as $booking) {
    $user = $usersCollection->findOne(['_id' => toObjectId($booking['passenger_id'])]);
    if ($user) {
        $userArray = mongoDocToArray($user);
        $userArray['booking_id'] = (string)$booking['_id'];
        $pendingPassengers[] = $userArray;
    }
}

// Get registered passengers
$registeredCursor = $passengerFlightsCollection->find([
    'flight_id' => $flight_id,
    'status' => 'registered'
]);
$registeredPassengers = [];
foreach ($registeredCursor as $booking) {
    $user = $usersCollection->findOne(['_id' => toObjectId($booking['passenger_id'])]);
    if ($user) {
        $userArray = mongoDocToArray($user);
        $userArray['booking_id'] = (string)$booking['_id'];
        $registeredPassengers[] = $userArray;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Flight Details</title>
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
            display: flex;
            justify-content: space-between;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        h2,
        h3 {
            color: #003366;
            margin-top: 0;
        }

        .row {
            margin: 5px 0;
        }

        .label {
            font-weight: bold;
            color: #003366;
            width: 150px;
            display: inline-block;
        }

        .value {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 0.95em;
        }

        th,
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f4f6fb;
            color: #003366;
        }

        .btn {
            padding: 10px 16px;
            background: #cc0000;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #990000;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 16px;
            background: #555;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 10px;
        }

        .btn-back:hover {
            background: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            color: white;
            font-size: 0.9em;
        }

        .pending {
            background: #ff9800;
        }

        .completed {
            background: #4caf50;
        }

        .cancelled {
            background: #cc0000;
        }

        .error {
            color: #cc0000;
            margin-bottom: 10px;
        }

        .success {
            color: #2e7d32;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <div>Flight Details</div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="card">
            <?php if (!empty($errors)): ?>
                <div class="error">
                    <?php foreach ($errors as $e): ?>
                        • <?= htmlspecialchars($e) ?><br>
                    <?php endforeach; ?>
                </div>
            <?php elseif ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <h2><?= htmlspecialchars($flight['name']) ?></h2>

            <div class="row">
                <span class="label">Flight ID:</span>
                <span class="value"><?= htmlspecialchars($flight['id']) ?></span>
            </div>
            <div class="row">
                <span class="label">Itinerary:</span>
                <span class="value"><?= htmlspecialchars($flight['itinerary']) ?></span>
            </div>
            <div class="row">
                <span class="label">Start Time:</span>
                <span class="value"><?= htmlspecialchars($flight['start_time']) ?></span>
            </div>
            <div class="row">
                <span class="label">End Time:</span>
                <span class="value"><?= htmlspecialchars($flight['end_time']) ?></span>
            </div>
            <div class="row">
                <span class="label">Fees:</span>
                <span class="value">$<?= htmlspecialchars($flight['fees']) ?></span>
            </div>
            <div class="row">
                <span class="label">Status:</span>
                <span class="value">
                    <span class="status-badge <?= htmlspecialchars($flight['status']) ?>">
                        <?= ucfirst($flight['status']) ?>
                    </span>
                </span>
            </div>

            <?php if ($flight['status'] !== 'cancelled'): ?>
                <form method="post" style="margin-top:15px;">
                    <button class="btn" type="submit" name="cancel_flight"
                        onclick="return confirm('Cancel flight and refund all passengers?');">
                        Cancel Flight & Refund
                    </button>
                </form>
            <?php endif; ?>

            <a class="btn-back" href="dashboard.php">Back to Dashboard</a>
        </div>

        <div class="card">
            <h3>Pending Passengers</h3>
            <?php if (empty($pendingPassengers)): ?>
                <p>No pending passengers.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Tel</th>
                    </tr>
                    <?php foreach ($pendingPassengers as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['email']) ?></td>
                            <td><?= htmlspecialchars($p['tel'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Registered Passengers</h3>
            <?php if (empty($registeredPassengers)): ?>
                <p>No registered passengers.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Tel</th>
                    </tr>
                    <?php foreach ($registeredPassengers as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= htmlspecialchars($p['email']) ?></td>
                            <td><?= htmlspecialchars($p['tel'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

    </div>

</body>

</html>