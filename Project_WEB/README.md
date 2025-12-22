# Flight Booking System

A complete flight booking system built with PHP, MongoDB, HTML, CSS, JavaScript, jQuery, and jQueryUI. No frameworks used.

## Features

### For Passengers
- User registration and authentication
- Search flights with filters (city, date, layovers)
- Book flights with multiple seats
- Payment via account balance or cash
- View and manage bookings
- Cancel bookings with automatic refunds
- Add money to account (dummy feature)
- Message companies
- Profile management with photo and passport upload

### For Companies
- Company registration and authentication
- Create and manage flights
- Set itineraries, prices, and schedules
- View dashboard with statistics
- View passenger lists for each flight
- Cancel flights with automatic passenger refunds
- Message passengers
- Profile management with logo upload

### General Features
- Real-time seat availability
- Automatic refund system
- Message board between passengers and companies
- Flight status tracking (Pending, In Progress, Completed)
- Responsive design
- Clean, modern UI

## Requirements

- PHP 7.4 or higher
- MongoDB 4.0 or higher
- MongoDB PHP Driver
- Composer
- Web server (Apache/Nginx)

## Installation

### 1. Install MongoDB

Download and install MongoDB from [mongodb.com](https://www.mongodb.com/try/download/community)

### 2. Install MongoDB PHP Driver

```bash
# Windows
# Download the appropriate PHP extension from https://pecl.php.net/package/mongodb
# Add to php.ini: extension=mongodb

# Linux/Mac
pecl install mongodb
```

Add to your php.ini:
```
extension=mongodb
```

### 3. Install Composer Dependencies

```bash
cd Project_WEB
composer install
```

### 4. Configure Database

The system is configured to connect to MongoDB at `mongodb://localhost:27017`. If you need to change this, edit `config/database.php`.

### 5. Create Required Directories

The system will automatically create upload directories, but you can create them manually:

```bash
mkdir -p uploads/logos
mkdir -p uploads/photos
mkdir -p uploads/passports
```

Set proper permissions:
```bash
chmod -R 777 uploads/
```

### 6. Start MongoDB

```bash
# Windows
mongod

# Linux/Mac
sudo systemctl start mongod
```

### 7. Start Web Server

#### Using PHP Built-in Server:
```bash
cd Project_WEB
php -S localhost:8000
```

#### Using XAMPP/WAMP:
1. Copy the `Project_WEB` folder to `htdocs` (XAMPP) or `www` (WAMP)
2. Access via `http://localhost/Project_WEB`

## Usage

### First Time Setup

1. Navigate to `http://localhost:8000/public/register.php` (or your configured URL)
2. Register as either a Company or Passenger
3. Complete your profile with additional information

### As a Company

1. **Login** at `/public/login.php`
2. **Add Flights** from the dashboard or Add Flight page
3. **Manage Flights** - view passengers, cancel flights
4. **View Statistics** on the dashboard
5. **Message Passengers** who booked your flights

### As a Passenger

1. **Login** at `/public/login.php`
2. **Add Money** to your account (dummy button for testing)
3. **Search Flights** with filters
4. **Book Flights** - pay from account or choose cash
5. **Manage Bookings** - view and cancel bookings
6. **Message Companies** about flights

## Database Collections

The system automatically creates the following MongoDB collections:

- **users**: Stores both company and passenger data
- **flights**: Stores flight information
- **bookings**: Stores booking records
- **messages**: Stores messages between users

## Security Features

- Password hashing with PHP's `password_hash()`
- Session-based authentication
- Input sanitization
- File upload validation
- SQL injection prevention (MongoDB)
- XSS protection

## File Structure

```
Project_WEB/
├── index.php                 # Landing page (redirects to login)
├── composer.json             # Composer dependencies
├── config/
│   ├── database.php         # MongoDB connection
│   ├── session.php          # Session management
│   └── helpers.php          # Helper functions
├── public/
│   ├── login.php            # Login page
│   ├── register.php         # Registration page
│   ├── complete_profile.php # Profile completion
│   ├── logout.php           # Logout handler
│   ├── company/             # Company pages
│   │   ├── dashboard.php
│   │   ├── add_flight.php
│   │   ├── flight_details.php
│   │   ├── profile.php
│   │   ├── edit_profile.php
│   │   └── messages.php
│   └── passenger/           # Passenger pages
│       ├── dashboard.php
│       ├── search_flights.php
│       ├── flight_info.php
│       ├── my_bookings.php
│       ├── profile.php
│       ├── edit_profile.php
│       └── messages.php
├── actions/                 # Backend processing
│   ├── login_action.php
│   ├── register_action.php
│   ├── complete_profile_action.php
│   ├── add_flight_action.php
│   ├── cancel_flight_action.php
│   ├── book_flight_action.php
│   ├── cancel_booking_action.php
│   ├── add_money_action.php
│   ├── send_message_action.php
│   └── update_profile_action.php
├── assets/
│   └── css/
│       └── style.css        # Main stylesheet
└── uploads/                 # File uploads
    ├── logos/
    ├── photos/
    └── passports/
```

## Key Functions

### Helper Functions (`config/helpers.php`)
- `sanitizeInput()` - Clean user input
- `formatCurrency()` - Format money values
- `formatDate()` - Format dates
- `uploadFile()` - Handle file uploads
- `generateFlightId()` - Generate unique flight IDs
- `isFlightCompleted()` - Check if flight completed
- `isFlightInProgress()` - Check if flight in progress
- `isFlightPending()` - Check if flight pending

### Session Functions (`config/session.php`)
- `isLoggedIn()` - Check authentication
- `requireLogin()` - Require authentication
- `requireCompany()` - Require company account
- `requirePassenger()` - Require passenger account
- `setUserSession()` - Set user session
- `destroyUserSession()` - Clear session

## Testing

### Test Accounts

You can create test accounts for both user types:

**Company Account:**
- Email: test@company.com
- Password: test123
- Complete profile with company details

**Passenger Account:**
- Email: test@passenger.com
- Password: test123
- Complete profile with passport

### Test Workflow

1. Register as a company
2. Create multiple flights
3. Register as a passenger
4. Add money to account
5. Search and book flights
6. Test messaging system
7. Test booking cancellation
8. Test flight cancellation by company

## Troubleshooting

### MongoDB Connection Error
- Ensure MongoDB is running: `mongod` or `systemctl start mongod`
- Check connection string in `config/database.php`

### Upload Directory Permissions
```bash
chmod -R 777 uploads/
```

### Composer Dependencies
```bash
composer update
```

### PHP Extensions
Ensure MongoDB extension is loaded:
```bash
php -m | grep mongodb
```

## Design Features

- Modern, clean interface
- Responsive grid layouts
- Color-coded status badges
- Interactive cards and modals
- Smooth transitions and hover effects
- Font Awesome icons
- Professional color scheme
- Mobile-friendly design

## Credits

Built with:
- PHP
- MongoDB
- HTML5
- CSS3
- JavaScript
- jQuery
- jQueryUI
- Font Awesome

## License

This is a student project for educational purposes.
