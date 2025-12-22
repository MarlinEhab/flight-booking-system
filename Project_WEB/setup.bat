@echo off
echo ========================================
echo Flight Booking System - Setup Script
echo ========================================
echo.

REM Check if Composer is installed
where composer >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Composer is not installed!
    echo Please install Composer from https://getcomposer.org
    pause
    exit /b 1
)

REM Check if PHP is installed
where php >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PHP is not installed!
    echo Please install PHP 7.4 or higher
    pause
    exit /b 1
)

echo [1/5] Checking PHP version...
php -v
echo.

echo [2/5] Installing Composer dependencies...
composer install
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Composer install failed!
    pause
    exit /b 1
)
echo [SUCCESS] Dependencies installed
echo.

echo [3/5] Creating upload directories...
if not exist "uploads" mkdir uploads
if not exist "uploads\logos" mkdir uploads\logos
if not exist "uploads\photos" mkdir uploads\photos
if not exist "uploads\passports" mkdir uploads\passports
echo [SUCCESS] Directories created
echo.

echo [4/5] Checking MongoDB PHP extension...
php -m | findstr mongodb >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [WARNING] MongoDB PHP extension not found!
    echo Please install it from: https://pecl.php.net/package/mongodb
    echo Then add to php.ini: extension=mongodb
) else (
    echo [SUCCESS] MongoDB extension found
)
echo.

echo [5/5] Checking MongoDB service...
tasklist /FI "IMAGENAME eq mongod.exe" 2>NUL | find /I /N "mongod.exe">NUL
if %ERRORLEVEL% NEQ 0 (
    echo [WARNING] MongoDB is not running!
    echo Please start MongoDB with: mongod
    echo Or start the MongoDB service
) else (
    echo [SUCCESS] MongoDB is running
)
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo To start the application:
echo   1. Make sure MongoDB is running
echo   2. Run: php -S localhost:8000
echo   3. Open browser: http://localhost:8000
echo.
echo For detailed instructions, see:
echo   - README.md
echo   - QUICK_START.md
echo.
pause
