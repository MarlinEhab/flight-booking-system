# Flight Booking System - MongoDB Edition

## 🚀 Quick Start

### Prerequisites
- PHP 8.0+ with MongoDB extension
- MongoDB 5.0+ (local) OR MongoDB Atlas (cloud)
- Composer

### Installation

1. **Install Dependencies**
```bash
cd flight-booking-system
composer install
```

2. **Install MongoDB PHP Extension** (if not already installed)
```bash
# Windows
# Download from: https://pecl.php.net/package/mongodb
# Add to php.ini: extension=mongodb

# Mac
pecl install mongodb

# Linux
sudo pecl install mongodb
sudo echo "extension=mongodb.so" >> /etc/php/8.x/cli/php.ini
```

3. **Configure Database**

Edit `.env`:

**Local MongoDB:**
```env
MONGODB_URI=mongodb://localhost:27017
MONGODB_DATABASE=flight_system
```

**MongoDB Atlas (Cloud):**
```env
MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/?retryWrites=true&w=majority
MONGODB_DATABASE=flight_system
```

4. **Initialize Database**
```bash
php setup_mongodb.php
```

5. **Start Server**
```bash
php -S localhost:8000 -t public
```

6. **Access Application**
Open browser: `http://localhost:8000`

## 🧪 Test Accounts

**Company Account:**
- Email: `air@cairo.com`
- Password: `test123`

**Passenger Account:**
- Email: `marlin@test.com`  
- Password: `test123`

## ✅ Features

- ✅ User Registration & Authentication
- ✅ Company Dashboard & Flight Management
- ✅ Passenger Dashboard & Flight Booking
- ✅ Flight Search (From/To)
- ✅ Payment System (Account Balance & Cash)
- ✅ Messaging Between Companies & Passengers
- ✅ Profile Management with Image Uploads
- ✅ Flight Cancellation with Auto-Refunds
- ✅ Real-time Balance Updates

## 📁 Project Structure

```
flight-booking-system/
├── config/
│   └── config.php          # MongoDB connection
├── core/
│   ├── helpers.php          # General helpers
│   └── mongodb_helpers.php  # MongoDB-specific helpers
├── auth/
│   ├── auth.php             # Auth system
│   ├── company_only.php     # Company guard
│   └── passenger_only.php   # Passenger guard
├── public/
│   ├── index.php           # Landing page
│   ├── login.php           # Login (✅ MongoDB)
│   ├── register.php        # Registration (✅ MongoDB)
│   ├── company/
│   │   ├── dashboard.php   # Company dashboard (✅ MongoDB)
│   │   ├── add_flight.php  # Add flights
│   │   └── ...
│   └── passenger/
│       ├── dashboard.php   # Passenger dashboard
│       ├── search_flights.php
│       └── ...
├── uploads/               # User uploads (photos, etc.)
├── setup_mongodb.php      # Database setup script
├── .env                   # Configuration
└── composer.json          # Dependencies
```

## 🔧 MongoDB Configuration

### Collections

- **users** - User accounts (companies & passengers)
- **flights** - Flight information
- **passenger_flights** - Booking relationships
- **messages** - User messages

### Indexes

Automatically created by `setup_mongodb.php`:
- users: email (unique), type
- flights: company_id, status, start_time
- passenger_flights: passenger_id, flight_id, status
- messages: sender_id, receiver_id, flight_id, timestamp

## 📝 Migration Status

| File | Status |
|------|--------|
| config.php | ✅ Converted |
| login.php | ✅ Converted |
| register.php | ✅ Converted |
| company/dashboard.php | ✅ Converted |
| Other files | ⏳ Need conversion |

See [MONGODB_MIGRATION.md](MONGODB_MIGRATION.md) for conversion guide.

## 🌐 MongoDB Atlas Setup

1. Create free account: https://www.mongodb.com/cloud/atlas
2. Create cluster (free M0 tier)
3. Database Access → Add user
4. Network Access → Add IP (0.0.0.0/0 for testing)
5. Connect → Get connection string
6. Update `.env` with connection string

## 🐛 Troubleshooting

**"Class 'MongoDB\Client' not found"**
- Install MongoDB PHP extension
- Run `composer install`

**Connection timeout**
- Verify MongoDB is running: `mongosh`
- For Atlas: Check network whitelist

**Extension not found**
```bash
# Check if extension is installed
php -m | grep mongodb

# If not installed
pecl install mongodb
```

## 🔐 Security Notes

- Passwords are hashed with `password_hash()`
- Session-based authentication
- Input validation on all forms
- File upload restrictions

## 📚 Documentation

- [MongoDB Migration Guide](MONGODB_MIGRATION.md)
- [Original Setup Guide](SETUP.md)

## 🤝 Contributing

This is a converted project from MySQL to MongoDB. If you find issues or want to complete the conversion of remaining files, contributions are welcome!

## 📄 License

Educational project
