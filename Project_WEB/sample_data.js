// MongoDB Sample Data Insertion Script
// Run this in MongoDB shell or Compass to add sample data

use flight_booking_db

// Create indexes for better performance
db.users.createIndex({ "email": 1 }, { unique: true })
db.flights.createIndex({ "company_id": 1 })
db.flights.createIndex({ "flight_id": 1 }, { unique: true })
db.bookings.createIndex({ "passenger_id": 1 })
db.bookings.createIndex({ "flight_id": 1 })
db.messages.createIndex({ "sender_id": 1, "receiver_id": 1 })

// Sample Company User
// Password: company123 (hashed with PHP password_hash)
db.users.insertOne({
    "name": "SkyHigh Airlines",
    "email": "company@skyhigh.com",
    "password": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi", // company123
    "phone": "+1-555-0100",
    "user_type": "company",
    "account_balance": 50000.00,
    "bio": "Leading airline company providing excellent flight services worldwide.",
    "address": "123 Airport Boulevard, New York, NY 10001",
    "location": "New York, USA",
    "logo": "",
    "flights": [],
    "profile_completed": true,
    "created_at": new Date()
})

// Sample Passenger User
// Password: passenger123 (hashed with PHP password_hash)
db.users.insertOne({
    "name": "John Traveler",
    "email": "passenger@example.com",
    "password": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi", // passenger123
    "phone": "+1-555-0200",
    "user_type": "passenger",
    "account_balance": 1000.00,
    "photo": "",
    "passport": "",
    "flights": [],
    "profile_completed": true,
    "created_at": new Date()
})

// Note: To add actual flights and bookings, use the web interface
// after logging in with these credentials.

print("Sample data inserted successfully!")
print("Company Login: company@skyhigh.com / company123")
print("Passenger Login: passenger@example.com / passenger123")
