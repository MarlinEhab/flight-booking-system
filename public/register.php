<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $tel      = trim($_POST['tel'] ?? '');
    $type     = $_POST['type'] ?? '';

    if (strlen($name) < 2) $errors[] = "Name must be at least 2 characters.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if (!in_array($type, ['company', 'passenger'])) $errors[] = "Select a valid account type.";

    if (!$errors) {
        $existingUser = $usersCollection->findOne(['email' => $email]);

        if ($existingUser) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $result = $usersCollection->insertOne([
                'type' => $type,
                'name' => $name,
                'email' => $email,
                'password' => $hash,
                'tel' => $tel,
                'bio' => null,
                'address' => null,
                'location' => null,
                'logo_img' => null,
                'photo' => null,
                'passport_img' => null,
                'account_balance' => 0.00,
                'created_at' => mongoNow()
            ]);

            if ($type === 'passenger') {
                $newUser = $usersCollection->findOne(['email' => $email]);
                $newUser = mongoDocToArray($newUser);

                $_SESSION['user_id'] = $newUser['id'];
                $_SESSION['user_type'] = $newUser['type'];
                $_SESSION['user_name'] = $newUser['name'];

                header("Location: passenger/edit_profile.php");
                exit;
            }

            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <style>
        body {
            background: #f2f6fc;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            width: 480px;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            border-top: 6px solid #0066cc;
        }

        h2 {
            text-align: center;
            color: #003366;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
        }

        td {
            padding: 8px 0;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            cursor: pointer;
        }

        button:hover {
            background: #004c99;
        }

        .errors {
            background: #ffe5e5;
            border-left: 4px solid #cc0000;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            color: #cc0000;
        }

        .success {
            background: #e5ffe5;
            border-left: 4px solid #009900;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            color: #006600;
        }

        .link {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>Create Account</h2>

        <?php if ($success): ?>
            <div class="success">Registration successful! <a href="login.php">Login</a></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="errors">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <table>
                <tr>
                    <td><strong>Name</strong></td>
                </tr>
                <tr>
                    <td><input type="text" name="name" required></td>
                </tr>

                <tr>
                    <td><strong>Email</strong></td>
                </tr>
                <tr>
                    <td><input type="email" name="email" required></td>
                </tr>

                <tr>
                    <td><strong>Password</strong></td>
                </tr>
                <tr>
                    <td><input type="password" name="password" required></td>
                </tr>

                <tr>
                    <td><strong>Telephone</strong></td>
                </tr>
                <tr>
                    <td><input type="text" name="tel"></td>
                </tr>

                <tr>
                    <td><strong>Account Type</strong></td>
                </tr>
                <tr>
                    <td>
                        <select name="type" required>
                            <option value="">-- Select --</option>
                            <option value="company">Company</option>
                            <option value="passenger">Passenger</option>
                        </select>
                    </td>
                </tr>
            </table>

            <button type="submit">Register</button>
        </form>

        <div class="link">
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>

</body>

</html>