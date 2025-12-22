# Flight Booking System - Testing Guide

## 🚀 Start the Server

```bash
cd C:\Users\ahmed\Desktop\Web_Proj\flight-booking-system
php -S localhost:8000 -t public
```

Keep this terminal open. Open a new browser window.

---

## ✅ What Currently Works (MongoDB Converted)

### All Features are Now MongoDB Compatible! ✅

**User Management:**
- ✅ Registration (Company & Passenger)
- ✅ Login/Logout
- ✅ Profile Management

**Company Features:**
- ✅ Company Dashboard
- ✅ Add Flight
- ✅ View Flight Details
- ✅ Cancel Flight (with refunds)
- ✅ Company Profile
- ✅ Messages

**Passenger Features:**
- ✅ Passenger Dashboard
- ✅ Search Flights
- ✅ View Flight Info
- ✅ Book Flights (Account/Cash)
- ✅ My Bookings
- ✅ Edit Profile
- ✅ Messages

---

## ⚠️ What Doesn't Work Yet (Not Converted)

**None! All pages have been converted to MongoDB.** 🎉
- URL: `http://localhost:8000`
- Should show home page with links to login/register

### 2. **Registration** ✅ MongoDB
- URL: `http://localhost:8000/register.php`

**Test Cases:**

**Test 2.1: Register New Company**
1. Name: `Test Airlines`
2. Email: `test@airlines.com`
3. Password: `password123`
4. Tel: `1234567890`
5. Type: Select **Company**
6. Click **Create Account**
7. ✅ Expected: Success message, account created

**Test 2.2: Register New Passenger**
1. Name: `John Doe`
2. Email: `john@example.com`
3. Password: `password123`
4. Tel: `9876543210`
5. Type: Select **Passenger**
6. Click **Create Account**
7. ✅ Expected: Success message, account created

**Test 2.3: Duplicate Email (Should Fail)**
1. Try registering with `test@airlines.com` again
2. ✅ Expected: Error "Email already registered"

### 3. **Login** ✅ MongoDB
- URL: `http://localhost:8000/login.php`

**Test 3.1: Login as Company**
1. Email: `air@cairo.com`
2. Password: `test123`
3. Click **Login**
4. ✅ Expected: Redirect to Company Dashboard

**Test 3.2: Login as Passenger**
1. Email: `marlin@test.com`
2. Password: `test123`
3. Click **Login**
4. ✅ Expected: Redirect to Passenger Dashboard

**Test 3.3: Wrong Password (Should Fail)**
1. Email: `air@cairo.com`
2. Password: `wrongpassword`
3. ✅ Expected: Error "Incorrect password"

**Test 3.4: Non-existent Email (Should Fail)**
1. Email: `fake@email.com`
2. Password: `anything`
3. ✅ Expected: Error "No account found"

### 4. **Company Dashboard** ✅ MongoDB
- URL: After login as company
- Path: `http://localhost:8000/company/dashboard.php`

**What to Check:**
- ✅ Company name displayed (Air Cairo)
- ✅ Company email, phone shown
- ✅ Account balance displayed ($10,000.00)
- ✅ Flights list shown
  - Should show "Cairo to Paris" flight
  - Should show registered count (1)
  - Should show pending count (0)
- ✅ Navigation links present
  - Add Flight
  - Profile
  - Messages
  - Logout

**Test 4.1: View Flight Details**
1. Click on "Cairo to Paris" flight row
2. ⚠️ **Will show error** - This page not converted yet

---

## ⚠️ What Doesn't Work Yet (Not Converted)

These pages will show **database errors** because they still use MySQL code:

### Company Pages (Need Conversion)
- ❌ Add Flight (`company/add_flight.php`)
- ❌ Flight Details (`company/flight_details.php`)
- ❌ Company Profile (`company/company_profile.php`)
- ❌ Messages (`company/messages.php`)

