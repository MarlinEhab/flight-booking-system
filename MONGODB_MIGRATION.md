# MongoDB Migration Guide

## What Changed

The flight booking system has been converted from **MySQL/PDO** to **MongoDB**. All SQL queries have been replaced with MongoDB operations.

## Setup Instructions

### 1. Install MongoDB Driver

```bash
composer update
```

This installs `mongodb/mongodb` package.

### 2. Configure Connection

Edit `.env` file:

**For local MongoDB:**
```env
MONGODB_URI=mongodb://localhost:27017
MONGODB_DATABASE=flight_system
```

**For MongoDB Atlas:**
```env
MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/?retryWrites=true&w=majority
MONGODB_DATABASE=flight_system
```

### 3. Run Setup Script

```bash
php setup_mongodb.php
```

This creates indexes and seed data.

### 4. Start Application

```bash
php -S localhost:8000 -t public
```

## Key Differences

### Database Connection
**Before (MySQL):**
```php
$pdo = new PDO($dsn, $user, $pass);
```

**After (MongoDB):**
```php
$mongoClient = new MongoDB\Client($mongoUri);
$db = $mongoClient->selectDatabase($dbName);
$usersCollection = $db->users;
```

### Queries

**SELECT:**
```php
// MySQL
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// MongoDB
$user = $usersCollection->findOne(['email' => $email]);
$user = mongoDocToArray($user); // Convert to array with 'id' field
```

**INSERT:**
```php
// MySQL
$stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
$stmt->execute([$name, $email]);

// MongoDB
$usersCollection->insertOne([
    'name' => $name,
    'email' => $email,
    'created_at' => new MongoDB\BSON\UTCDateTime()
]);
```

**UPDATE:**
```php
// MySQL
$stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
$stmt->execute([$name, $id]);

// MongoDB
$usersCollection->updateOne(
    ['_id' => toObjectId($id)],
    ['$set' => ['name' => $name]]
);
```

**DELETE:**
```php
// MySQL
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

// MongoDB
$usersCollection->deleteOne(['_id' => toObjectId($id)]);
```

### Helper Functions

- `mongoDocToArray($doc)` - Converts MongoDB document to array
- `mongoDocsToArray($docs)` - Converts multiple documents
- `mongoNow()` - Returns current timestamp for MongoDB
- `toObjectId($id)` - Converts string to ObjectId

### ID Fields

MongoDB uses `_id` (ObjectId) instead of integer `id`. Helper functions convert:
- `_id` → `id` (string representation)

### Collections (instead of Tables)

- `users` - User accounts (company/passenger)
- `flights` - Flight information
- `passenger_flights` - Booking relationships
- `messages` - Messages between users

## Test Credentials

After running `setup_mongodb.php`:

**Company Account:**
- Email: `air@cairo.com`
- Password: `test123`

**Passenger Account:**
- Email: `marlin@test.com`
- Password: `test123`

## Files Converted

✅ `config/config.php` - MongoDB connection
✅ `core/mongodb_helpers.php` - Helper functions
✅ `public/login.php` - Login with MongoDB
✅ `public/register.php` - Registration with MongoDB
⏳ Other files need conversion (see next section)

## Remaining Files to Convert

The following files still need manual conversion from MySQL to MongoDB:

### Company Pages:
- `public/company/add_flight.php`
- `public/company/company_home.php`
- `public/company/company_profile.php`
- `public/company/dashboard.php`
- `public/company/flight_details.php`
- `public/company/manage_flights.php`
- `public/company/messages.php`

### Passenger Pages:
- `public/passenger/book_flight.php`
- `public/passenger/dashboard.php`
- `public/passenger/edit_profile.php`
- `public/passenger/flight_info.php`
- `public/passenger/messages.php`
- `public/passenger/my_bookings.php`
- `public/passenger/passenger_home.php`
- `public/passenger/passenger_profile.php`
- `public/passenger/search_flights.php`

### Conversion Pattern

For each file, replace:
1. `$pdo->prepare()` / `execute()` → MongoDB collection methods
2. `$stmt->fetch()` → `findOne()` + `mongoDocToArray()`
3. `$stmt->fetchAll()` → `find()->toArray()` + `mongoDocsToArray()`
4. `INSERT` statements → `insertOne()` or `insertMany()`
5. `UPDATE` statements → `updateOne()` or `updateMany()`
6. `DELETE` statements → `deleteOne()` or `deleteMany()`
7. Integer IDs → String IDs with `toObjectId()` for queries

## MongoDB Atlas Setup

1. Create account at https://www.mongodb.com/cloud/atlas
2. Create a free cluster
3. Add database user (Database Access)
4. Whitelist your IP (Network Access) or use `0.0.0.0/0` for testing
5. Get connection string from "Connect" button
6. Update `.env` with connection string

## Troubleshooting

**Connection Error:**
- Verify MongoDB is running: `mongosh` or check MongoDB Compass
- For Atlas: Check network access whitelist

**Extension Not Found:**
- Install PHP MongoDB extension: `pecl install mongodb`
- Enable in php.ini: `extension=mongodb`

**Authentication Failed:**
- For Atlas: Verify username/password in connection string
- URL encode special characters in password

**Composer Error:**
- Run `composer require mongodb/mongodb`
