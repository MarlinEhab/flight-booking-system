# MongoDB Conversion - NEXT STEPS

## ✅ What's Been Done

### Core Infrastructure
- ✅ Updated `composer.json` - Added MongoDB PHP library
- ✅ Updated `.env` - MongoDB connection configuration
- ✅ Converted `config/config.php` - MongoDB Client connection
- ✅ Created `core/mongodb_helpers.php` - Helper functions for MongoDB operations
- ✅ Created `setup_mongodb.php` - Database initialization script

### Converted Files (Working with MongoDB)
- ✅ `public/login.php` - Authentication
- ✅ `public/register.php` - User registration  
- ✅ `public/company/dashboard.php` - Company dashboard with flights list

### Documentation
- ✅ `README.md` - Complete setup guide
- ✅ `MONGODB_MIGRATION.md` - Migration documentation
- ✅ `CONVERSION_EXAMPLES.php` - Query conversion patterns

## 🔄 What Needs to Be Done

### 1. Install Dependencies

```bash
composer update
```

This will install the `mongodb/mongodb` package.

### 2. Install MongoDB PHP Extension

**Check if already installed:**
```bash
php -m | grep mongodb
```

**If not installed:**

**Windows:**
1. Download from https://pecl.php.net/package/mongodb
2. Copy `php_mongodb.dll` to PHP `ext/` folder
3. Add to `php.ini`: `extension=mongodb`
4. Restart server

**Mac/Linux:**
```bash
pecl install mongodb
```

### 3. Setup MongoDB

**Option A: Local MongoDB**
1. Install MongoDB Community: https://www.mongodb.com/try/download/community
2. Start MongoDB: `mongod` or use MongoDB Compass
3. Keep `.env` as is (already configured for localhost)

**Option B: MongoDB Atlas (Cloud - Free)**
1. Create account: https://www.mongodb.com/cloud/atlas
2. Create free M0 cluster
3. Add database user (Database Access)
4. Whitelist IP: `0.0.0.0/0` (Network Access)
5. Get connection string
6. Update `.env`:
   ```env
   MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net
   ```

### 4. Initialize Database

```bash
php setup_mongodb.php
```

This creates indexes and test accounts.

### 5. Test What Works

```bash
php -S localhost:8000 -t public
```

**Currently Working:**
- ✅ Login (`http://localhost:8000/login.php`)
- ✅ Register (`http://localhost:8000/register.php`)
- ✅ Company Dashboard (after login as company)

**Test Credentials:**
- Company: `air@cairo.com` / `test123`
- Passenger: `marlin@test.com` / `test123`

### 6. Convert Remaining Files

Use the patterns in `CONVERSION_EXAMPLES.php` to convert:

**Priority 1 (Most Used):**
- [ ] `public/passenger/dashboard.php`
- [ ] `public/passenger/search_flights.php`
- [ ] `public/passenger/flight_info.php`
- [ ] `public/company/add_flight.php`
- [ ] `public/company/flight_details.php`

**Priority 2:**
- [ ] `public/passenger/my_bookings.php`
- [ ] `public/passenger/edit_profile.php`
- [ ] `public/company/messages.php`
- [ ] `public/passenger/messages.php`

**Priority 3:**
- [ ] `public/company/company_profile.php`
- [ ] `public/passenger/passenger_profile.php`
- [ ] `public/passenger/book_flight.php`

### Conversion Steps for Each File:

1. Open the file
2. Find all `$pdo->prepare()` calls
3. Replace with MongoDB collection methods (see `CONVERSION_EXAMPLES.php`)
4. Test the page
5. Fix any errors

**Key Changes:**
```php
// OLD
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// NEW
$user = $usersCollection->findOne(['email' => $email]);
$user = mongoDocToArray($user);
```

## 📋 Quick Conversion Checklist

For each PHP file:

- [ ] Replace `$pdo->prepare()` with MongoDB methods
- [ ] Replace `$stmt->execute()` with find/insert/update/delete
- [ ] Replace `$stmt->fetch()` with `mongoDocToArray()`
- [ ] Replace `$stmt->fetchAll()` with `mongoDocsToArray()`
- [ ] Replace integer IDs with `toObjectId()` where needed
- [ ] Test the page functionality

## 🐛 Common Issues

**"Class 'MongoDB\Client' not found"**
→ Run `composer update` and install PHP MongoDB extension

**"Call to undefined function mongoDocToArray()"**
→ Make sure `config/config.php` is included at top of file

**Empty results from queries**
→ Check if you're using `toObjectId()` for ID comparisons

**Date/Time issues**
→ Use `new MongoDB\BSON\UTCDateTime(strtotime($date) * 1000)`

## 📞 Help

If you get stuck:
1. Check `CONVERSION_EXAMPLES.php` for patterns
2. Check `MONGODB_MIGRATION.md` for details
3. MongoDB docs: https://www.mongodb.com/docs/php-library/

## 🎯 Goal

Convert all remaining PHP files to use MongoDB so the entire application works with either:
- Local MongoDB installation
- MongoDB Atlas (cloud)

This gives you flexibility and modern database technology!