### Passenger Pages (Need Conversion)
- ❌ Passenger Dashboard (`passenger/dashboard.php`)
- ❌ Search Flights (`passenger/search_flights.php`)
- ❌ Flight Info (`passenger/flight_info.php`)
- ❌ My Bookings (`passenger/my_bookings.php`)
- ❌ Edit Profile (`passenger/edit_profile.php`)
- ❌ Messages (`passenger/messages.php`)

---

## 📊 Complete Testing Checklist

### ✅ Working Features
- [x] Home page loads
- [x] Register new company account
- [x] Register new passenger account
- [x] Login with company credentials
- [x] Login with passenger credentials
- [x] Company dashboard displays correctly
- [x] Company flights list shows data
- [x] Account balance displays
- [x] Logout works

### ⏳ Features That Need Conversion
- [ ] Add new flight
- [ ] View flight details
- [ ] Cancel flight
- [ ] Edit company profile
- [ ] Company messages
- [ ] Passenger dashboard
- [ ] Search flights
- [ ] Book flight
- [ ] View bookings
- [ ] Edit passenger profile
- [ ] Passenger messages

---

## 🔍 Testing Database Connection

### Verify MongoDB Data

**Option 1: MongoDB Compass**
1. Download MongoDB Compass (if using Atlas)
2. Connect using your connection string
3. Browse `flight_system` database
4. Check collections:
   - `users` - Should have at least 2 users
   - `flights` - Should have 1 flight
   - `passenger_flights` - Should have 1 booking
   - `messages` - Should have 1 message

**Option 2: MongoDB Shell (if local)**
```bash
mongosh
use flight_system
db.users.find()
db.flights.find()
```

---

## 🐛 Common Issues & Solutions

### Issue: "Database connection failed"
**Solution:** 
- Check `.env` file has correct `MONGODB_URI`
- For Atlas: Verify IP whitelist includes your IP or `0.0.0.0/0`
- For local: Verify MongoDB service is running

### Issue: "Class 'MongoDB\Client' not found"
**Solution:**
```bash
composer update
```

### Issue: "$pdo not defined" errors
**Cause:** Page not converted to MongoDB yet
**Solution:** 
- Either convert the page using `CONVERSION_EXAMPLES.php`
- Or use MySQL version by switching branches: `git checkout main`

### Issue: Page shows blank
**Solution:** Check PHP error log or browser console

### Issue: "Call to undefined function mongoDocToArray"
**Solution:** Make sure page includes config.php:
```php
require_once __DIR__ . '/../../config/config.php';
```

---

## 📝 Test Account Credentials

### Pre-seeded Accounts (from setup_mongodb.php)

**Company Account:**
- Email: `air@cairo.com`
- Password: `test123`
- Account Balance: $10,000
- Has 1 flight: "Cairo to Paris"

**Passenger Account:**
- Email: `marlin@test.com`
- Password: `test123`
- Account Balance: $500
- Has 1 booking on "Cairo to Paris" flight

### Your Custom Accounts
- Any accounts you create via registration page

---

## 🎯 Recommended Testing Order

1. ✅ Start server: `php -S localhost:8000 -t public`
2. ✅ Test registration (create new accounts)
3. ✅ Test login (company and passenger)
4. ✅ Test company dashboard view
5. ⏳ Try clicking "Add Flight" - expect error (not converted)
6. ⏳ Logout and login as passenger - expect error (not converted)
7. ✅ Test logout functionality

---

## 📧 Report Issues

When testing, note down:
- What page/feature you tested
- What you expected to happen
- What actually happened
- Any error messages

This will help identify what needs to be converted next!

---

## 🚀 Next Steps

To make more features work:
1. Pick a page from "Need Conversion" list
2. Use patterns in `CONVERSION_EXAMPLES.php`
3. Convert MySQL queries to MongoDB
4. Test the page
5. Repeat for next page

Priority order:
1. `passenger/dashboard.php` - Most used
2. `passenger/search_flights.php` - Core feature
3. `company/add_flight.php` - Core feature
4. `passenger/flight_info.php` - Booking flow
5. Others as needed
