<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$passenger_id = $_SESSION['user_id'];
$flight_id = isset($_GET['id']) ? $_GET['id'] : '';

$flight = $flightsCollection->findOne(['_id' => toObjectId($flight_id)]);
$flight = mongoDocToArray($flight);

if (!$flight) {
    header("Location: search_flights.php");
    exit;
}

// Get company info
$company = $usersCollection->findOne(['_id' => toObjectId($flight['company_id'])]);
$flight['company_name'] = $company ? $company['name'] : 'Unknown';
$flight['company_id'] = $flight['company_id'];

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment = $_POST['payment'] ?? '';

    if ($payment === 'account') {
        $user = $usersCollection->findOne(['_id' => toObjectId($passenger_id)]);
        $balance = $user ? (float)$user['account_balance'] : 0;

        if ($balance < $flight['fees']) {
            $errors[] = "Insufficient balance.";
        } else {
            try {
                // Book flight
                $passengerFlightsCollection->insertOne([
                    'passenger_id' => $passenger_id,
                    'flight_id' => $flight_id,
                    'status' => 'registered',
                    'created_at' => mongoNow()
                ]);

                // Deduct balance from passenger
                $usersCollection->updateOne(
                    ['_id' => toObjectId($passenger_id)],
                    ['$inc' => ['account_balance' => -(float)$flight['fees']]]
                );

                // Add balance to company
                $usersCollection->updateOne(
                    ['_id' => toObjectId($flight['company_id'])],
                    ['$inc' => ['account_balance' => (float)$flight['fees']]]
                );

                $success = "Flight booked successfully!";
            } catch (Exception $e) {
                $errors[] = "Error booking flight.";
            }
        }
    } else {
        $success = "Flight reserved. Pay cash directly to the company.";
        $passengerFlightsCollection->insertOne([
            'passenger_id' => $passenger_id,
            'flight_id' => $flight_id,
            'status' => 'pending',
            'created_at' => mongoNow()
        ]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Flight Info</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial;
            background: #eef3f7;
        }

        .header {
            background: #003366;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.6em;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .label {
            font-weight: bold;
            color: #003366;
            width: 150px;
            display: inline-block;
        }

        .btn {
            padding: 10px 16px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #004c99;
        }

        .error {
            color: #cc0000;
        }

        .success {
            color: #2e7d32;
        }
    </style>
</head>

<body>

    <div class="header">Flight Info</div>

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

            <h2 style="color:#003366;"><?= htmlspecialchars($flight['name']) ?></h2>

            <p><span class="label">Company:</span> <?= htmlspecialchars($flight['company_name']) ?></p>
            <?php if (!empty($flight['origin'])): ?>
                <p><span class="label">From:</span> <?= htmlspecialchars($flight['origin']) ?></p>
                <p><span class="label">To:</span> <?= htmlspecialchars($flight['destination']) ?></p>
            <?php else: ?>
                <p><span class="label">Itinerary:</span> <?= htmlspecialchars($flight['itinerary']) ?></p>
            <?php endif; ?>
            <p><span class="label">Start:</span> <?= htmlspecialchars($flight['start_time']) ?></p>
            <p><span class="label">End:</span> <?= htmlspecialchars($flight['end_time']) ?></p>
            <p><span class="label">Fees:</span> $<?= htmlspecialchars($flight['fees']) ?></p>

            <div style="margin-top: 15px;">
                <a href="messages.php?company_id=<?= htmlspecialchars($flight['company_id']) ?>" class="btn" style="background: #28a745; text-decoration: none;">Message Company</a>
            </div>

            <h3 style="color:#003366;">Book This Flight</h3>

            <form method="post">
                <label><input type="radio" name="payment" value="account"> Pay from Account</label><br>
                <label><input type="radio" name="payment" value="cash"> Pay Cash</label><br><br>

                <button class="btn" type="submit">Confirm Booking</button>
            </form>
        </div>

        <a class="btn" style="background:#555;" href="search_flights.php">Back</a>

    </div>

</body>

</html>