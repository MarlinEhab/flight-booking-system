<?php
// Show all errors during development

require __Dir__ . '\\..\\vendor\\autoload.php';

use Dotenv\Dotenv;
use MongoDB\Client;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// MongoDB connection
$mongoUri = $_ENV['MONGODB_URI'] ?? "mongodb://localhost:27017";
$dbName   = $_ENV['MONGODB_DATABASE'] ?? "flight_system";

try {
    $mongoClient = new Client($mongoUri);
    $db = $mongoClient->selectDatabase($dbName);

    // Collections
    $usersCollection = $db->users;
    $flightsCollection = $db->flights;
    $passengerFlightsCollection = $db->passenger_flights;
    $messagesCollection = $db->messages;
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Load helper functions (if file exists)
$helpers = __DIR__ . '/../core/helpers.php';
if (file_exists($helpers)) {
    require_once $helpers;
}

// Load MongoDB helper functions
$mongoHelpers = __DIR__ . '/../core/mongodb_helpers.php';
if (file_exists($mongoHelpers)) {
    require_once $mongoHelpers;
}

// Load authentication system (if file exists)
$auth = __DIR__ . '/../auth/auth.php';
if (file_exists($auth)) {
    require_once $auth;
}
