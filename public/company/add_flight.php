<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/company_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$company_id = $_SESSION['user_id'];
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $origin = trim($_POST['origin'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $fees = trim($_POST['fees'] ?? '');
    $passenger_limit = trim($_POST['passenger_limit'] ?? '');
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if ($origin === '') $errors[] = 'Origin is required.';
    if ($destination === '') $errors[] = 'Destination is required.';
    if ($fees === '' || !is_numeric($fees) || $fees < 0) $errors[] = 'Valid fees are required.';
    if ($passenger_limit === '' || !ctype_digit($passenger_limit) || (int)$passenger_limit <= 0) {
        $errors[] = 'Passenger limit must be a positive number.';
    }
    if ($start_time === '') $errors[] = 'Start time is required.';
    if ($end_time === '') $errors[] = 'End time is required.';

    if (empty($errors)) {
        // Create itinerary string for backward compatibility
        $itinerary = $origin . ', ' . $destination;

        $flightsCollection->insertOne([
            'company_id' => $company_id,
            'name' => $name,
            'origin' => $origin,
            'destination' => $destination,
            'itinerary' => $itinerary,
            'fees' => (float) $fees,
            'passenger_limit' => (int) $passenger_limit,
            'start_time' => new MongoDB\BSON\UTCDateTime(strtotime($start_time) * 1000),
            'end_time' => new MongoDB\BSON\UTCDateTime(strtotime($end_time) * 1000),
            'status' => 'pending',
            'created_at' => mongoNow()
        ]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Flight</title>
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
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-top: 0;
            color: #003366;
        }

        .form-row {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #003366;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="datetime-local"],
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 0.95em;
        }

        textarea {
            resize: vertical;
            min-height: 70px;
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

        .btn-back {
            background: #555;
            margin-left: 8px;
        }

        .btn-back:hover {
            background: #333;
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
        <div>Add Flight</div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Create New Flight</h2>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $e): ?>
                    • <?= htmlspecialchars($e) ?><br>
                <?php endforeach; ?>
            </div>
        <?php elseif ($success): ?>
            <div class="success">Flight created successfully.</div>
            <?php header("location: dashboard.php");
            exit; ?>
        <?php endif; ?>

        <form method="post">
            <div class="form-row">
                <label for="name">Flight Name</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label for="origin">Origin (Departure City)</label>
                <input type="text" id="origin" name="origin" value="<?= htmlspecialchars($_POST['origin'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label for="destination">Destination (Arrival City)</label>
                <input type="text" id="destination" name="destination" value="<?= htmlspecialchars($_POST['destination'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label for="fees">Fees ($)</label>
                <input type="number" step="0.01" id="fees" name="fees" value="<?= htmlspecialchars($_POST['fees'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label for="passenger_limit">Passenger Limit</label>
                <input type="number" id="passenger_limit" name="passenger_limit" value="<?= htmlspecialchars($_POST['passenger_limit'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label for="start_time">Start Time</label>
                <input type="datetime-local" id="start_time" name="start_time"
                    value="<?= htmlspecialchars($_POST['start_time'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label for="end_time">End Time</label>
                <input type="datetime-local" id="end_time" name="end_time"
                    value="<?= htmlspecialchars($_POST['end_time'] ?? '') ?>">
            </div>

            <button class="btn" type="submit">Save Flight</button>
            <a class="btn btn-back" href="dashboard.php">Back</a>
        </form>
    </div>

</body>

</html>