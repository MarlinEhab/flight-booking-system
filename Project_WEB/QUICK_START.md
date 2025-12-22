# Flight Booking System - Quick Start Guide

## Immediate Steps to Get Started

### 1. Install MongoDB (If not already installed)

**Windows:**
```powershell
# Download MongoDB Community Edition from:
# https://www.mongodb.com/try/download/community

# Or use chocolatey:
choco install mongodb

# Start MongoDB
mongod
```

**Mac (using Homebrew):**
```bash
brew tap mongodb/brew
brew install mongodb-community
brew services start mongodb-community
```

**Linux (Ubuntu/Debian):**
```bash
sudo apt-get update
sudo apt-get install mongodb
sudo systemctl start mongodb
```

### 2. Install PHP MongoDB Extension

**Windows:**
1. Download from: https://pecl.php.net/package/mongodb
2. Extract `php_mongodb.dll` to your PHP `ext` folder
3. Add to `php.ini`: `extension=mongodb`
4. Restart web server

**Mac/Linux:**
```bash
pecl install mongodb
echo "extension=mongodb.so" >> /etc/php/7.4/cli/php.ini
```

### 3. Install Composer Dependencies

```bash
cd Project_WEB
composer install
```

If you don't have Composer:
- Windows/Mac/Linux: https://getcomposer.org/download/

### 4. Set Up Directories

**Windows PowerShell:**
```powershell
cd Project_WEB
New-Item -ItemType Directory -Force -Path uploads\logos
New-Item -ItemType Directory -Force -Path uploads\photos
New-Item -ItemType Directory -Force -Path uploads\passports
```

**Mac/Linux:**
```bash
cd Project_WEB
mkdir -p uploads/{logos,photos,passports}
chmod -R 777 uploads/
```

### 5. Start the Application

**Option A: PHP Built-in Server (Easiest)**
```bash
cd Project_WEB
php -S localhost:8000
```
Then visit: http://localhost:8000

**Option B: XAMPP/WAMP**
1. Copy `Project_WEB` to `htdocs` (XAMPP) or `www` (WAMP)
2. Visit: http://localhost/Project_WEB

**Option C: Apache/Nginx**
Configure virtual host to point to `Project_WEB` directory

### 6. Create Your First Accounts

1. **Register a Company:**
   - Go to Register page
   - Fill in email, name, password, phone
   - Select "Flight Company"
   - Complete profile with bio, address, and logo

2. **Register a Passenger:**
   - Go to Register page
   - Fill in email, name, password, phone
   - Select "Passenger"
   - Upload passport (required) and photo (optional)

### 7. Test the System

**As Company:**
1. Login
2. Click "Add Flight"
3. Create a flight with route (e.g., New York → Paris)
4. View dashboard to see statistics

**As Passenger:**
1. Login to passenger account
2. Click "Add Money" and add $1000 to account
3. Search for flights
4. Book a flight
5. View in "My Bookings"

### 8. Test Advanced Features

- **Messages**: Passengers can message companies from flight info
- **Cancel Flight**: Companies can cancel flights (refunds automatic)
- **Cancel Booking**: Passengers can cancel bookings (refunds automatic)
- **Search Filters**: Try filtering by city, date, and layovers

## Common Issues & Solutions

### Issue: "Failed to connect to MongoDB"
**Solution:**
```bash
# Make sure MongoDB is running
mongod

# Or as a service:
# Windows: net start MongoDB
# Linux: sudo systemctl start mongodb
# Mac: brew services start mongodb-community
```

### Issue: "Call to undefined function MongoDB\Driver\Manager"
**Solution:** MongoDB PHP extension not installed. Follow step 2 above.

### Issue: "Permission denied" on uploads
**Solution:**
```bash
chmod -R 777 uploads/
```

### Issue: "Composer not found"
**Solution:** Install Composer from https://getcomposer.org

### Issue: Images not displaying
**Solution:** Check that uploads folder has correct permissions and paths are correct

## Default Login Credentials

After registration, use your own credentials. There are no default accounts.

## Quick Feature Overview

| Feature | Company | Passenger |
|---------|---------|-----------|
| Add/Cancel Flights | ✅ | ❌ |
| Book Flights | ❌ | ✅ |
| Search Flights | ❌ | ✅ |
| View Statistics | ✅ | ✅ |
| Manage Account Balance | ✅ | ✅ |
| Send/Receive Messages | ✅ | ✅ |
| Upload Logo/Photo | ✅ | ✅ |
| Automatic Refunds | ✅ | ✅ |

## Database Info

- **Database Name**: flight_booking_db
- **Collections**: users, flights, bookings, messages
- **Connection**: mongodb://localhost:27017

## Support

For issues or questions:
1. Check the main README.md
2. Verify all requirements are installed
3. Check MongoDB is running
4. Ensure PHP MongoDB extension is loaded: `php -m | grep mongodb`

## Next Steps

1. Customize the design in `assets/css/style.css`
2. Add more features as needed
3. Configure email notifications (optional)
4. Set up production environment
5. Add data validation rules
6. Implement payment gateway (currently dummy)

Enjoy your Flight Booking System! ✈️
