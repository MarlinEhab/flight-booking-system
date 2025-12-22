<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/company_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$company_id = $_SESSION['user_id'];

$company = $usersCollection->findOne(['_id' => toObjectId($company_id)]);
$company = mongoDocToArray($company);

$flightsCursor = $flightsCollection->find(
    ['company_id' => $company_id],
    ['sort' => ['start_time' => -1]]
);
$flights = mongoDocsToArray(iterator_to_array($flightsCursor));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Company Profile</title>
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

        .header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .profile-top {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .profile-top img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #003366;
        }

        .name {
            font-size: 1.6em;
            color: #003366;
            font-weight: bold;
        }

        .label {
            font-weight: bold;
            color: #003366;
            width: 120px;
        }

        .row {
            margin: 6px 0;
            display: flex;
        }

        .value {
            color: #333;
        }

        .bio-box {
            margin-top: 15px;
            padding: 12px;
            background: #f7f9fc;
            border-left: 4px solid #003366;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 0.95em;
            text-align: left;
        }

        th {
            background: #f4f6fb;
            color: #003366;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            background: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn:hover {
            background: #004c99;
        }

        .btn-back {
            background: #555;
        }

        .btn-back:hover {
            background: #333;
        }
    </style>
</head>

<body>

    <div class="header">
        <div>Company Profile</div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <h2 style="margin: 0; color: #003366;">Company Information</h2>
                <a href="edit_company_profile.php" class="btn">Edit Profile</a>
            </div>

            <div class="profile-top">
                <?php if (!empty($company['logo_img'])): ?>
                    <img src="../../uploads/<?= htmlspecialchars($company['logo_img']) ?>" alt="Logo">
                <?php else: ?>
                    <img src="https://via.placeholder.com/100?text=Logo" alt="Logo">
                <?php endif; ?>

                <div>
                    <div class="name"><?= htmlspecialchars($company['name']) ?></div>
                    <div><?= htmlspecialchars($company['tel'] ?? 'No phone') ?></div>
                    <div style="margin-top: 5px;">
                        <strong>Address:</strong> <?= htmlspecialchars($company['address'] ?? 'Not provided') ?><br>
                        <strong>Location:</strong> <?= htmlspecialchars($company['location'] ?? 'Not provided') ?>
                    </div>
                    <div style="margin-top: 8px;">
                        <strong>Account Balance:</strong> $<?= number_format($company['account_balance'], 2) ?>
                    </div>
                </div>
            </div>

            <div class="bio-box">
                <strong>Bio:</strong><br>
                <?= nl2br(htmlspecialchars($company['bio'] ?? 'No bio added')) ?>
            </div>

            <div style="margin-top: 15px;">
                <a class="btn" href="dashboard.php">Back to Dashboard</a>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;color:#003366;">Flights</h3>
            <?php if (empty($flights)): ?>
                <p>No flights yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Itinerary</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach ($flights as $f): ?>
                        <tr>
                            <td><?= htmlspecialchars($f['id']) ?></td>
                            <td><?= htmlspecialchars($f['name']) ?></td>
                            <td><?= htmlspecialchars($f['itinerary']) ?></td>
                            <td><?= htmlspecialchars($f['start_time']) ?></td>
                            <td><?= htmlspecialchars($f['end_time']) ?></td>
                            <td><?= htmlspecialchars(ucfirst($f['status'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

    </div>

</body>

</html>