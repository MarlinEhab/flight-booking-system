<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/passenger_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$passenger_id = $_SESSION['user_id'];

$user = $usersCollection->findOne(['_id' => toObjectId($passenger_id)]);
$user = mongoDocToArray($user);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $tel = trim($_POST['tel']);
    $address = trim($_POST['address']);
    $location = trim($_POST['location']);
    $bio = trim($_POST['bio']);
    $account_balance = trim($_POST['account_balance']);

    if ($name === '') $errors[] = "Name is required.";
    if ($email === '') $errors[] = "Email is required.";

    if ($account_balance === '' || !is_numeric($account_balance)) {
        $errors[] = "Account balance must be a valid number.";
    } elseif ($account_balance < 0) {
        $errors[] = "Account balance must be positive.";
    }

    // Handle photo upload
    $photoName = $user['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photoName = "photo_" . $passenger_id . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . "/../uploads/" . $photoName);
    }

    // Handle passport upload
    $passportName = $user['passport_img'];
    if (!empty($_FILES['passport_img']['name'])) {
        $ext = pathinfo($_FILES['passport_img']['name'], PATHINFO_EXTENSION);
        $passportName = "passport_" . $passenger_id . "." . $ext;
        move_uploaded_file($_FILES['passport_img']['tmp_name'], __DIR__ . "/../uploads/" . $passportName);
    }

    if (empty($errors)) {
        $usersCollection->updateOne(
            ['_id' => toObjectId($passenger_id)],
            ['$set' => [
                'name' => $name,
                'email' => $email,
                'tel' => $tel,
                'address' => $address,
                'location' => $location,
                'bio' => $bio,
                'photo' => $photoName,
                'passport_img' => $passportName,
                'account_balance' => (float)$account_balance
            ]]
        );

        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>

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
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-top: 0;
            color: #003366;
        }

        .form-row {
            margin-bottom: 18px;
        }

        label {
            font-weight: bold;
            color: #003366;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 1em;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .photo-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #003366;
            margin-bottom: 10px;
        }

        .passport-preview {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border: 3px solid #003366;
            margin-bottom: 10px;
        }

        .btn {
            padding: 12px 20px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin-right: 10px;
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

    <div class="header">Edit Profile</div>

    <div class="container">

        <h2>Edit Your Information</h2>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $e): ?>
                    • <?= htmlspecialchars($e) ?><br>
                <?php endforeach; ?>
            </div>
        <?php elseif ($success): ?>
            <div class="success">Profile updated successfully.</div>
            <?php redirect("/passenger/passenger_profile.php")
            ?>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <div class="form-row">
                <label>Profile Photo</label>
                <?php if (!empty($user['photo'])): ?>
                    <img class="photo-preview" src="/../uploads/<?= htmlspecialchars($user['photo']) ?>">
                <?php else: ?>
                    <img class="photo-preview" src="https://via.placeholder.com/120?text=User">
                <?php endif; ?>
                <input type="file" name="photo">
            </div>

            <div class="form-row">
                <label>Passport Image</label>
                <?php if (!empty($user['passport_img'])): ?>
                    <img class="passport-preview" src="/../uploads/<?= htmlspecialchars($user['passport_img']) ?>">
                <?php else: ?>
                    <img class="passport-preview" src="https://via.placeholder.com/180x120?text=Passport">
                <?php endif; ?>
                <input type="file" name="passport_img">
            </div>

            <div class="form-row">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">
            </div>

            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">
            </div>

            <div class="form-row">
                <label>Phone</label>
                <input type="text" name="tel" value="<?= htmlspecialchars($user['tel'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label>Address</label>
                <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label>Location</label>
                <input type="text" name="location" value="<?= htmlspecialchars($user['location'] ?? '') ?>">
            </div>

            <div class="form-row">
                <label>Bio</label>
                <textarea name="bio"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <label>Account Balance</label>
                <input type="number" step="0.01" min="0" name="account_balance" value="<?= htmlspecialchars($user['account_balance']) ?>" required>
            </div>

            <button class="btn" type="submit">Save Changes</button>
            <a class="btn btn-back" href="passenger_profile.php">Back</a>

        </form>

    </div>

</body>

</html>