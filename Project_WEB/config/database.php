<?php
/**
 * MongoDB Database Configuration
 */

require_once __DIR__ . '/../vendor/autoload.php';

class Database {
    private static $instance = null;
    private $client;
    private $database;
    
    private function __construct() {
        try {
            // MongoDB connection string
            $connectionString = "mongodb://localhost:27017";
            
            $this->client = new MongoDB\Client($connectionString);
            $this->database = $this->client->flight_booking_db;
            
            // Test connection
            $this->database->command(['ping' => 1]);
        } catch (Exception $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getDatabase() {
        return $this->database;
    }
    
    public function getCollection($collectionName) {
        return $this->database->$collectionName;
    }
}

// Initialize database
function getDB() {
    return Database::getInstance()->getDatabase();
}

function getCollection($name) {
    return Database::getInstance()->getCollection($name);
}
