<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$user_id = $_SESSION['user_id'];

$user = $usersCollection->findOne(['_id' => toObjectId($user_id)]);
$user = mongoDocToArray($user);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Profile</title>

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
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }

        /* LEFT COLUMN */
        .profile-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .profile-card img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #003366;
            margin-bottom: 15px;
        }

        .profile-card h2 {
            margin: 0;
            color: #003366;
            font-size: 1.6em;
        }

        .balance-box {
            margin-top: 20px;
            background: #f0f6ff;
            padding: 15px;
            border-radius: 10px;
            border-left: 5px solid #0066cc;
            text-align: left;
        }

        .balance-box h3 {
            margin: 0;
            color: #003366;
            font-size: 1.2em;
        }

        .balance-box p {
            margin: 5px 0 0;
            font-size: 1.1em;
            font-weight: bold;
            color: #0066cc;
        }

        /* RIGHT COLUMN */
        .info-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .info-card h3 {
            margin-top: 0;
            color: #003366;
            font-size: 1.4em;
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 150px 1fr;
            row-gap: 15px;
        }

        .label {
            font-weight: bold;
            color: #003366;
        }

        .value {
            color: #333;
        }

        .bio-box {
            margin-top: 20px;
            padding: 15px;
            background: #f7f9fc;
            border-radius: 10px;
            border-left: 4px solid #003366;
        }

        .btn-row {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 20px;
            background: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.2s;
            text-align: center;
        }

        .btn:hover {
            background: #004c99;
        }

        .back {
            background: #555;
        }

        .back:hover {
            background: #333;
        }
    </style>
</head>

<body>

    <div class="header">My Profile</div>

    <div class="container">

        <!-- LEFT COLUMN -->
        <div class="profile-card">
            <?php if (!empty($user['photo'])): ?>
                <img src="/../uploads/<?= htmlspecialchars($user['photo']) ?>" alt="Profile Photo">
            <?php else: ?>
                <img src="https://cdn.pixabay.com/photo/2016/08/08/09/17/avatar-1577909_1280.png" alt="Profile Photo">
            <?php endif; ?>

            <h2><?= htmlspecialchars($user['name']) ?></h2>

            <div class="balance-box">
                <h3>Account Balance</h3>
                <p>$<?= number_format($user['account_balance'], 2) ?></p>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="info-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <h3>Personal Information</h3>
                <a href="edit_profile.php" class="btn">Edit Profile</a>
            </div>

            <div class="info-grid">
                <div class="label">Email</div>
                <div class="value"><?= htmlspecialchars($user['email']) ?></div>

                <div class="label">Phone</div>
                <div class="value"><?= htmlspecialchars($user['tel'] ?? 'Not provided') ?></div>

                <div class="label">Address</div>
                <div class="value"><?= htmlspecialchars($user['address'] ?? 'Not provided') ?></div>

                <div class="label">Location</div>
                <div class="value"><?= htmlspecialchars($user['location'] ?? 'Not provided') ?></div>
            </div>

            <div class="bio-box">
                <strong>Bio:</strong><br>
                <?= nl2br(htmlspecialchars($user['bio'] ?? 'No bio added')) ?>
            </div>

            <div class="btn-row">
                <a class="btn back" href="dashboard.php">Back</a>
            </div>
        </div>

    </div>

</body>

</html>
