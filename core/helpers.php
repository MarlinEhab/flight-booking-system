<?php

function redirect($path) {
    header("Location: $path");
    exit;
}

function sanitize($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_passenger() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'passenger';
}

function is_company() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'company';
}