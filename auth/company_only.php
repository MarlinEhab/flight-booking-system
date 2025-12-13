<?php
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'company') {
    header("Location: ../public/login.php");
    exit;
}