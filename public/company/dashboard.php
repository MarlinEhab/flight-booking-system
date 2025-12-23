<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/company_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$company_id = $_SESSION['user_id'];

$company = $usersCollection->findOne(['_id' => toObjectId($company_id)]);
$company = mongoDocToArray($company);

// Get all flights for this company
$flightsCursor = $flightsCollection->find(
    ['company_id' => $company_id],
    ['sort' => ['start_time' => -1]]
);
$flights = [];
foreach ($flightsCursor as $flight) {
    $flightArray = mongoDocToArray($flight);

    // Count registered passengers
    $registeredCount = $passengerFlightsCollection->countDocuments([
        'flight_id' => $flightArray['id'],
        'status' => 'registered'
    ]);

    // Count pending passengers
    $pendingCount = $passengerFlightsCollection->countDocuments([
        'flight_id' => $flightArray['id'],
        'status' => 'pending'
    ]);

    $flightArray['registered_count'] = $registeredCount;
    $flightArray['pending_count'] = $pendingCount;

    $flights[] = $flightArray;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Company Dashboard</title>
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
            align-items: center;
        }

        .header-title {
            font-size: 1.6em;
            font-weight: bold;
        }

        .header-right a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }

        .container {
            width: 95%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .top-row {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        }

        .company-header {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .company-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #003366;
        }

        .company-name {
            font-size: 1.5em;
            color: #003366;
            font-weight: bold;
        }

        .company-meta {
            color: #555;
            margin-top: 5px;
        }

        .balance-box {
            margin-top: 15px;
            background: #f0f6ff;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #0066cc;
        }

        .balance-label {
            color: #003366;
            font-weight: bold;
        }

        .balance-value {
            font-size: 1.2em;
            color: #0066cc;
            margin-top: 4px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 0.95em;
        }

        .btn:hover {
            background: #004c99;
        }

        .btn-secondary {
            background: #555;
        }

        .btn-secondary:hover {
            background: #333;
        }

        h2 {
            margin-top: 0;
            color: #003366;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 0.95em;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f4f6fb;
            color: #003366;
        }

        tr:hover {
            background: #f9fbff;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.85em;
            color: white;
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

        .small {
            font-size   :1.3rem;
            color       :#666;
            line-height :2.5rem;
            margin-left :5%;
        }

        .flight-list {
            overflow-x: auto
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="header-title">Company Dashboard</div>
        <div class="header-right">
            <a href="company_profile.php">Profile</a>
            <a href="messages.php">Messages</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="top-row">
            <div class="card">
                <div class="company-header">
                    <?php if (!empty($company['logo_img'])): ?>
                        <img src="/../uploads/<?= htmlspecialchars($company['logo_img']) ?>" alt="Logo">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/80?text=Logo" alt="Logo">
                    <?php endif; ?>

                    <div>
                        <div class="company-name"><?= htmlspecialchars($company['name']) ?></div>
                        <div class="company-meta">
                            <?= htmlspecialchars($company['email']) ?> · <?= htmlspecialchars($company['tel'] ?? 'No phone') ?>
                        </div>
                        <div class="small">
                            <?= htmlspecialchars($company['address'] ?? '') ?>
                        </div>
                    </div>
                </div>

                <div class="balance-box">
                    <div class="balance-label">Account Balance</div>
                    <div class="balance-value">$<?= number_format($company['account_balance'], 2) ?></div>
                </div>

                <div style="margin-top: 15px;">
                    <a class="btn" href="add_flight.php">Add New Flight</a>
                    <a class="btn-secondary btn" href="company_profile.php" style="margin-left: 8px;">View Profile</a>
                </div>
            </div>

            <div class="card">
                <h2>Quick Stats</h2>
                <div class="small">
                    Total flights: <?= count($flights) ?><br>
                    Pending flights:
                    <?= array_sum(array_map(fn($f) => $f['status'] === 'pending' ? 1 : 0, $flights)) ?><br>
                    Completed flights:
                    <?= array_sum(array_map(fn($f) => $f['status'] === 'completed' ? 1 : 0, $flights)) ?><br>
                    Cancelled flights:
                    <?= array_sum(array_map(fn($f) => $f['status'] === 'cancelled' ? 1 : 0, $flights)) ?>
                </div>
            </div>
        </div>

        <div class="card flight-list">
            <h2>Flights</h2>
            <?php if (empty($flights)): ?>
                <p class="small">No flights yet. Use “Add New Flight” to create one.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Flight</th>
                        <th>Itinerary</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Reg / Pend</th>
                        <th>Fees</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                    <?php foreach ($flights as $f): ?>
                        <tr>
                            <td><?= htmlspecialchars($f['id']) ?></td>
                            <td><?= htmlspecialchars($f['name']) ?></td>
                            <td><?= htmlspecialchars($f['itinerary']) ?></td>
                            <td><?= htmlspecialchars($f['start_time']) ?></td>
                            <td><?= htmlspecialchars($f['end_time']) ?></td>
                            <td><?= (int)$f['registered_count'] ?> / <?= (int)$f['pending_count'] ?></td>
                            <td>$<?= htmlspecialchars($f['fees']) ?></td>
                            <td>
                                <span class="status-badge <?= htmlspecialchars($f['status']) ?>">
                                    <?= ucfirst($f['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn" style="padding:6px 10px;font-size:0.85em;"
                                    href="flight_details.php?id=<?= urlencode($f['id']) ?>">
                                    Open
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

    </div>

</body>

</html>
