<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user is logged in, load their info
if (isset($_SESSION['user_id'])) {
    $current_user_id   = $_SESSION['user_id'];
    $current_user_type = $_SESSION['user_type'] ?? null;
    $current_user_name = $_SESSION['user_name'] ?? null;
}