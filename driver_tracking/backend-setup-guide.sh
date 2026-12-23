#!/bin/bash
# Laravel Backend Quick Setup Script for Driver Tracking App
# Run this in your Laravel project root directory

echo "=========================================="
echo "Driver Tracking Backend Setup"
echo "=========================================="
echo ""

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${BLUE}Step 1: Installing Laravel Sanctum...${NC}"
composer require laravel/sanctum

echo ""
echo -e "${BLUE}Step 2: Publishing Sanctum configuration...${NC}"
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

echo ""
echo -e "${BLUE}Step 3: Running migrations...${NC}"
php artisan migrate

echo ""
echo -e "${BLUE}Step 4: Creating test driver user...${NC}"
php artisan tinker --execute="
\$user = new App\Models\User();
\$user->name = 'John Doe';
\$user->email = 'driver@example.com';
\$user->password = bcrypt('password');
\$user->phone = '+1-555-0192';
\$user->license_number = 'DL-987654321';
\$user->vehicle_id = 'TRUCK-104';
\$user->save();
echo 'Test driver created successfully!';
"

echo ""
echo -e "${GREEN}=========================================="
echo "Setup Complete! ✓"
echo "==========================================${NC}"
echo ""
echo "Test Credentials:"
echo "  Email: driver@example.com"
echo "  Password: password"
echo ""
echo "To start the server:"
echo "  php artisan serve --host=0.0.0.0 --port=8000"
echo ""
echo "Your API will be available at:"
echo "  http://YOUR_IP:8000/api"
echo ""
