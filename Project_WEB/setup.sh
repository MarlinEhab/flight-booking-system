#!/bin/bash

echo "========================================"
echo "Flight Booking System - Setup Script"
echo "========================================"
echo ""

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "[ERROR] Composer is not installed!"
    echo "Please install Composer from https://getcomposer.org"
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "[ERROR] PHP is not installed!"
    echo "Please install PHP 7.4 or higher"
    exit 1
fi

echo "[1/5] Checking PHP version..."
php -v
echo ""

echo "[2/5] Installing Composer dependencies..."
composer install
if [ $? -ne 0 ]; then
    echo "[ERROR] Composer install failed!"
    exit 1
fi
echo "[SUCCESS] Dependencies installed"
echo ""

echo "[3/5] Creating upload directories..."
mkdir -p uploads/{logos,photos,passports}
chmod -R 777 uploads/
echo "[SUCCESS] Directories created"
echo ""

echo "[4/5] Checking MongoDB PHP extension..."
if php -m | grep -q mongodb; then
    echo "[SUCCESS] MongoDB extension found"
else
    echo "[WARNING] MongoDB PHP extension not found!"
    echo "Please install it with: pecl install mongodb"
    echo "Then add to php.ini: extension=mongodb"
fi
echo ""

echo "[5/5] Checking MongoDB service..."
if pgrep -x "mongod" > /dev/null; then
    echo "[SUCCESS] MongoDB is running"
else
    echo "[WARNING] MongoDB is not running!"
    echo "Please start MongoDB with:"
    echo "  - Linux: sudo systemctl start mongodb"
    echo "  - Mac: brew services start mongodb-community"
    echo "  - Or just run: mongod"
fi
echo ""

echo "========================================"
echo "Setup Complete!"
echo "========================================"
echo ""
echo "To start the application:"
echo "  1. Make sure MongoDB is running"
echo "  2. Run: php -S localhost:8000"
echo "  3. Open browser: http://localhost:8000"
echo ""
echo "For detailed instructions, see:"
echo "  - README.md"
echo "  - QUICK_START.md"
echo ""
