<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$passenger_id = $_SESSION['user_id'];
$flight_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT f.*, u.name AS company_name, u.id AS company_id
    FROM flights f
    JOIN users u ON f.company_id = u.id
    WHERE f.id = ?
");
$stmt->execute([$flight_id]);
$flight = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$flight) {
    header("Location: search_flights.php");
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment = $_POST['payment'] ?? '';

    if ($payment === 'account') {
        $stmtBalance = $pdo->prepare("SELECT account_balance FROM users WHERE id = ?");
        $stmtBalance->execute([$passenger_id]);
        $balance = $stmtBalance->fetchColumn();

        if ($balance < $flight['fees']) {
            $errors[] = "Insufficient balance.";
        } else {
            $pdo->beginTransaction();
            try {
                $stmtBook = $pdo->prepare("
                    INSERT INTO passenger_flights (passenger_id, flight_id, status)
                    VALUES (?, ?, 'registered')
                ");
                $stmtBook->execute([$passenger_id, $flight_id]);

                $stmtDeduct = $pdo->prepare("
                    UPDATE users SET account_balance = account_balance - ? WHERE id = ?
                ");
                $stmtDeduct->execute([$flight['fees'], $passenger_id]);

                $pdo->commit();
                $success = "Flight booked successfully!";
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = "Error booking flight.";
            }
        }
    } else {
        $success = "Flight reserved. Pay cash directly to the company.";
        $stmtBook = $pdo->prepare("
            INSERT INTO passenger_flights (passenger_id, flight_id, status)
            VALUES (?, ?, 'pending')
        ");
        $stmtBook->execute([$passenger_id, $flight_id]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Flight Info</title>
<style>
    body { margin:0; padding:0; font-family:Arial; background:#eef3f7; }
    .header { background:#003366; color:white; padding:20px; text-align:center; font-size:1.6em; }
    .container { width:90%; max-width:800px; margin:30px auto; }
    .card { background:white; padding:20px; border-radius:12px; box-shadow:0 4px 18px rgba(0,0,0,0.08); margin-bottom:20px; }
    .label { font-weight:bold; color:#003366; width:150px; display:inline-block; }
    .btn { padding:10px 16px; background:#0066cc; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer; }
    .btn:hover { background:#004c99; }
    .error { color:#cc0000; }
    .success { color:#2e7d32; }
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
        <p><span class="label">Itinerary:</span> <?= htmlspecialchars($flight['itinerary']) ?></p>
        <p><span class="label">Start:</span> <?= htmlspecialchars($flight['start_time']) ?></p>
        <p><span class="label">End:</span> <?= htmlspecialchars($flight['end_time']) ?></p>
        <p><span class="label">Fees:</span> $<?= htmlspecialchars($flight['fees']) ?></p>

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