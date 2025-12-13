<?php
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flight Booking System</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #0066cc, #003366);
      color: #fff;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 800px;
      margin: 80px auto;
      background: rgba(255,255,255,0.1);
      padding: 40px;
      border-radius: 12px;
      text-align: center;
    }
    h1 {
      margin-bottom: 10px;
      font-size: 2.5em;
    }
    p {
      font-size: 1.2em;
      margin-bottom: 30px;
    }
    .nav-links a {
      display: inline-block;
      margin: 10px;
      padding: 12px 24px;
      background: #fff;
      color: #003366;
      text-decoration: none;
      font-weight: bold;
      border-radius: 6px;
      transition: background 0.3s;
    }
    .nav-links a:hover {
      background: #ffcc00;
      color: #003366;
    }
    footer {
      margin-top: 40px;
      font-size: 0.9em;
      color: #ccc;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>✈️ Welcome to Flight Booking ✈️</h1>
    <p>Book flights, manage your profile, and connect with airlines — all in one place.</p>
    <div class="nav-links">
      <a href="register.php">Create Account</a>
      <a href="login.php">Login</a>
    </div>
    <footer>
      &copy; <?=date('Y')?> Flight Booking System. All rights reserved.
    </footer>
  </div>
</body>
</html>