<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

$flights = [];

if ($from !== '' && $to !== '') {
    $flightsCursor = $flightsCollection->find([
        'itinerary' => ['$regex' => $from, '$options' => 'i'],
        '$and' => [[
            'itinerary' => ['$regex' => $to, '$options' => 'i']
        ]],
        'status' => 'pending'
    ], [
        'sort' => ['start_time' => 1]
    ]);

    $flights = [];
    foreach ($flightsCursor as $flight) {
        $flightArray = mongoDocToArray($flight);

        // Get company name
        $company = $usersCollection->findOne(['_id' => toObjectId($flightArray['company_id'])]);
        $flightArray['company_name'] = $company ? $company['name'] : 'Unknown';

        $flights[] = $flightArray;
    }
}
else {
    $flightsCursor = $flightsCollection->find(
        ['status' => 'pending'],
        ['sort' => ['start_time' => 1]]
    );

    $flights = [];
    foreach ($flightsCursor as $flight) {
        $flightArray = mongoDocToArray($flight);

        $company = $usersCollection->findOne(['_id' => toObjectId($flightArray['company_id'])]);
        $flightArray['company_name'] = $company ? $company['name'] : 'Unknown';

        $flights[] = $flightArray;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Search Flights</title>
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
            max-width: 900px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #003366;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            box-sizing: border-box;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f4f6fb;
            color: #003366;
        }

        .btn-small {
            padding: 6px 10px;
            background: #0066cc;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="header">Search Flights</div>

    <div class="container">

        <div class="card">
            <form method="get">
                <label>From</label>
                <input type="text" name="from" value="<?= htmlspecialchars($from) ?>">

                <label>To</label>
                <input type="text" name="to" value="<?= htmlspecialchars($to) ?>">

                <button class="btn" type="submit">Search</button>
            </form>
        </div>

        <?php if (!empty($flights)): ?>
            <div class="card">
                <h3 style="color:#003366;margin-top:0;">Available Flights</h3>

                <?php if (empty($flights)): ?>
                    <p>No flights found.</p>
                <?php else: ?>
                    <table>
                        <tr>
                            <th>Flight</th>
                            <th>Company</th>
                            <th>Itinerary</th>
                            <th>Start</th>
                            <th>Fees</th>
                            <th>Info</th>
                        </tr>
                        <?php foreach ($flights as $f): ?>
                            <tr>
                                <td><?= htmlspecialchars($f['name']) ?></td>
                                <td><?= htmlspecialchars($f['company_name']) ?></td>
                                <td><?= htmlspecialchars($f['itinerary']) ?></td>
                                <td><?= htmlspecialchars($f['start_time']) ?></td>
                                <td>$<?= htmlspecialchars($f['fees']) ?></td>
                                <td>
                                    <a class="btn-small" href="flight_info.php?id=<?= $f['id'] ?>">Open</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <a class="btn" style="background:#555;" href="dashboard.php">Back</a>

    </div>

</body>

</html>
