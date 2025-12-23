<?php

/**
 * MongoDB Database Setup Script
 * Run this to initialize the MongoDB database with indexes and seed data
 */

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use MongoDB\Client;
use MongoDB\BSON\UTCDateTime;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$mongoUri = $_ENV['MONGODB_URI'] ?? "mongodb://localhost:27017";
$dbName   = $_ENV['MONGODB_DATABASE'] ?? "flight_system";

try {
    echo "Connecting to MongoDB...\n";
    $client = new Client($mongoUri);
    $db = $client->selectDatabase($dbName);

    echo "Setting up collections and indexes...\n\n";

    // Drop existing collections (optional - comment out if you want to preserve data)
    // $db->dropCollection('users');
    // $db->dropCollection('flights');
    // $db->dropCollection('passenger_flights');
    // $db->dropCollection('messages');

    // Users collection
    echo "Creating users collection...\n";
    $users = $db->users;
    $users->createIndex(['email' => 1], ['unique' => true]);
    $users->createIndex(['type' => 1]);

    // Flights collection
    echo "Creating flights collection...\n";
    $flights = $db->flights;
    $flights->createIndex(['company_id' => 1]);
    $flights->createIndex(['status' => 1]);
    $flights->createIndex(['start_time' => 1]);

    // Passenger flights collection
    echo "Creating passenger_flights collection...\n";
    $passengerFlights = $db->passenger_flights;
    $passengerFlights->createIndex(['passenger_id' => 1]);
    $passengerFlights->createIndex(['flight_id' => 1]);
    $passengerFlights->createIndex(['status' => 1]);

    // Messages collection
    echo "Creating messages collection...\n";
    $messages = $db->messages;
    $messages->createIndex(['sender_id' => 1]);
    $messages->createIndex(['receiver_id' => 1]);
    $messages->createIndex(['flight_id' => 1]);
    $messages->createIndex(['timestamp' => -1]);

    echo "\nIndexes created successfully!\n\n";

    // Insert seed data
    echo "Inserting seed data...\n";

    // Check if data already exists
    $existingUser = $users->findOne(['email' => 'air@cairo.com']);
    if ($existingUser) {
        echo "Seed data already exists. Skipping...\n";
    } else {
        // Insert company user
        $companyResult = $users->insertOne([
            'type' => 'company',
            'name' => 'Air Cairo',
            'email' => 'air@cairo.com',
            'password' => password_hash('test123', PASSWORD_DEFAULT),
            'tel' => '12345',
            'bio' => 'Leading airline company',
            'address' => 'Cairo, Egypt',
            'location' => null,
            'logo_img' => null,
            'photo' => null,
            'passport_img' => null,
            'account_balance' => 10000.00,
            'created_at' => new UTCDateTime()
        ]);
        $companyId = (string) $companyResult->getInsertedId();
        echo "Created company user: $companyId\n";

        // Insert passenger user
        $passengerResult = $users->insertOne([
            'type' => 'passenger',
            'name' => 'Marlin',
            'email' => 'marlin@test.com',
            'password' => password_hash('test123', PASSWORD_DEFAULT),
            'tel' => '67890',
            'bio' => null,
            'address' => null,
            'location' => null,
            'logo_img' => null,
            'photo' => null,
            'passport_img' => null,
            'account_balance' => 500.00,
            'created_at' => new UTCDateTime()
        ]);
        $passengerId = (string) $passengerResult->getInsertedId();
        echo "Created passenger user: $passengerId\n";

        // Insert sample flight
        $flightResult = $flights->insertOne([
            'company_id' => $companyId,
            'name' => 'Cairo to Paris',
            'itinerary' => 'Cairo, Rome, Paris',
            'fees' => 2000.00,
            'passenger_limit' => 100,
            'start_time' => new UTCDateTime(strtotime('2025-12-20 08:00:00') * 1000),
            'end_time' => new UTCDateTime(strtotime('2025-12-20 14:00:00') * 1000),
            'status' => 'pending',
            'created_at' => new UTCDateTime()
        ]);
        $flightId = (string) $flightResult->getInsertedId();
        echo "Created flight: $flightId\n";

        // Insert passenger flight booking
        $passengerFlights->insertOne([
            'passenger_id' => $passengerId,
            'flight_id' => $flightId,
            'status' => 'registered',
            'created_at' => new UTCDateTime()
        ]);
        echo "Created booking\n";

        // Insert sample message
        $messages->insertOne([
            'sender_id' => $passengerId,
            'receiver_id' => $companyId,
            'flight_id' => $flightId,
            'content' => 'Hello, I would like to confirm my booking.',
            'timestamp' => new UTCDateTime(),
            'created_at' => new UTCDateTime()
        ]);
        echo "Created message\n";
    }

    echo "\nMongoDB setup completed successfully!\n";
    echo "Database: $dbName\n";
    echo "\nTest credentials:\n";
    echo "Company - Email: air@cairo.com, Password: test123\n";
    echo "Passenger - Email: marlin@test.com, Password: test123\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
