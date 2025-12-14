<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$passenger_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT name, email, tel, photo, account_balance
    FROM users
    WHERE id = ?
");
$stmt->execute([$passenger_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$stmtCurrent = $pdo->prepare("
    SELECT f.*
    FROM passenger_flights pf
    JOIN flights f ON pf.flight_id = f.id
    WHERE pf.passenger_id = ? AND pf.status IN ('pending','registered')
    ORDER BY f.start_time ASC
");
$stmtCurrent->execute([$passenger_id]);
$currentFlights = $stmtCurrent->fetchAll(PDO::FETCH_ASSOC);

$stmtCompleted = $pdo->prepare("
    SELECT f.*
    FROM passenger_flights pf
    JOIN flights f ON pf.flight_id = f.id
    WHERE pf.passenger_id = ? AND pf.status = 'completed'
    ORDER BY f.end_time DESC
");
$stmtCompleted->execute([$passenger_id]);
$completedFlights = $stmtCompleted->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Passenger Dashboard</title>

<style>
    body { margin:0; padding:0; font-family:Arial; background:#eef3f7; }

    .header {
        background:#003366; color:white; padding:25px;
        font-size:1.8em; font-weight:bold; text-align:center;
        letter-spacing:1px;
    }

    .container {
        width:90%; max-width:1100px; margin:40px auto;
    }

    .top-section {
        display:grid; grid-template-columns:1fr 1fr; gap:25px;
        margin-bottom:30px;
    }

    .card {
        background:white; padding:25px; border-radius:12px; margin:8px;
        box-shadow:0 4px 20px rgba(0,0,0,0.1);
    }

    .profile-box {
        display:flex; align-items:center; gap:20px;
    }

    .profile-box img {
        width:110px; height:110px; border-radius:50%;
        object-fit:cover; border:4px solid #003366;
    }

    .name {
        font-size:1.6em; color:#003366; font-weight:bold;
    }

    .email { color:#555; margin-top:5px; }

    .balance-box {
        background:#f0f6ff; padding:20px; border-radius:12px;
        border-left:5px solid #0066cc;
    }

    .balance-label { font-weight:bold; color:#003366; }
    .balance-value { font-size:1.4em; color:#0066cc; margin-top:5px; }

    .quick-links {
        display:grid; grid-template-columns:repeat(4,1fr); gap:20px;
         margin:  15px 10px;
    }

    .quick-card {
        background:white; padding:20px; border-radius:12px;
        text-align:center; font-weight:bold; color:#003366;
        box-shadow:0 4px 20px rgba(0,0,0,0.1);
        transition:0.2s;
    }

    .quick-card:hover {
        transform:translateY(-5px);
        box-shadow:0 6px 25px rgba(0,0,0,0.15);
    }

    .quick-card a {
        text-decoration:none; color:#003366; font-size:1.1em;
    }

    h2 {
        margin-top:0; color:#003366; font-size:1.4em;
        margin-bottom:15px;
    }

    table {
        width:100%; border-collapse:collapse; margin-top:10px;
    }

    th, td {
        padding:12px; border-bottom:1px solid #ddd; text-align:left;
    }

    th { background:#f4f6fb; color:#003366; }

</style>
</head>

<body>

<div class="header">Passenger Dashboard</div>

<div class="container">

    <!-- TOP SECTION -->
    <div class="top-section">

        <!-- PROFILE CARD -->
        <div class="card">
            <div class="profile-box">
                <?php if (!empty($user['photo'])): ?>
                    <img src="../../uploads/<?= htmlspecialchars($user['photo']) ?>" alt="Profile">
                <?php else: ?>
                    <img src="https://cdn.pixabay.com/photo/2016/08/08/09/17/avatar-1577909_1280.png" alt="Profile">
                <?php endif; ?>

                <div>
                    <div class="name"><?= htmlspecialchars($user['name']) ?></div>
                    <div class="email"><?= htmlspecialchars($user['email']) ?></div>
                    <div class="email"><?= htmlspecialchars($user['tel'] ?? 'No phone') ?></div>
                </div>
            </div>
        </div>

        <!-- BALANCE CARD -->
        <div class="card balance-box">
            <div class="balance-label">Account Balance</div>
            <div class="balance-value">$<?= number_format($user['account_balance'], 2) ?></div>
        </div>

    </div>

    <!-- QUICK LINKS -->
    <div class="quick-links">
        <div class="quick-card"><a href="passenger_profile.php">My Profile</a></div>
        <div class="quick-card"><a href="search_flights.php">Search Flights</a></div>
        <div class="quick-card"><a href="my_bookings.php">My Bookings</a></div>
        <div class="quick-card"><a href="messages.php">Messages</a></div>
    </div>

    <!-- CURRENT FLIGHTS -->
    <div class="card">
        <h2>Current Flights</h2>

        <?php if (empty($currentFlights)): ?>
            <p>No current flights.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Flight</th>
                    <th>Itinerary</th>
                    <th>Start</th>
                    <th>Fees</th>
                </tr>
                <?php foreach ($currentFlights as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['name']) ?></td>
                        <td><?= htmlspecialchars($f['itinerary']) ?></td>
                        <td><?= htmlspecialchars($f['start_time']) ?></td>
                        <td>$<?= htmlspecialchars($f['fees']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <!-- COMPLETED FLIGHTS -->
    <div class="card">
        <h2>Completed Flights</h2>

        <?php if (empty($completedFlights)): ?>
            <p>No completed flights.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Flight</th>
                    <th>Itinerary</th>
                    <th>End</th>
                    <th>Fees</th>
                </tr>
                <?php foreach ($completedFlights as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['name']) ?></td>
                        <td><?= htmlspecialchars($f['itinerary']) ?></td>
                        <td><?= htmlspecialchars($f['end_time']) ?></td>
                        <td>$<?= htmlspecialchars($f['fees']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
