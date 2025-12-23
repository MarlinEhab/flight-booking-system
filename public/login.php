<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (!$errors) {
        $user = $usersCollection->findOne(['email' => $email]);
        $user = mongoDocToArray($user);

        if (!$user) {
            $errors[] = "No account found with this email.";
        } else {
            if (!password_verify($password, $user['password'])) {
                $errors[] = "Incorrect password.";
            } else {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_type'] = $user['type'];
                $_SESSION['user_name'] = $user['name'];

                if ($user['type'] === 'company') {
                    header("Location: company/dashboard.php");
                } else {
                    header("Location: passenger/dashboard.php");
                }
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            background: #e8f0fe;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            width: 420px;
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

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            cursor: pointer;
            margin-top: 15px;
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

        .link {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>Login</h2>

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
            </table>

            <button type="submit">Login</button>
        </form>

        <div class="link">
            <p>Don't have an account? <a href="register.php">Register</a></p>
        </div>
    </div>

</body>

</html>